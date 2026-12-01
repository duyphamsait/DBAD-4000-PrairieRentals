<?php

namespace Tests\Feature;

use App\Services\DemoWorkflowStore;
use App\Services\InvalidWorkflowTransition;
use App\Services\InspectionDraftStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class YardWorkflowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_mode' => 'demo']);
        config(['database.connections.demo.database' => ':memory:']);
        app('db')->purge('demo');
        app(DemoWorkflowStore::class)->ensureReady();
    }

    public function test_all_four_required_return_routes_render_for_authenticated_yard_staff(): void
    {
        app(\App\Services\DemoCheckoutBackfill::class)->run();
        $this->yardLogin();
        $this->withoutExceptionHandling();
        foreach (['PR-YARD-1001','PR-YARD-1002','PR-YARD-1003','PR-YARD-1004'] as $reference) {
            $this->get('/yard/returns/'.$reference)->assertOk();
        }
        $this->get('/yard/returns/PR-YARD-1001')->assertSee('No previous damage');
        $this->get('/yard/returns/PR-YARD-1002')->assertSee('Pre-existing damage')->assertSee('Passenger door')->assertSee('Pre-existing minor scratch');
        $batteryPanel = app(\App\Services\InspectionVehiclePanel::class)->build(app(DemoWorkflowStore::class)->find('PR-YARD-1004'));
        $this->assertSame('92%', $batteryPanel['checkout_level']);
        $this->assertSame('battery', $batteryPanel['energy_type']);
    }

    public function test_legacy_record_without_checkout_snapshot_renders_explicit_unavailable_values(): void
    {
        $this->yardLogin();
        $this->get('/yard/returns/PR-YARD-1001')->assertOk()
            ->assertSee('Checkout mileage')->assertSee('Not recorded')
            ->assertSee('Location unavailable');
    }

    public function test_structured_checkout_fields_render_as_text_and_existing_draft_is_preserved(): void
    {
        $this->yardLogin();
        $store = app(DemoWorkflowStore::class);
        $record = $store->find('PR-YARD-1002');
        app(InspectionDraftStore::class)->save('PR-YARD-1002', 'yard@prairierentals.test', '', ['odometer'=>'32000','fuel_level'=>'half','notes'=>'draft note','guided_areas'=>[]], 0, [], []);
        $data = $record['workflow_data'];
        $data = array_replace($data, ['checkout_odometer'=>['value'=>31842], 'checkout_fuel'=>['level'=>'three_quarter'], 'checkout_at'=>['iso'=>'2026-11-22T09:00:00-07:00'], 'checkout_location'=>['branch'=>'Edmonton South','city'=>'Edmonton'], 'checkout_vehicle'=>['manufacturer'=>'Ford','model'=>'F-150','trim'=>'XLT'], 'known_damage_status'=>'recorded', 'known_damage'=>[['location'=>['label'=>'Passenger door'],'description'=>['text'=>'Pre-existing scratch']]], 'fuel_level'=>['level'=>'half']]);
        DB::connection('demo')->table('demo_workflow_records')->where('reference','PR-YARD-1002')->update(['workflow_data'=>json_encode($data)]);
        $this->get('/yard/returns/PR-YARD-1002?step=inspect')->assertOk()
            ->assertSee('Ford F-150 XLT')->assertSee('Edmonton South, Edmonton')->assertSee('31,842 km')
            ->assertSee('¾ full')->assertSee('Pre-existing damage')->assertSee('Passenger door')->assertSee('Pre-existing scratch');
        $this->assertSame(1, DB::connection('demo')->table('demo_inspection_drafts')->where('record_id',$record['id'])->count());
        $this->assertSame('return_due', $store->find('PR-YARD-1002')['workflow_state']);
    }

    public function test_yard_routes_are_role_protected_and_login_is_server_authorized(): void
    {
        $this->get('/yard')->assertRedirect('/yard/login');
        $this->post('/yard/login', ['email' => 'client@prairierentals.test', 'password' => 'prairie-demo'])->assertSessionHasErrors('email');
        $this->post('/yard/login', ['email' => 'yard@prairierentals.test', 'password' => 'yard-demo'])->assertRedirect('/yard');
        $this->withoutExceptionHandling()->get('/yard')->assertOk();
        $this->get('/account')->assertRedirect('/login');
    }

    public function test_demo_checkout_backfill_is_idempotent_and_preserves_existing_checkout_values(): void
    {
        $backfill = app(\App\Services\DemoCheckoutBackfill::class);
        $first = $backfill->run();
        $this->assertSame(5, $first['updated']);
        $this->assertSame(0, $backfill->run()['updated']);
        $record = app(DemoWorkflowStore::class)->find('PR-YARD-1002');
        $this->assertSame(31842, $record['workflow_data']['checkout_odometer']);
        $this->assertSame('recorded', $record['workflow_data']['known_damage_status']);
        $this->assertSame([], $record['workflow_data']['photos']);
    }

    public function test_checkout_backfill_does_not_overwrite_existing_valid_checkout_data(): void
    {
        $store = app(DemoWorkflowStore::class);
        \Illuminate\Support\Facades\DB::connection('demo')->table('demo_workflow_records')->where('reference','PR-YARD-1001')->update(['workflow_data'=>json_encode(['checkout_odometer'=>99999,'checkout_fuel'=>'half','photos'=>[['id'=>'keep']]])]);
        app(\App\Services\DemoCheckoutBackfill::class)->run();
        $record = $store->find('PR-YARD-1001');
        $this->assertSame(99999, $record['workflow_data']['checkout_odometer']);
        $this->assertSame('half', $record['workflow_data']['checkout_fuel']);
        $this->assertSame([['id'=>'keep']], $record['workflow_data']['photos']);
    }

    public function test_return_mileage_below_checkout_is_rejected_with_minimum_message(): void
    {
        app(\App\Services\DemoCheckoutBackfill::class)->run();
        $this->yardLogin();
        $payload = $this->inspection('clean');
        $payload['odometer'] = 24679;
        $this->from('/yard/returns/PR-YARD-1001?step=inspect')->post('/yard/returns/PR-YARD-1001/inspection', $payload)
            ->assertRedirect('/yard/returns/PR-YARD-1001?step=inspect')
            ->assertSessionHasErrors(['odometer' => 'Return mileage must be at least 24,680 km.']);
        $this->assertSame('return_due', app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_state']);
    }

    public function test_clean_return_follows_inspection_confirmation_and_completion(): void
    {
        $this->yardLogin();
        $this->post('/yard/returns/PR-YARD-1001/inspection', $this->inspection('clean'))->assertRedirect();
        $this->assertSame('inspection', app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_state']);
        $this->post('/yard/returns/PR-YARD-1001/confirm')->assertRedirect();
        $this->assertSame('submitting', app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_state']);
        $this->post('/yard/returns/PR-YARD-1001/finalize')->assertRedirect();
        $this->assertSame('Completed', app(DemoWorkflowStore::class)->find('PR-YARD-1001')['return_status']);
        $this->assertSame('completed', app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_state']);
    }

    public function test_damaged_return_is_routed_to_shared_office_queue_without_inventing_live_status(): void
    {
        $this->yardLogin();
        $this->post('/yard/returns/PR-YARD-1002/inspection', $this->inspection('damage'))->assertRedirect();
        $this->post('/yard/returns/PR-YARD-1002/confirm')->assertRedirect();
        $this->assertSame('damage_review', app(DemoWorkflowStore::class)->find('PR-YARD-1002')['workflow_state']);
        $this->post('/yard/returns/PR-YARD-1002/send-to-office')->assertRedirect();
        $this->post('/yard/returns/PR-YARD-1002/finalize')->assertRedirect();
        $record = app(DemoWorkflowStore::class)->find('PR-YARD-1002');
        $this->assertSame('Inspection', $record['return_status']);
        $this->assertSame('sent_to_office', $record['workflow_state']);
        $this->assertContains('PR-YARD-1002', array_column(app(DemoWorkflowStore::class)->officeQueue(), 'reference'));
        $this->assertCount(2, app(DemoWorkflowStore::class)->officeQueue());
    }

    public function test_invalid_status_transitions_are_rejected(): void
    {
        $store = app(DemoWorkflowStore::class);
        try {
            $store->completeSubmission('PR-YARD-1001', 'yard@prairierentals.test');
            $this->fail('An invalid workflow transition was accepted.');
        } catch (InvalidWorkflowTransition) {
            $this->assertSame('return_due', $store->find('PR-YARD-1001')['workflow_state']);
        }
    }

    public function test_reinspection_workflow_records_result_and_history(): void
    {
        $this->yardLogin();
        $this->get('/yard/reinspection')->assertOk();
        $this->post('/yard/returns/PR-YARD-1004/reinspection/start')->assertRedirect();
        $this->post('/yard/returns/PR-YARD-1004/reinspection', ['result'=>'confirmed','result_notes'=>'Damage mark confirmed on rear bumper.','odometer'=>80500,'fuel_level'=>'half'])->assertRedirect();
        $this->assertSame('reinspection_completed', app(DemoWorkflowStore::class)->find('PR-YARD-1004')['workflow_state']);
        $this->assertSame('Submitted', app(DemoWorkflowStore::class)->find('PR-YARD-1004')['workflow_data']['reinspection_status']);
    }

    public function test_private_photo_upload_and_invalid_file_validation(): void
    {
        Storage::fake('demo-evidence');
        $this->yardLogin();
        $response = $this->post('/yard/returns/PR-YARD-1001/inspection', $this->inspection('clean') + ['evidence'=>[UploadedFile::fake()->image('condition.jpg')]]);
        $response->assertRedirect();
        $photo = app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_data']['photos'][0] ?? null;
        $this->assertIsArray($photo);
        Storage::disk('demo-evidence')->assertExists($photo['path']);
        $this->get('/yard/returns/PR-YARD-1001/evidence/'.$photo['id'])->assertOk();
        $this->post('/yard/returns/PR-YARD-1002/inspection', $this->inspection('clean') + ['evidence'=>[UploadedFile::fake()->create('script.txt', 1, 'text/plain')]])->assertSessionHasErrors('evidence.0');
    }

    public function test_demo_booking_is_visible_from_a_distinct_authenticated_client_session(): void
    {
        $store = app(DemoWorkflowStore::class);
        $store->createBooking('new-client@example.test', ['pickup_date'=>now()->addDays(8)->toDateString(),'return_date'=>now()->addDays(10)->toDateString(),'days'=>2], ['id'=>1,'name'=>'Toyota RAV4 Hybrid','category'=>'Hybrid SUV','rate'=>100], 'Calgary Airport', 'Calgary Airport');

        $this->withSession(['demo_client'=>['email'=>'new-client@example.test']])->get('/account/reservations')->assertOk()->assertSee('PR-DEMO-0001');
        $this->flushSession();
        $this->withSession(['demo_staff'=>['email'=>'yard@prairierentals.test','role'=>'yard_staff']])->get('/yard/returns')->assertOk();
        $this->assertSame('PR-DEMO-0001', $store->clientReservations('new-client@example.test')[0]['reference']);
    }

    private function yardLogin(): void
    {
        $this->withSession(['demo_staff'=>['email'=>'yard@prairierentals.test','role'=>'yard_staff']]);
    }

    private function inspection(string $condition): array
    {
        return [
            'condition'=>$condition,'odometer'=>80500,'fuel_level'=>'half',
            'checklist'=>array_fill(0, 12, 'Good'),
            'damages'=>$condition === 'damage' ? [['location'=>'Rear bumper','severity'=>'minor','description'=>'Small scrape near the left corner.']] : [],
            'notes'=>'Vehicle returned in checked condition.',
        ];
    }
}
