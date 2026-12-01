<?php

namespace App\Http\Controllers;

use App\Services\AdminDemoStore;
use App\Services\AdminNavigation;
use App\Services\AdminPricingInsights;
use App\Services\DemoWorkflowStore;
use App\Services\FleetCatalog;
use App\Services\OfficeOperationsDashboard;
use App\Services\VehicleImageCatalog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

final class AdminController extends Controller
{
    private const SECTIONS = ['accounts','vehicles','categories','locations'];
    private const ROLES = ['admin','office_staff','yard_staff','client'];

    public function login() { abort_unless(config('app.data_mode') === 'demo', 503); return view('admin.login', ['account'=>config('app.demo_admin')]); }

    public function authenticate(Request $request, AdminDemoStore $store)
    {
        abort_unless(config('app.data_mode') === 'demo', 503);
        $input = $request->validate(['email'=>['required','email'], 'password'=>['required','string']]);
        if (! $store->authenticate($input['email'], $input['password'], 'admin')) return back()->withInput($request->only('email'))->withErrors(['email'=>'The Admin demo email or password is incorrect.']);
        $request->session()->put('demo_staff', ['email'=>mb_strtolower($input['email']), 'role'=>'admin']);
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request) { $request->session()->forget('demo_staff'); $request->session()->regenerateToken(); return redirect()->route('admin.login'); }

    private function page(string $view, string $title, string $route, array $data = [])
    {
        return view('admin.'.$view, ['title'=>$title, 'navigation'=>app(AdminNavigation::class)->items($route), ...$data]);
    }

    private function records(): array { return app(DemoWorkflowStore::class)->officeRecords(); }
    private function vehicles(): array { return app(FleetCatalog::class)->vehicles(); }
    private function fleet(): array { return app(OfficeOperationsDashboard::class)->build(app(DemoWorkflowStore::class), app(FleetCatalog::class), app(VehicleImageCatalog::class))['fleet']; }

    public function dashboard()
    {
        $records=$this->records(); $vehicles=$this->vehicles(); $fleet=$this->fleet();
        $reservations=array_values(array_filter($records, fn($r)=>$r['record_type']==='reservation'));
        $completed=array_values(array_filter($records, fn($r)=>$r['workflow_state']==='completed'));
        $years=[]; foreach($records as $r) if($r['pickup_date']) $years[substr($r['pickup_date'],0,4)]=true;
        $year=(int) request()->query('year', max(array_keys($years) ?: [(int)now()->format('Y')]));
        $monthly=array_fill(1,12,0);
        foreach($records as $r) if($r['pickup_date'] && (int)substr($r['pickup_date'],0,4)===$year) $monthly[(int)substr($r['pickup_date'],5,2)]++;
        $annual=[]; foreach($records as $r) if($r['pickup_date']) { $y=substr($r['pickup_date'],0,4); $annual[$y]=($annual[$y]??0)+1; }
        $categories=array_count_values(array_column($vehicles,'category'));
        $locations=array_count_values(array_column($vehicles,'location_name'));
        $insights=app(AdminPricingInsights::class)->recommend($records,$vehicles);
        $customerEmails=array_column($records,'client_email');
        if(Schema::connection('demo')->hasTable('demo_client_profiles')) $customerEmails=[...$customerEmails,...DB::connection('demo')->table('demo_client_profiles')->pluck('email')->all()];
        foreach(app(AdminDemoStore::class)->accounts() as $account) if($account['role']==='client') $customerEmails[]=$account['email'];
        $customerCount=count(array_unique(array_map('mb_strtolower',$customerEmails)));
        return $this->page('dashboard','Admin overview','admin.dashboard',compact('records','vehicles','fleet','reservations','completed','monthly','annual','categories','locations','year','years','insights','customerCount'));
    }

