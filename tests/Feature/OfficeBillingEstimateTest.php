<?php
namespace Tests\Feature;
use App\Services\DemoWorkflowStore;
use Tests\TestCase;
final class OfficeBillingEstimateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_mode'=>'demo','database.connections.demo.database'=>':memory:']);
        app('db')->purge('demo');
        app(DemoWorkflowStore::class)->ensureReady();
    }
    public function test_billing_estimate_and_pdf(): void
    {
        $this->withSession(['demo_staff'=>['email'=>'office@prairierentals.test','role'=>'office_staff']]);
        $record = collect(app(DemoWorkflowStore::class)->officeRecords())->first(fn($r)=>is_numeric($r['estimate']));
        $this->assertNotNull($record);
        $url = '/office/billing/'.$record['reference'];
        $this->get('/office/billing?q='.urlencode($record['reference']))->assertOk()->assertSee($record['reference']);
        $this->get($url)->assertOk()->assertSee('not a payment receipt');
        $response = $this->get($url.'/pdf')->assertOk()->assertHeader('Content-Type','application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertStringStartsWith('attachment;', $response->headers->get('Content-Disposition'));
        $inline = $this->get($url.'/pdf?inline=1')->assertOk();
        $this->assertStringStartsWith('inline;', $inline->headers->get('Content-Disposition'));
        $this->get('/office/billing/UNKNOWN/pdf')->assertNotFound();
    }
    public function test_pdf_requires_office_role(): void
    {
        $this->get('/office/billing/PR-ACTIVE-1005/pdf')->assertRedirect('/office/login');
        $this->withSession(['demo_staff'=>['email'=>'yard@prairierentals.test','role'=>'yard_staff']])->get('/office/billing/PR-ACTIVE-1005/pdf')->assertForbidden();
    }
}
