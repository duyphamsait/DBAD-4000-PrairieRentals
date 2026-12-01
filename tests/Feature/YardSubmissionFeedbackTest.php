<?php

namespace Tests\Feature;

use App\Services\DemoWorkflowStore;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

final class YardSubmissionFeedbackTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_mode'=>'demo','database.connections.demo.database'=>':memory:']);
        app('db')->purge('demo');
        Storage::fake('demo-evidence');
        app(DemoWorkflowStore::class)->ensureReady();
        $this->withSession(['demo_staff'=>['email'=>'yard@prairierentals.test','role'=>'yard_staff']]);
    }

    public function test_clean_return_json_submission_is_confirmed_and_idempotent(): void
    {
        $this->post('/yard/returns/PR-YARD-1001/inspection',$this->inspection('clean'))->assertRedirect();
        $this->postJson('/yard/returns/PR-YARD-1001/confirm')->assertOk()->assertJsonPath('state','submitting');
        $this->postJson('/yard/returns/PR-YARD-1001/finalize')->assertOk()->assertJsonPath('state','completed');
        $record=app(DemoWorkflowStore::class)->find('PR-YARD-1001');
        $events=count($record['workflow_data']['events']);
        $this->postJson('/yard/returns/PR-YARD-1001/finalize')->assertOk()->assertJsonPath('state','completed');
        $record=app(DemoWorkflowStore::class)->find('PR-YARD-1001');
        $this->assertSame('Completed',$record['return_status']);
        $this->assertCount($events,$record['workflow_data']['events']);
        $this->assertDatabaseHas('demo_workflow_records',['reference'=>'PR-YARD-1001','workflow_state'=>'completed'],'demo');
    }

    public function test_damaged_return_is_atomically_sent_to_office_and_repeat_does_not_duplicate_events(): void
    {
        $this->post('/yard/returns/PR-YARD-1002/inspection',$this->inspection('damage'))->assertRedirect();
        $this->postJson('/yard/returns/PR-YARD-1002/confirm',['demo_wizard'=>1])->assertOk();
        $this->assertSame('submitting',app(DemoWorkflowStore::class)->find('PR-YARD-1002')['workflow_state']);
        $this->postJson('/yard/returns/PR-YARD-1002/finalize')->assertOk()->assertJsonPath('state','sent_to_office');
        $record=app(DemoWorkflowStore::class)->find('PR-YARD-1002'); $events=count($record['workflow_data']['events']);
        $this->postJson('/yard/returns/PR-YARD-1002/finalize')->assertOk();
        $this->assertSame('sent_to_office',app(DemoWorkflowStore::class)->find('PR-YARD-1002')['workflow_state']);
        $this->assertCount($events,app(DemoWorkflowStore::class)->find('PR-YARD-1002')['workflow_data']['events']);
        $this->assertContains('PR-YARD-1002',array_column(app(DemoWorkflowStore::class)->officeQueue(),'reference'));
        $this->assertCount(2,app(DemoWorkflowStore::class)->officeQueue());
    }

    public function test_reinspection_validation_keeps_state_and_valid_retry_submits_once(): void
    {
        $this->post('/yard/returns/PR-YARD-1004/reinspection/start')->assertRedirect();
        $this->postJson('/yard/returns/PR-YARD-1004/reinspection',['result'=>'confirmed','result_notes'=>'x','odometer'=>'','fuel_level'=>'bad'])
            ->assertUnprocessable()->assertJsonValidationErrors(['result_notes','odometer','fuel_level']);
        $this->assertSame('reinspection_in_progress',app(DemoWorkflowStore::class)->find('PR-YARD-1004')['workflow_state']);
        $payload=['result'=>'confirmed','result_notes'=>'Damage mark confirmed on rear bumper.','odometer'=>80500,'fuel_level'=>'half'];
        $this->postJson('/yard/returns/PR-YARD-1004/reinspection',$payload)->assertOk()->assertJsonPath('state','reinspection_completed');
        $record=app(DemoWorkflowStore::class)->find('PR-YARD-1004'); $events=count($record['workflow_data']['events']);
        $this->postJson('/yard/returns/PR-YARD-1004/reinspection',$payload)->assertOk();
        $record=app(DemoWorkflowStore::class)->find('PR-YARD-1004');
        $this->assertSame('Submitted',$record['workflow_data']['reinspection_status']);
        $this->assertCount($events,$record['workflow_data']['events']);
    }

    public function test_server_failure_returns_safe_feedback_preserves_inspection_and_allows_retry(): void
    {
        $this->post('/yard/returns/PR-YARD-1001/inspection',$this->inspection('clean'))->assertRedirect();
        $this->postJson('/yard/returns/PR-YARD-1001/confirm')->assertOk();
        DB::connection('demo')->statement("CREATE TRIGGER simulated_submit_failure BEFORE UPDATE OF workflow_state ON demo_workflow_records WHEN OLD.reference='PR-YARD-1001' BEGIN SELECT RAISE(ABORT,'sensitive simulated database detail'); END");
        $failed=$this->postJson('/yard/returns/PR-YARD-1001/finalize')->assertStatus(500)->assertJsonPath('ok',false)->assertJsonPath('preserved',true);
        $this->assertStringNotContainsString('sensitive simulated database detail',$failed->getContent());
        $record=app(DemoWorkflowStore::class)->find('PR-YARD-1001');
        $this->assertSame('submitting',$record['workflow_state']);
        $this->assertSame(80500,$record['workflow_data']['odometer']);
        $this->assertSame('half',$record['workflow_data']['fuel_level']);
        $this->assertCount(12,$record['workflow_data']['checklist']);
        $this->assertSame('Vehicle returned in checked condition.',$record['workflow_data']['notes']);
        $this->get('/yard/returns/PR-YARD-1001/submission-status?operation=finalize')->assertOk()->assertJsonPath('preserved',true)->assertJsonPath('accepted',false);
        DB::connection('demo')->statement('DROP TRIGGER simulated_submit_failure');
        $this->postJson('/yard/returns/PR-YARD-1001/finalize')->assertOk()->assertJsonPath('state','completed');
        $this->assertSame('completed',app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_state']);
    }

    public function test_send_to_office_failure_preserves_damage_details_and_uploaded_evidence(): void
    {
        $payload=$this->inspection('damage');
        $payload['damages']=[['location'=>'Rear bumper','severity'=>'moderate','description'=>'Deep scrape beside the left reflector.']];
        $payload['evidence']=[UploadedFile::fake()->image('rear-bumper.jpg')];
        $this->post('/yard/returns/PR-YARD-1002/inspection',$payload)->assertRedirect();
        $before=app(DemoWorkflowStore::class)->find('PR-YARD-1002');
        $photo=$before['workflow_data']['photos'][0];
        $this->assertTrue(Storage::disk('demo-evidence')->exists($photo['path']));
        DB::connection('demo')->statement("CREATE TRIGGER simulated_office_submit_failure BEFORE UPDATE OF workflow_state ON demo_workflow_records WHEN OLD.reference='PR-YARD-1002' AND OLD.workflow_state='submitting' BEGIN SELECT RAISE(ABORT,'sensitive simulated database detail'); END");
        $this->postJson('/yard/returns/PR-YARD-1002/confirm',['demo_wizard'=>1])->assertOk()->assertJsonPath('state','submitting');
        $failed=$this->postJson('/yard/returns/PR-YARD-1002/finalize')->assertStatus(500)->assertJsonPath('preserved',true);
        $this->assertStringNotContainsString('sensitive simulated database detail',$failed->getContent());
        $after=app(DemoWorkflowStore::class)->find('PR-YARD-1002');
        $this->assertSame('submitting',$after['workflow_state']);
        $this->assertSame('moderate',$after['workflow_data']['damages'][0]['severity']);
        $this->assertSame('Deep scrape beside the left reflector.',$after['workflow_data']['damages'][0]['description']);
        $this->assertSame('Vehicle returned in checked condition.',$after['workflow_data']['notes']);
        $this->assertSame($photo['id'],$after['workflow_data']['photos'][0]['id']);
        $this->assertTrue(Storage::disk('demo-evidence')->exists($photo['path']));
        DB::connection('demo')->statement('DROP TRIGGER simulated_office_submit_failure');
        $this->postJson('/yard/returns/PR-YARD-1002/finalize')->assertOk()->assertJsonPath('state','sent_to_office');
        $this->assertContains('PR-YARD-1002',array_column(app(DemoWorkflowStore::class)->officeQueue(),'reference'));
        $this->assertCount(2,app(DemoWorkflowStore::class)->officeQueue());
        $this->assertTrue(Storage::disk('demo-evidence')->exists($photo['path']));
    }

    public function test_json_submissions_return_distinct_authentication_permission_and_conflict_states(): void
    {
        $this->flushSession();
        $this->postJson('/yard/returns/PR-YARD-1001/finalize')->assertUnauthorized();
        $this->withSession(['demo_staff'=>['email'=>'client@prairierentals.test','role'=>'client']]);
        $this->postJson('/yard/returns/PR-YARD-1001/finalize')->assertForbidden();
        $this->withSession(['demo_staff'=>['email'=>'yard@prairierentals.test','role'=>'yard_staff']]);
        $this->postJson('/yard/returns/PR-YARD-1001/finalize')->assertStatus(409)->assertJsonPath('code','conflict');
    }

    private function inspection(string $condition): array
    {
        return ['condition'=>$condition,'odometer'=>80500,'fuel_level'=>'half','checklist'=>array_fill(0,12,'Good'),
            'damages'=>$condition==='damage'?[['location'=>'Rear bumper','severity'=>'minor','description'=>'Small scrape near the left corner.']]:[],
            'notes'=>'Vehicle returned in checked condition.'];
    }
}
