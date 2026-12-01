<?php
namespace Tests\Feature;

use App\Services\DemoWorkflowStore;
use App\Services\GuidedInspection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class InspectionDraftTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_mode'=>'demo','database.connections.demo.database'=>':memory:']);
        app('db')->purge('demo');
        Storage::fake('demo-evidence');
        app(DemoWorkflowStore::class)->ensureReady();
    }
    private function staff(): void {$this->withSession(['demo_staff'=>['email'=>'yard@prairierentals.test','role'=>'yard_staff']]);}
    private function snapshot(): array {return ['odometer'=>'24812','fuel_level'=>'half','notes'=>'Saved note','guided_areas'=>array_fill_keys(array_keys(GuidedInspection::AREAS),['condition'=>'Good'])];}
    public function test_draft_requires_yard_role_and_remains_separate_from_committed_record(): void
    {
        $url='/yard/returns/PR-YARD-1001/draft';
        $this->get($url)->assertRedirect('/yard/login');$this->staff();
        $this->getJson($url)->assertOk()->assertJsonPath('draft',null);
        $v=$this->snapshot();$v['guided_areas']['front']=['condition'=>'Damaged','item'=>'0','severity'=>'minor','description'=>'Front scratch'];
        $r=$this->post($url,['snapshot'=>json_encode($v),'step'=>2,'photos'=>['front'=>[UploadedFile::fake()->image('front.jpg')]]],['Accept'=>'application/json'])->assertOk();
        $revision=$r->json('draft.revision');$photo=$r->json('draft.photos.front.0');
        $this->getJson($url)->assertJsonPath('draft.values.odometer','24812')->assertJsonPath('draft.step',2)->assertJsonPath('draft.photos.front.0.id',$photo['id']);
        $this->get($photo['url'])->assertOk();
        $this->assertSame('return_due',app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_state']);
        $this->postJson($url,['snapshot'=>json_encode($v),'step'=>3])->assertStatus(409);
        $this->postJson($url,['revision'=>$revision,'snapshot'=>json_encode($v),'step'=>1])->assertOk()->assertJsonPath('draft.step',1);
    }
    public function test_saved_draft_photos_are_committed_once_and_draft_is_removed(): void
    {
        $this->staff();$base='/yard/returns/PR-YARD-1002';$url=$base.'/draft';$v=$this->snapshot();
        $photos=[]; foreach (array_keys(GuidedInspection::AREAS) as $area) $photos[$area]=[UploadedFile::fake()->image($area.'.jpg')];
        $r=$this->post($url,['snapshot'=>json_encode($v),'step'=>5,'photos'=>$photos],['Accept'=>'application/json'])->assertOk();
        $revision=$r->json('draft.revision');$id=$r->json('draft.photos.front.0.id');
        $form=[...$v,'demo_wizard'=>'1','guided_inspection'=>'1','draft_revision'=>$revision];
        $this->post($base.'/inspection',$form)->assertRedirect($base)->assertSessionHasNoErrors();
        $record=app(DemoWorkflowStore::class)->find('PR-YARD-1002');$this->assertSame('inspection',$record['workflow_state']);
        $this->assertCount(5,$record['workflow_data']['photos']);$this->assertSame($id,$record['workflow_data']['photos'][0]['id']);
        $this->getJson($url)->assertJsonPath('draft',null);$this->get($base.'/evidence/'.$id)->assertOk();
        $this->post($base.'/inspection',$form)->assertRedirect()->assertSessionHasErrors('draft');
        $this->assertCount(5,app(DemoWorkflowStore::class)->find('PR-YARD-1002')['workflow_data']['photos']);
    }
    public function test_guided_inspection_requires_photo_for_every_area(): void
    {
        $this->staff(); $base='/yard/returns/PR-YARD-1002';
        $form=[...$this->snapshot(),'demo_wizard'=>'1','guided_inspection'=>'1'];
        $this->post($base.'/inspection',$form)->assertRedirect()->assertSessionHasErrors(['guided_evidence.front','guided_evidence.driver','guided_evidence.passenger','guided_evidence.rear','guided_evidence.interior']);
        $this->assertSame('return_due',app(DemoWorkflowStore::class)->find('PR-YARD-1002')['workflow_state']);
    }
    public function test_discard_removes_only_unsubmitted_draft(): void
    {
        $this->staff();$url='/yard/returns/PR-YARD-1001/draft';
        $r=$this->postJson($url,['snapshot'=>json_encode($this->snapshot()),'step'=>1])->assertOk();
        $this->deleteJson($url,['revision'=>$r->json('draft.revision')])->assertOk();$this->getJson($url)->assertJsonPath('draft',null);
        $this->assertSame('return_due',app(DemoWorkflowStore::class)->find('PR-YARD-1001')['workflow_state']);
    }
    public function test_inspection_get_redirects_without_mutation(): void
    {
        $this->staff();
        $base='/yard/returns/PR-YARD-1002';
        $this->get($base.'/inspection')->assertRedirect($base);
        $this->assertSame('return_due',app(DemoWorkflowStore::class)->find('PR-YARD-1002')['workflow_state']);
    }
    public function test_draft_requests_do_not_exhaust_submission_limiter(): void
    {
        $this->staff();
        $base='/yard/returns/PR-YARD-1002';
        $revision='';
        for ($i=0;$i<12;$i++) {
            $response=$this->postJson($base.'/draft',['revision'=>$revision,'snapshot'=>json_encode($this->snapshot()),'step'=>1])->assertOk();
            $revision=$response->json('draft.revision');
        }
        $this->from($base.'?step=inspect')->post($base.'/inspection',[])->assertRedirect($base.'?step=inspect')->assertSessionHasErrors('condition');
    }
}
