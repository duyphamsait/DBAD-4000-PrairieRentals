<?php

namespace Tests\Feature;

use App\Services\DemoWorkflowStore;
use App\Services\FleetCatalog;
use App\Services\OfficeReservationReassignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

final class OfficePortalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_mode' => 'demo', 'database.connections.demo.database' => ':memory:']);
        app('db')->purge('demo');
        app(DemoWorkflowStore::class)->ensureReady();
    }

    public function test_office_login_creates_a_server_side_office_role_and_logout_removes_it(): void
    {
        $this->get('/office/login')->assertOk()->assertSee('Office Staff sign in')->assertSee('office@prairierentals.test');
        $this->post('/office/login', ['email' => 'office@prairierentals.test', 'password' => 'office-demo'])
            ->assertRedirect('/office');
        $this->assertSame('office_staff', session('demo_staff.role'));
        $this->get('/office')->assertOk();
        $this->post('/office/logout')->assertRedirect('/office/login');
        $this->assertNull(session('demo_staff'));
    }

    public function test_office_routes_reject_guests_and_other_demo_roles(): void
    {
        $this->get('/office')->assertRedirect('/office/login');
        $this->withSession(['demo_staff' => ['email' => 'yard@prairierentals.test', 'role' => 'yard_staff']])->get('/office')->assertForbidden();
        $this->withSession(['demo_staff' => ['email' => 'client@prairierentals.test', 'role' => 'client']])->get('/office')->assertForbidden();
    }

    public function test_dashboard_counts_are_derived_from_shared_demo_records_and_unverified_fleet_is_not_called_ready(): void
    {
        $response = $this->withSession(['demo_staff' => ['email' => 'office@prairierentals.test', 'role' => 'office_staff']])->get('/office')->assertOk();
        $response->assertSee('Reservations today')->assertSee('Ready vehicles')->assertSee('Active rentals')->assertSee('Needs attention');
        $response->assertSee('Office Staff')->assertSee('Office workspace')->assertDontSee('/yard/detailing');
        $response->assertSee('PR-ACTIVE-1005')->assertSee('Time not recorded');
        $response->assertSee('4 of 6 without confirmed readiness');
        $fleet = app(\App\Services\OfficeOperationsDashboard::class)->build(app(DemoWorkflowStore::class), app(FleetCatalog::class), app(\App\Services\VehicleImageCatalog::class))['fleet']['counts'];
        $this->assertSame(['ready' => 1, 'rented' => 1, 'preparing' => 0, 'maintenance' => 0, 'unverified' => 4], $fleet);
        $response->assertSee('PR-OFFICE-TODAY-2001')->assertSee('PR-OFFICE-RISK-2002')->assertSee('PR-OFFICE-HANDOFF-2003');
        $response->assertSee('PR-OFFICE-TODAY-2004')->assertSee('PR-OFFICE-TODAY-2005')->assertSee('PR-OFFICE-TODAY-2006');
        $this->assertSame(4, app(\App\Services\OfficeOperationsDashboard::class)->build(app(DemoWorkflowStore::class), app(FleetCatalog::class), app(\App\Services\VehicleImageCatalog::class))['counts']['today']);
        $response->assertSee('AI is optional')->assertSee('AI Operations Assistant');
        $response->assertDontSee('18</strong>')->assertDontSee('24</strong>')->assertDontSee('42</strong>');
    }

    public function test_office_demo_samples_are_restored_by_reset_in_isolated_store(): void
    {
        $store = app(DemoWorkflowStore::class);
        $this->assertCount(11, $store->officeRecords());
        DB::connection('demo')->table('demo_workflow_records')->where('reference', 'PR-OFFICE-RISK-2002')->delete();
        $this->assertNull($store->find('PR-OFFICE-RISK-2002'));
        Storage::fake('demo-evidence');
        $store->reset();
        $this->assertNotNull($store->find('PR-OFFICE-RISK-2002'));
        $this->assertNotNull($store->find('PR-OFFICE-TODAY-2001'));
        $this->assertNotNull($store->find('PR-OFFICE-HANDOFF-2003'));
        foreach (['PR-OFFICE-TODAY-2004', 'PR-OFFICE-TODAY-2005', 'PR-OFFICE-TODAY-2006'] as $reference) $this->assertNotNull($store->find($reference));
        $this->assertCount(11, $store->officeRecords());
    }

    public function test_at_risk_reservation_is_counted_and_searchable_from_dashboard_data(): void
    {
        $start = now()->addDay()->toDateString();
        DB::connection('demo')->table('demo_workflow_records')->insert([
            'reference' => 'PR-OFFICE-PENDING', 'record_type' => 'reservation', 'client_email' => 'client@prairierentals.test',
            'vehicle_id' => null, 'vehicle' => 'Toyota Corolla', 'category' => 'Compact Sedan', 'pickup_date' => $start,
            'return_date' => now()->addDays(3)->toDateString(), 'pickup_location' => 'Edmonton South', 'return_location' => 'Edmonton South',
            'booking_status' => 'Pending', 'workflow_state' => 'reserved', 'workflow_data' => json_encode(['events' => []]),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $response = $this->withSession(['demo_staff' => ['email' => 'office@prairierentals.test', 'role' => 'office_staff']])->get('/office')->assertOk();
        $response->assertSee('PR-OFFICE-PENDING')->assertSee('Booking confirmation is still pending within two days of pickup.')->assertSee('At risk');
    }

    public function test_office_demo_login_is_unavailable_in_postgres_mode(): void
    {
        config(['app.data_mode' => 'postgres']);
        $this->get('/office/login')->assertStatus(503);
        $this->get('/office')->assertStatus(503);
    }

    public function test_reservation_pages_and_all_read_only_office_modules_render(): void
    {
        $session=['demo_staff'=>['email'=>'office@prairierentals.test','role'=>'office_staff']];
        $this->withSession($session)->get('/office/reservations')->assertOk()->assertSee('Search reservations')->assertSee('Reservation list');
        $this->withSession($session)->get('/office/reservations?filter=active&q=Subaru')->assertOk()->assertSee('PR-ACTIVE-1005');
        $this->withSession($session)->get('/office/reservations/PR-ACTIVE-1005')->assertOk()->assertSee('Vehicle reassignment')->assertSee('No eligible replacement verified');
        foreach(['/office/inspections','/office/fleet','/office/customers','/office/history','/office/billing','/office/activity'] as $path) $this->withSession($session)->get($path)->assertOk();
        $this->withSession($session)->get('/office/assistant')->assertRedirect('/office');
        $this->withSession($session)->get('/office/fleet')->assertOk()->assertSee('Vehicle records')->assertSee('Unverified')->assertSee('View details');
        $this->withSession($session)->get('/office/customers')->assertOk()->assertSee('Customer directory')->assertSee('View details');
        $this->withSession($session)->get('/office/fleet/1')->assertOk()->assertSee('Toyota RAV4 Hybrid');
        $this->withSession($session)->get('/office/customers/client%40prairierentals.test')->assertOk();
        $this->withSession($session)->get('/office/billing/PR-ACTIVE-1005')->assertOk()->assertSee('not a payment receipt');
    }

    public function test_customer_directory_includes_profiles_without_rentals_and_supports_name_search(): void
    {
        Schema::connection('demo')->create('demo_client_profiles', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('payment_preference')->nullable();
        });
        DB::connection('demo')->table('demo_client_profiles')->insert([
            'email' => 'zoe.lee@demo.prairierentals.test', 'name' => 'Zoe Lee',
        ]);
        $session = ['demo_staff' => ['email' => 'office@prairierentals.test', 'role' => 'office_staff']];
        $this->withSession($session)->get('/office/customers')->assertOk()->assertSee('Zoe Lee')->assertSee('Rental records');
        $this->withSession($session)->get('/office/customers?q=Zoe')->assertOk()->assertSee('Zoe Lee')->assertDontSee('client@prairierentals.test');
        $this->withSession($session)->get('/office/customers/zoe.lee%40demo.prairierentals.test')->assertOk()->assertSee('Zoe Lee')->assertSee('No rental records yet');
    }

    public function test_office_reinspection_request_is_visible_to_yard_and_preserves_prior_inspection(): void
    {
        DB::connection('demo')->table('demo_workflow_records')->insert([
            'reference'=>'PR-OFFICE-REVIEW-1','record_type'=>'return','client_email'=>'client@prairierentals.test','vehicle_id'=>'4','vehicle'=>'Hyundai IONIQ 5','category'=>'Electric Crossover','pickup_date'=>now()->subDays(4)->toDateString(),'return_date'=>now()->subDay()->toDateString(),'pickup_location'=>'Vancouver Downtown','return_location'=>'Vancouver Downtown','return_status'=>'Inspection','workflow_state'=>'sent_to_office','workflow_data'=>json_encode(['odometer'=>32100,'fuel_level'=>'75%','guided_areas'=>[],'damages'=>[['location'=>'Rear bumper','severity'=>'minor','description'=>'Scuff']], 'photos'=>[],'events'=>[]]),'created_at'=>now(),'updated_at'=>now(),
        ]);
        $session=['demo_staff'=>['email'=>'office@prairierentals.test','role'=>'office_staff']];
        $this->withSession($session)->get('/office/inspections/PR-OFFICE-REVIEW-1')->assertOk()->assertSee('32100')->assertSee('Rear bumper');
        $this->withSession($session)->post('/office/inspections/PR-OFFICE-REVIEW-1/action',['action'=>'reinspection','reason'=>'Please confirm the recorded rear bumper scuff.'])->assertRedirect('/office/inspections/PR-OFFICE-REVIEW-1');
        $updated=app(DemoWorkflowStore::class)->find('PR-OFFICE-REVIEW-1');
        $this->assertSame('reinspection_required',$updated['workflow_state']);
        $this->assertSame('Requested',$updated['workflow_data']['reinspection_status']);
        $this->assertSame(32100,$updated['workflow_data']['odometer']);
        $this->assertSame('Scuff',$updated['workflow_data']['damages'][0]['description']);
        $this->withSession(['demo_staff'=>['email'=>'yard@prairierentals.test','role'=>'yard_staff']])->get('/yard/reinspection')->assertOk()->assertSee('PR-OFFICE-REVIEW-1');
    }

    public function test_office_completion_follows_supported_status_transition_without_assessing_charges(): void
    {
        DB::connection('demo')->table('demo_workflow_records')->insert([
            'reference'=>'PR-OFFICE-COMPLETE-1','record_type'=>'return','client_email'=>'client@prairierentals.test','vehicle_id'=>'1','vehicle'=>'Toyota RAV4 Hybrid','category'=>'Hybrid SUV','pickup_date'=>now()->subDays(4)->toDateString(),'return_date'=>now()->subDay()->toDateString(),'pickup_location'=>'Calgary International Airport','return_location'=>'Calgary International Airport','return_status'=>'Inspection','workflow_state'=>'sent_to_office','workflow_data'=>json_encode(['damages'=>[],'photos'=>[],'events'=>[]]),'created_at'=>now(),'updated_at'=>now(),
        ]);
        $session=['demo_staff'=>['email'=>'office@prairierentals.test','role'=>'office_staff']];
        $this->withSession($session)->from('/office/inspections/PR-OFFICE-COMPLETE-1')->followingRedirects()->post('/office/inspections/PR-OFFICE-COMPLETE-1/action',['action'=>'complete','reason'=>''])->assertOk()->assertSee('aria-invalid="true"',false);
        $this->withSession($session)->post('/office/inspections/PR-OFFICE-COMPLETE-1/action',['action'=>'complete','reason'=>'Inspection reviewed and recorded as complete.'])->assertRedirect('/office/inspections/PR-OFFICE-COMPLETE-1');
        $record=app(DemoWorkflowStore::class)->find('PR-OFFICE-COMPLETE-1');
        $this->assertSame('completed',$record['workflow_state']);
        $this->assertSame('Completed',$record['return_status']);
        $this->assertSame('completed_without_charge_assessment',$record['workflow_data']['office_review']['decision']);
        $this->assertNull($record['workflow_data']['office_review']['amount']??null);
        $this->withSession(['demo_client'=>['email'=>'client@prairierentals.test','label'=>'Demo Client']])->get('/account/history')->assertOk()->assertSee('PR-OFFICE-COMPLETE-1');
        $this->withSession($session)->post('/office/inspections/PR-OFFICE-COMPLETE-1/action',['action'=>'complete','reason'=>'Attempt to repeat completion.'])->assertRedirect('/office/inspections/PR-OFFICE-COMPLETE-1')->assertSessionHas('office_error');
        $this->assertSame('completed',app(DemoWorkflowStore::class)->find('PR-OFFICE-COMPLETE-1')['workflow_state']);
    }

    public function test_assistant_requires_consent_supports_stop_continue_and_rejects_policy_requests(): void
    {
        $session=['demo_staff'=>['email'=>'office@prairierentals.test','role'=>'office_staff']];
        $this->withSession($session)->get('/office/assistant')->assertRedirect('/office');
        $this->withSession($session)->get('/office')->assertOk()->assertSee('AI Operations Assistant');
        $this->withSession($session)->post('/office/assistant/capture',['request'=>'Find a replacement for PR-ACTIVE-1005'])->assertRedirect('/office');
        $this->withSession($session)->post('/office/assistant/consent',['consent'=>'yes'])->assertRedirect('/office');
        $this->withSession($session)->get('/office')->assertOk()->assertSee('Analysis ready to run');
        $this->withSession($session)->post('/office/assistant/stop')->assertRedirect('/office');
        $this->withSession($session)->get('/office')->assertOk()->assertSee('Analysis stopped');
        $this->withSession($session)->post('/office/assistant/continue')->assertRedirect('/office');
        $this->withSession($session)->get('/office')->assertOk()->assertSee('Assistant result')->assertSee('No matching replacement data');

        $this->withSession($session)->post('/office/assistant/capture',['request'=>'Assess a refund for PR-ACTIVE-1005'])->assertRedirect('/office');
        $this->withSession($session)->post('/office/assistant/consent',['consent'=>'yes'])->assertRedirect('/office');
        $this->withSession($session)->post('/office/assistant/continue')->assertRedirect('/office');
        $this->withSession($session)->get('/office')->assertOk()->assertSee('Unsupported')->assertSee('cannot assess charges');

        config(['services.office_assistant.available'=>false]);
        $this->withSession($session)->post('/office/assistant/capture',['request'=>'Find replacement for PR-ACTIVE-1005'])->assertRedirect('/office');
        $this->withSession($session)->post('/office/assistant/consent',['consent'=>'yes'])->assertRedirect('/office');
        $this->withSession($session)->post('/office/assistant/continue')->assertRedirect('/office');
        $this->withSession($session)->get('/office')->assertOk()->assertSee('optional assistant is unavailable')->assertSee('Use manual workflow');
    }

    public function test_manual_reassignment_revalidates_confirmation_and_supports_safe_undo(): void
    {
        $this->app->instance(FleetCatalog::class, new class extends FleetCatalog {
            public function vehicles(array $filters = []): array
            {
                return [
                    ['id'=>8,'name'=>'Original Sedan','category'=>'Compact Sedan','location_name'=>'Edmonton South'],
                    ['id'=>99,'name'=>'Replacement Sedan','category'=>'Compact Sedan','location_name'=>'Edmonton South'],
                ];
            }
        });
        $base=['record_type'=>'return','client_email'=>'client@prairierentals.test','vehicle'=>'Readiness source','category'=>'Compact Sedan','pickup_date'=>now()->subMonth()->toDateString(),'return_date'=>now()->subMonth()->addDay()->toDateString(),'pickup_location'=>'Edmonton South','return_location'=>'Edmonton South','return_status'=>'Completed','workflow_state'=>'completed','workflow_data'=>json_encode(['readiness_confirmed'=>true,'events'=>[]]),'created_at'=>now(),'updated_at'=>now()];
        foreach([8,99] as $id) DB::connection('demo')->table('demo_workflow_records')->insert([...$base,'reference'=>'PR-READY-'.$id,'vehicle_id'=>(string)$id]);
        DB::connection('demo')->table('demo_workflow_records')->insert([...$base,'reference'=>'PR-MOVE-1','record_type'=>'reservation','vehicle_id'=>'8','vehicle'=>'Original Sedan','booking_status'=>'Confirmed','return_status'=>null,'workflow_state'=>'reserved','pickup_date'=>now()->addDays(10)->toDateString(),'return_date'=>now()->addDays(14)->toDateString(),'daily_rate'=>60,'estimate'=>240,'days'=>4,'workflow_data'=>json_encode(['events'=>[]])]);
        $session=['demo_staff'=>['email'=>'office@prairierentals.test','role'=>'office_staff']];
        $review=$this->withSession($session)->post('/office/reservations/PR-MOVE-1/reassignment/review',['replacement_vehicle_id'=>99,'expected_vehicle_id'=>'8','operation_id'=>'44e91d7a-8322-4dd3-84b3-94793f8aa97a','reason'=>'Recorded availability conflict.','source'=>'manual'])->assertRedirect();
        $this->withSession($session)->get($review->headers->get('Location'))->assertOk()->assertSee('Replacement Sedan')->assertSee('No reservation has changed yet');
        $this->withSession($session)->post('/office/reassignments/44e91d7a-8322-4dd3-84b3-94793f8aa97a/cancel')->assertRedirect('/office/reservations/PR-MOVE-1');
        $this->assertSame('8',app(DemoWorkflowStore::class)->find('PR-MOVE-1')['vehicle_id'],'Cancel must not mutate the reservation.');
        $operation='55e91d7a-8322-4dd3-84b3-94793f8aa97a';
        $this->withSession($session)->post('/office/reservations/PR-MOVE-1/reassignment/review',['replacement_vehicle_id'=>99,'expected_vehicle_id'=>'8','operation_id'=>$operation,'reason'=>'Recorded availability conflict.','source'=>'manual'])->assertRedirect();
        $this->withSession($session)->post('/office/reassignments/'.$operation.'/confirm')->assertRedirect('/office/reservations/PR-MOVE-1');
        $record=app(DemoWorkflowStore::class)->find('PR-MOVE-1'); $this->assertSame('99',$record['vehicle_id']); $this->assertSame(240.0,(float)$record['estimate']);
        $token=app(OfficeReservationReassignment::class)->undoTokenFor($record); $this->assertNotNull($token);
        $this->withSession($session)->post('/office/reservations/PR-MOVE-1/reassignment/'.$operation.'/undo',['undo_token'=>$token])->assertRedirect('/office/reservations/PR-MOVE-1');
        $this->assertSame('8',app(DemoWorkflowStore::class)->find('PR-MOVE-1')['vehicle_id']);

        $this->withSession($session)->post('/office/assistant/capture',['request'=>'Find a replacement for PR-MOVE-1'])->assertRedirect('/office');
        $this->withSession($session)->post('/office/assistant/consent',['consent'=>'yes'])->assertRedirect('/office');
        $this->withSession($session)->post('/office/assistant/continue')->assertRedirect('/office');
        $this->withSession($session)->get('/office')->assertOk()->assertSee('Verified recommendations')->assertSee('Replacement Sedan');
        $assistantReview=$this->withSession($session)->post('/office/assistant/approve',['reference'=>'PR-MOVE-1','replacement_vehicle_id'=>99,'reason'=>'Assistant suggested a verified alternative.'])->assertRedirect();
        $this->withSession($session)->get($assistantReview->headers->get('Location'))->assertOk()->assertSee('Office approval required');
        $this->assertSame('8',app(DemoWorkflowStore::class)->find('PR-MOVE-1')['vehicle_id'],'The assistant cannot reassign without human confirmation.');

        DB::connection('demo')->table('demo_workflow_records')->where('reference','PR-READY-99')->update(['workflow_data'=>json_encode(['readiness_confirmed'=>false,'events'=>[]])]);
        $partial=app(\App\Services\OfficeAssistantAnalysis::class)->analyze('Find a replacement for PR-MOVE-1');
        $this->assertSame('partial',$partial['state']);
    }
}