    public function index(Request $request, string $section, AdminDemoStore $store, FleetCatalog $catalog)
    {
        abort_unless(in_array($section,self::SECTIONS,true),404);
        $vehicles=$catalog->vehicles(); $fleet=$this->fleet();
        $data=match($section) {
            'accounts'=>array_values(array_map(fn($a)=>array_diff_key($a,['password_hash'=>true]),$store->accounts())),
            'vehicles'=>array_map(fn($v)=>[...$v,'status'=>collect($fleet['rows'])->firstWhere('id',$v['id'])['fleet_state']??'unverified'],$vehicles),
            'categories'=>array_map(fn($name)=>['id'=>$name,'name'=>$name,'description'=>$store->find('category',$name)['description']??(collect($vehicles)->firstWhere('category',$name)['category_description']??''),'count'=>count(array_filter($vehicles,fn($v)=>$v['category']===$name))],$catalog->categories()),
            'locations'=>array_map(fn($l)=>[...$l,'count'=>count(array_filter($vehicles,fn($v)=>(string)$v['location_id']===(string)$l['id'])),'available'=>count(array_filter($fleet['rows'],fn($v)=>(string)$v['location_id']===(string)$l['id']&&$v['fleet_state']==='ready'))],$catalog->locations()),
        };
        $q=mb_strtolower(trim((string)$request->query('q','')));
        $role=(string)$request->query('role','');
        $data=array_values(array_filter($data,fn($r)=>($q===''||str_contains(mb_strtolower(implode(' ',array_filter([$r['name']??'',$r['email']??'',$r['model']??'',$r['city']??'',$r['id']??'']))),$q))&&($section!=='accounts'||$role===''||($r['role']??'')===$role)));
        $vehicleCounts=array_count_values(array_column($data,'status'));
        $status=(string)$request->query('status',''); $category=(string)$request->query('category',''); $location=(string)$request->query('location','');
        if($section==='vehicles') $data=array_values(array_filter($data,fn($v)=>($status===''||$v['status']===$status)&&($category===''||$v['category']===$category)&&($location===''||(string)$v['location_id']===$location)));
        $categories=$catalog->categories(); $locations=$catalog->locations();
        $perPage=(int)$request->query('per_page',5);
        if(!in_array($perPage,[5,10,20,50],true)) $perPage=5;
        $page=min(max(1,(int)$request->query('page',1)),max(1,(int)ceil(count($data)/$perPage)));
        $rows=new LengthAwarePaginator(array_slice($data,($page-1)*$perPage,$perPage),count($data),$perPage,$page,['path'=>$request->url(),'query'=>$request->query()]);
        return $this->page('index',ucfirst($section),'admin.'.$section.'.index',compact('section','rows','q','role','vehicleCounts','status','category','location','categories','locations'));
    }

    public function form(string $section, ?string $id = null, AdminDemoStore $store = new AdminDemoStore())
    {
        abort_unless(in_array($section,self::SECTIONS,true),404);
        $record=$id===null?null:$this->findEntity($section,$id,$store);
        if($id!==null) abort_unless($record,404);
        return $this->page('form',($id===null?'Add ':'Edit ').ucfirst(rtrim($section,'s')),'admin.'.$section.'.index',['section'=>$section,'record'=>$record,'id'=>$id,'categories'=>app(FleetCatalog::class)->categories(),'locations'=>app(FleetCatalog::class)->locations(),'roles'=>self::ROLES]);
    }

    public function detail(string $section, string $id, AdminDemoStore $store)
    {
        abort_unless(in_array($section,self::SECTIONS,true),404);
        $record=$this->findEntity($section,$id,$store); abort_unless($record,404);
        if($section==='vehicles') $record['status']=collect($this->fleet()['rows'])->firstWhere('id',$record['id'])['fleet_state']??'unverified';
        $related=$section==='vehicles'?array_values(array_filter($this->records(),fn($r)=>(string)$r['vehicle_id']===(string)$id)):[];
        return $this->page('detail','Admin details','admin.'.$section.'.index',compact('section','record','id','related'));
    }

    private function findEntity(string $section,string $id,AdminDemoStore $store): ?array
    {
        return match($section) {
            'accounts'=>($a=$store->account($id))?array_diff_key($a,['password_hash'=>true]):null,
            'vehicles'=>app(FleetCatalog::class)->vehicle($id),
            'categories'=>in_array($id,app(FleetCatalog::class)->categories(),true)?['id'=>$id,'name'=>$id,'description'=>$store->find('category',$id)['description']??'']:null,
            'locations'=>collect(app(FleetCatalog::class)->locations())->firstWhere('id',(int)$id),
            default=>null,
        };
    }

