<?php

namespace Tests\Feature;

use App\Services\AdminDemoStore;
use App\Services\AdminPricingInsights;
use App\Services\DemoWorkflowStore;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class AdminPortalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_mode'=>'demo','database.connections.demo.database'=>':memory:','database.connections.admin_demo.database'=>':memory:']);
        DB::purge('demo'); DB::purge('admin_demo');
        app(DemoWorkflowStore::class)->ensureReady();
    }

    private function admin(): static { $this->withSession(['demo_staff'=>['email'=>config('app.demo_admin.email'),'role'=>'admin']]); return $this; }

    public function test_admin_login_authorization_and_all_nine_pages_render(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->withSession(['demo_staff'=>['email'=>config('app.demo_office.email'),'role'=>'office_staff']])->get('/admin')->assertForbidden();
        $this->post('/admin/login',['email'=>config('app.demo_admin.email'),'password'=>config('app.demo_admin.password')])->assertRedirect('/admin');
        foreach(['/admin','/admin/accounts','/admin/vehicles','/admin/categories','/admin/locations','/admin/pricing','/admin/reports','/admin/inventory','/admin/settings'] as $path) { $response=$this->admin()->get($path); $this->assertSame(200,$response->status(),$path.' '.($response->exception?->getMessage()??'')); }
        $this->admin()->get('/admin')->assertSee('Insufficient rental history')->assertSee('Currently rented');
    }

    public function test_admin_directory_pagination_and_filters_render(): void
    {
        $this->admin()->get('/admin/vehicles')->assertOk()->assertSee('Showing 1–5 of')->assertSee('Next page');
        $this->admin()->get('/admin/vehicles?page=2')->assertOk()->assertSee('Showing 6–');
        $this->admin()->get('/admin/vehicles?per_page=10')->assertOk()->assertSee('Showing 1–6 of');
        $this->admin()->get('/admin/vehicles?per_page=999')->assertOk()->assertSee('Showing 1–5 of');
        $this->admin()->get('/admin/vehicles?q=RAV4&per_page=5')->assertOk()->assertSee('Showing 1–1 of')->assertSee('Toyota RAV4 Hybrid');
        $this->admin()->get('/admin/accounts?view=cards&per_page=5')->assertOk()->assertSee('Rows per page');
        $this->admin()->get('/admin/vehicles?q=no-such-vehicle')->assertOk()->assertSee('Showing 0–0 of');
    }

    public function test_accounts_can_be_created_edited_and_disabled_without_losing_last_admin(): void
    {
        $this->admin()->post('/admin/accounts',['name'=>'Taylor Demo','email'=>'taylor@demo.test','role'=>'office_staff','active'=>1,'password'=>'secret-demo-123'])->assertRedirect();
        $this->assertNotNull(app(AdminDemoStore::class)->authenticate('taylor@demo.test','secret-demo-123','office_staff'));
        $this->admin()->put('/admin/accounts/taylor@demo.test',['name'=>'Taylor Updated','email'=>'taylor@demo.test','role'=>'yard_staff','active'=>0,'password'=>''])->assertRedirect();
        $this->assertNull(app(AdminDemoStore::class)->authenticate('taylor@demo.test','secret-demo-123','yard_staff'));
        $this->admin()->put('/admin/accounts/'.config('app.demo_admin.email'),['name'=>'Admin','email'=>config('app.demo_admin.email'),'role'=>'client','active'=>0,'password'=>''])->assertSessionHasErrors('role');
    }

    public function test_created_staff_account_uses_existing_role_login_and_deactivation_revokes_access(): void
    {
        $this->admin()->post('/admin/accounts',['name'=>'Morgan Demo','email'=>'morgan@demo.test','role'=>'office_staff','active'=>1,'password'=>'secret-demo-123'])->assertRedirect();
        $this->post('/office/login',['email'=>'morgan@demo.test','password'=>'secret-demo-123'])->assertRedirect('/office');
        $this->withSession(['demo_staff'=>['email'=>'morgan@demo.test','role'=>'office_staff']])->get('/office')->assertOk();
        $this->admin()->put('/admin/accounts/morgan@demo.test',['name'=>'Morgan Demo','email'=>'morgan@demo.test','role'=>'office_staff','active'=>0,'password'=>''])->assertRedirect();
        $this->withSession(['demo_staff'=>['email'=>'morgan@demo.test','role'=>'office_staff']])->get('/office')->assertForbidden();
        $this->post('/office/login',['email'=>'morgan@demo.test','password'=>'secret-demo-123'])->assertSessionHasErrors('email');
    }

    public function test_vehicle_category_location_and_pricing_changes_use_isolated_admin_store(): void
    {
        $this->admin()->post('/admin/categories',['name'=>'Touring','description'=>'Comfortable road travel'])->assertRedirect();
        $this->admin()->post('/admin/locations',['name'=>'Calgary West','city'=>'Calgary','province'=>'AB','address'=>'10 Demo Road'])->assertRedirect();
        $vehicle=['manufacturer'=>'Demo','model'=>'Tourer','year'=>2025,'vin'=>'DEMO-VIN-001','license_plate'=>'DEMO-001','category'=>'Touring','location_id'=>1000,'rate'=>95,'features'=>'Heated seats, AWD'];
        $this->admin()->post('/admin/vehicles',$vehicle)->assertRedirect();
        $this->admin()->get('/admin/vehicles/1000')->assertOk()->assertSee('Demo Tourer');
        $this->admin()->post('/admin/vehicles',$vehicle)->assertSessionHasErrors('vin');
        $this->admin()->put('/admin/vehicles/1000',[...$vehicle,'model'=>'Tourer Plus','vin'=>'DEMO-VIN-002'])->assertRedirect();
        $this->admin()->get('/admin/vehicles?q=Tourer%20Plus')->assertOk()->assertSee('Demo Tourer Plus');
        $this->admin()->post('/admin/pricing/rate',['category'=>'Touring','daily'=>109])->assertRedirect();
        $this->assertSame(109.0,app(\App\Services\FleetCatalog::class)->vehicle(1000)['rate']);
        $this->assertSame(492.0,(float) app(DemoWorkflowStore::class)->find('PR-ACTIVE-1005')['estimate']);
    }

    public function test_pricing_insights_require_history_and_calculate_from_completed_records(): void
    {
        $service=app(AdminPricingInsights::class);
        $this->assertSame([], $service->recommend(app(DemoWorkflowStore::class)->officeRecords(),app(\App\Services\FleetCatalog::class)->vehicles()));
        $rows=[]; for($i=0;$i<3;$i++) $rows[]=['category'=>'Hybrid SUV','workflow_state'=>'completed','return_date'=>now()->subDays($i)->toDateString()];
        $result=$service->recommend($rows,[['category'=>'Hybrid SUV','rate'=>100]]);
        $this->assertSame(105.0,$result[0]['suggested']);
        $this->assertSame(5,$result[0]['percent']);
    }

    public function test_recommendation_is_reviewed_before_rate_change_and_can_be_dismissed(): void
    {
        for($i=0;$i<3;$i++) DB::connection('demo')->table('demo_workflow_records')->insert([
            'reference'=>'PR-ADMIN-HISTORY-'.$i,'record_type'=>'return','client_email'=>'sample@demo.test','vehicle_id'=>'1','vehicle'=>'Toyota RAV4 Hybrid','category'=>'Hybrid SUV',
            'pickup_date'=>now()->subDays($i+4)->toDateString(),'return_date'=>now()->subDays($i+1)->toDateString(),
            'booking_status'=>'Confirmed','return_status'=>'Completed','workflow_state'=>'completed','estimate'=>267,'daily_rate'=>89,'days'=>3,
            'workflow_data'=>json_encode(['events'=>[]]),'created_at'=>now(),'updated_at'=>now(),
        ]);
        $this->admin()->get('/admin/pricing')->assertOk()->assertSee('suggested CAD $93.45');
        $this->assertSame(89.0,(float)app(\App\Services\FleetCatalog::class)->vehicle(1)['rate']);
        $this->admin()->post('/admin/pricing/recommendation',['category'=>'Hybrid SUV','action'=>'apply'])->assertRedirect();
        $this->assertSame(93.45,app(\App\Services\FleetCatalog::class)->vehicle(1)['rate']);
        $this->assertSame(267.0,(float)app(DemoWorkflowStore::class)->find('PR-ADMIN-HISTORY-0')['estimate']);
        $this->admin()->post('/admin/pricing/recommendation',['category'=>'Hybrid SUV','action'=>'dismiss'])->assertRedirect();
        $this->admin()->get('/admin/pricing')->assertDontSee('suggested CAD');
    }

    public function test_reports_filter_by_year_and_location_and_postgres_mode_denies_demo_admin(): void
    {
        $this->admin()->get('/admin/reports?year=1990')->assertOk()->assertSee('No records for these filters');
        $this->admin()->get('/admin/reports?year='.now()->year.'&location=Edmonton%20South')->assertOk()->assertSee('Recorded estimates');
        config(['app.data_mode'=>'postgres']);
        $this->get('/admin/login')->assertStatus(503);
        $this->admin()->get('/admin')->assertStatus(503);
    }
}
