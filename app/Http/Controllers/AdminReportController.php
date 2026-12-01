<?php
namespace App\Http\Controllers;
use App\Services\{AdminReportCenter,AdminNavigation,DemoWorkflowStore,FleetCatalog,OfficeOperationsDashboard,VehicleImageCatalog};
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
final class AdminReportController extends Controller
{
 public function index(Request $request, AdminReportCenter $service) {
  $types=AdminReportCenter::TYPES; $mode=$request->query('mode','templates');
  $disk=Storage::disk('local'); $folder='admin-reports/'.hash('sha256',(string)$request->session()->get('demo_staff.email'));
  $id=$request->input('id',''); $validId=is_string($id)&&preg_match('/^[a-f0-9]{24}$/D',$id); $path=$validId?$folder.'/'.$id.'.json':null;
  $isSaved=$path&&$disk->exists($path);
  $draft=$request->session()->get('admin_report_draft');
  $report=$path&&$disk->exists($path)?json_decode($disk->get($path),true):(($validId&&($draft['id']??null)===$id)?$draft:null);
  if($request->isMethod('post')) {
   $action=$request->validate(['action'=>['required',Rule::in(['generate','save','delete'])]])['action'];
   if($action==='generate') {
    $f=$request->validate(['type'=>['required',Rule::in(array_keys($types))],'from'=>'required|date_format:Y-m-d','to'=>'required|date_format:Y-m-d|after_or_equal:from','location'=>'nullable|string|max:200','category'=>'nullable|string|max:200']);
    $f['location']=$f['location']??'';$f['category']=$f['category']??'';
    $records=app(DemoWorkflowStore::class)->officeRecords();$fleet=$f['type']==='fleet'?app(OfficeOperationsDashboard::class)->build(app(DemoWorkflowStore::class),app(FleetCatalog::class),app(VehicleImageCatalog::class))['fleet']:[];
    $report=$service->build($records,$fleet,$f);$request->session()->put('admin_report_draft',$report);
    return redirect()->route('admin.reports',['mode'=>'preview','id'=>$report['id']]);
   }
   abort_unless($report&&$path,404);
   if($action==='save'){abort_unless($disk->put($path,json_encode($report,JSON_THROW_ON_ERROR)),500);if($request->expectsJson())return response()->json(['saved'=>true]);return redirect()->route('admin.reports',['mode'=>'history'])->with('report_notice','Report saved.');}
   abort_unless($disk->exists($path),404);$disk->delete($path);if(($draft['id']??null)===$id)$request->session()->forget('admin_report_draft');return redirect()->route('admin.reports',['mode'=>'history'])->with('report_notice','Report deleted.');
  }
  if(in_array($mode,['preview','csv'],true))abort_unless($report,404);
  if($mode==='csv')return response()->streamDownload(function()use($report){$out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");$write=fn($r)=>fputcsv($out,array_map([AdminReportCenter::class,'csvCell'],$r),',','"','');$write([$report['title']]);foreach($report['filters'] as $k=>$v)$write([$k,$v]);foreach($report['summary'] as $k=>$v)$write([$k,$v]);$write([]);$write($report['headers']);foreach($report['details'] as $r)$write($r);fclose($out);},'prairierentals-'.$id.'.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
  abort_unless(in_array($mode,['templates','create','preview','history'],true),404);
  $branches=[];$categories=[];$history=null;$selected=$request->query('type','rental');
  if($mode==='create'){$catalog=app(FleetCatalog::class);$records=app(DemoWorkflowStore::class)->officeRecords();$branches=collect(array_column($catalog->locations(),'name'))->merge(array_column($records,'pickup_location'))->filter()->unique()->sort()->values();$categories=collect(array_column($catalog->vehicles(),'category'))->merge(array_column($records,'category'))->filter()->unique()->sort()->values();}
  if(in_array($mode,['history','templates'],true)){$items=collect($disk->files($folder))->filter(fn($p)=>str_ends_with($p,'.json'))->map(fn($p)=>json_decode($disk->get($p),true))->filter()->sortByDesc('created')->values();$page=max(1,(int)$request->query('page',1));$history=new LengthAwarePaginator($items->forPage($page,5),$items->count(),5,$page,['path'=>$request->url(),'query'=>['mode'=>'history']]);}
  return view('admin.reports',compact('types','mode','branches','categories','history','selected','report','isSaved')+['title'=>'Reports','navigation'=>app(AdminNavigation::class)->items('admin.reports')]);
 }
}