    public function save(Request $request,string $section,?string $id,AdminDemoStore $store)
    {
        abort_unless(in_array($section,self::SECTIONS,true),404);
        if($id!==null) abort_unless($this->findEntity($section,$id,$store),404);
        if($section==='accounts') {
            $input=$request->validate(['name'=>['required','string','max:100'],'email'=>$id?['required','email',Rule::in([$id])]:['required','email','max:254'],'role'=>['required',Rule::in(self::ROLES)],'active'=>['required','boolean'],'location_id'=>['nullable','integer'],'password'=>$id?['nullable','string','min:8','max:200']:['required','string','min:8','max:200']]);
            $email=mb_strtolower($input['email']);
            if(!empty($input['location_id']) && !collect(app(FleetCatalog::class)->locations())->firstWhere('id',(int)$input['location_id'])) return back()->withInput()->withErrors(['location_id'=>'Choose an existing location.']);
            if(!$id && $store->account($email)) return back()->withInput()->withErrors(['email'=>'This email already has an account.']);
            if($id===session('demo_staff.email') && ($input['role']!=='admin'||!(bool)$input['active'])) return back()->withInput()->withErrors(['role'=>'You cannot remove your own Admin access.']);
            $existing=$id?$store->account($id):[];
            $admins=array_filter($store->accounts(),fn($a)=>$a['role']==='admin'&&$a['active']);
            if($id && ($existing['role']??'')==='admin' && ($input['role']!=='admin'||!(bool)$input['active']) && count($admins)<=1) return back()->withInput()->withErrors(['role'=>'The last active administrator must remain enabled.']);
            $password=$input['password']??null;
            $store->put('account',$email,[...$existing,'name'=>$input['name'],'email'=>$email,'role'=>$input['role'],'active'=>(bool)$input['active'],'location_id'=>$input['location_id']??null,'password_hash'=>$password?Hash::make($password):($existing['password_hash']??Hash::make(config('app.demo_admin.password')))]);
            $id=$email;
        } elseif($section==='vehicles') {
            $input=$request->validate(['manufacturer'=>['required','string','max:80'],'model'=>['required','string','max:80'],'year'=>['required','integer','between:1990,2100'],'vin'=>['nullable','string','max:32'],'license_plate'=>['nullable','string','max:32'],'category'=>['required','string'],'location_id'=>['required','integer'],'transmission'=>['nullable','string','max:50'],'fuel_type'=>['nullable','string','max:50'],'seats'=>['nullable','integer','between:1,30'],'mileage'=>['nullable','integer','min:0'],'features'=>['nullable','string','max:2000'],'rate'=>['required','numeric','between:1,10000'],'condition'=>['nullable','string','max:50'],'vehicle_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:5120'],'remove_image'=>['nullable','boolean']]);
            abort_unless(in_array($input['category'],app(FleetCatalog::class)->categories(),true),422);
            $location=collect(app(FleetCatalog::class)->locations())->firstWhere('id',(int)$input['location_id']); abort_unless($location,422);
            foreach($this->vehicles() as $v) if((string)$v['id']!==(string)$id) foreach(['vin','license_plate'] as $field) if(!empty($input[$field])&&mb_strtolower($input[$field])===mb_strtolower((string)($v[$field]??''))) return back()->withInput()->withErrors([$field=>'This vehicle identifier is already in use.']);
            $id ??= (string)$store->nextId('vehicle',1000);
            $previous=$store->find('vehicle',$id)??[];
            $imagePath=$previous['image_path']??null;
            if($request->hasFile('vehicle_image')) {
                $file=$request->file('vehicle_image');
                $filename=(string) \Illuminate\Support\Str::uuid().'.'.$file->extension();
                $file->move(public_path('images/admin-vehicles'),$filename);
                $imagePath='images/admin-vehicles/'.$filename;
            } elseif($request->boolean('remove_image')) $imagePath='';
            unset($input['vehicle_image'],$input['remove_image']);
            $store->put('vehicle',$id,['image_path'=>$imagePath,...($this->findEntity('vehicles',$id,$store)??[]),...$input,'image_path'=>$imagePath,'id'=>(int)$id,'name'=>$input['manufacturer'].' '.$input['model'],'city'=>$location['city'],'province'=>$location['province'],'location_name'=>$location['name'],'location_id'=>(int)$input['location_id'],'category_description'=>$store->find('category',$input['category'])['description']??'','vehicle_kind'=>$input['category'],'features'=>array_values(array_filter(array_map('trim',explode(',',(string)($input['features']??'')))))]);
        } elseif($section==='categories') {
            $input=$request->validate(['name'=>['required','string','max:100'],'description'=>['nullable','string','max:500']]);
            if($id && $id!==$input['name']) return back()->withInput()->withErrors(['name'=>'Category names are fixed after creation to preserve vehicle links.']);
            if(!$id && in_array($input['name'],app(FleetCatalog::class)->categories(),true)) return back()->withInput()->withErrors(['name'=>'This category already exists.']);
            $id=$input['name']; $store->put('category',$id,$input);
        } else {
            $input=$request->validate(['name'=>['required','string','max:120'],'city'=>['required','string','max:80'],'province'=>['required','string','max:40'],'address'=>['nullable','string','max:200'],'postalcode'=>['nullable','string','max:20'],'email'=>['nullable','email'],'phone'=>['nullable','string','max:30']]);
            $id ??= (string)$store->nextId('location',1000);
            $store->put('location',$id,[...($this->findEntity('locations',$id,$store)??[]),...$input,'id'=>(int)$id]);
        }
        return redirect()->route('admin.'.$section.'.show',$id)->with('status','Demo record saved.');
    }

    public function pricing(AdminDemoStore $store)
    {
        $vehicles=$this->vehicles(); $rates=[];
        foreach($vehicles as $vehicle) $rates[$vehicle['category']] ??= (float)($vehicle['rate']??0);
        $insights=app(AdminPricingInsights::class)->recommend($this->records(),$vehicles);
        $dismissed=$store->all('dismissed_recommendation');
        $insights=array_values(array_filter($insights,fn($r)=>!isset($dismissed[$r['category']])));
        return $this->page('pricing','Pricing','admin.pricing.index',compact('rates','insights'));
    }

    public function updateRate(Request $request, AdminDemoStore $store)
    {
        $input=$request->validate(['category'=>['required','string'],'daily'=>['required','numeric','between:1,10000']]);
        abort_unless(in_array($input['category'],app(FleetCatalog::class)->categories(),true),404);
        $store->put('rate',$input['category'],['daily'=>(float)$input['daily']]);
        return back()->with('status','Future demo rates updated. Existing reservation estimates are unchanged.');
    }

    public function recommendation(Request $request, AdminDemoStore $store)
    {
        $input=$request->validate(['category'=>['required','string'],'action'=>['required',Rule::in(['apply','dismiss'])]]);
        $recommendations=app(AdminPricingInsights::class)->recommend($this->records(),$this->vehicles());
        $match=collect($recommendations)->firstWhere('category',$input['category']); abort_unless($match,409,'Recommendation is no longer available.');
        if($input['action']==='apply') $store->put('rate',$input['category'],['daily'=>$match['suggested']]);
        else $store->put('dismissed_recommendation',$input['category'],['at'=>now()->toIso8601String()]);
        return back()->with('status',$input['action']==='apply'?'Suggested demo rate applied to future bookings.':'Recommendation dismissed.');
    }

    public function reports(Request $request)
    {
        $records=$this->records(); $vehicles=$this->vehicles();
        $year=(int)$request->query('year',now()->year); $location=(string)$request->query('location','');
        $filtered=array_values(array_filter($records,fn($r)=>($year===0||str_starts_with((string)$r['pickup_date'],(string)$year))&&($location===''||$r['pickup_location']===$location)));
        $months=array_fill(1,12,0); $categories=[]; $locations=[]; $estimate=0;
        foreach($filtered as $r) { if($r['pickup_date']) $months[(int)substr($r['pickup_date'],5,2)]++; $categories[$r['category']??'Unspecified']=($categories[$r['category']??'Unspecified']??0)+1; $locations[$r['pickup_location']??'Unspecified']=($locations[$r['pickup_location']??'Unspecified']??0)+1; $estimate+=(float)($r['estimate']??0); }
        $annual=[]; foreach($records as $r) if($r['pickup_date']) { $y=substr($r['pickup_date'],0,4); $annual[$y]=($annual[$y]??0)+1; }
        $fleet=$this->fleet(); $branches=app(FleetCatalog::class)->locations();
        return $this->page('reports','Reports','admin.reports',compact('records','filtered','vehicles','year','location','months','categories','locations','estimate','annual','fleet','branches'));
    }

    public function inventory() { return $this->page('inventory','Parts & Inventory','admin.inventory'); }
    public function settings() { return $this->page('settings','Settings','admin.settings',['account'=>app(AdminDemoStore::class)->account(session('demo_staff.email'))]); }
}
