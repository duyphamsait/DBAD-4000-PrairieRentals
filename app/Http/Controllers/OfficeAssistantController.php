<?php

namespace App\Http\Controllers;

use App\Services\DemoWorkflowStore;
use App\Services\OfficeAssistantAnalysis;
use App\Services\OfficeReservationReassignment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

final class OfficeAssistantController extends Controller
{
    public function show()
    {
        return redirect()->route('office.dashboard');
    }
    public function capture(Request $request)
    {
        $data=$request->validate(['request'=>['required','string','min:5','max:500']]);
        $request->session()->put('office.assistant',['state'=>'capture','request'=>$data['request'],'result'=>null]);
        return redirect()->route('office.dashboard');
    }
    public function consent(Request $request)
    {
        $flow=$request->session()->get('office.assistant'); abort_unless(is_array($flow)&&($flow['state']??null)==='capture',409);
        if($request->input('consent')!=='yes') { $flow['state']='declined'; $request->session()->put('office.assistant',$flow); return redirect()->route('office.dashboard'); }
        $flow['state']='loading'; $request->session()->put('office.assistant',$flow); return redirect()->route('office.dashboard');
    }
    public function stop(Request $request)
    {
        $flow=$request->session()->get('office.assistant'); abort_unless(is_array($flow)&&($flow['state']??null)==='loading',409);
        $flow['state']='stopped'; $request->session()->put('office.assistant',$flow); return redirect()->route('office.dashboard');
    }
    public function continue(Request $request, OfficeAssistantAnalysis $analysis)
    {
        $flow=$request->session()->get('office.assistant'); abort_unless(is_array($flow)&&in_array($flow['state']??null,['loading','stopped'],true),409);
        try {
            $flow['result']=$analysis->analyze($flow['request']); $flow['state']=$flow['result']['state'];
        } catch (Throwable $e) {
            report($e);
            $flow['state']='failed';
            $flow['result']=['state'=>'failed','message'=>'The optional analysis could not be completed. Your request remains available for manual review.','reservation'=>null,'candidates'=>[],'untrusted'=>false];
        }
        $request->session()->put('office.assistant',$flow);
        return redirect()->route('office.dashboard');
    }
    public function edit(Request $request)
    {
        $flow=$request->session()->get('office.assistant'); abort_unless(is_array($flow),404); $flow['state']='capture'; $flow['result']=null; $request->session()->put('office.assistant',$flow); return redirect()->route('office.dashboard');
    }
    public function approve(Request $request, DemoWorkflowStore $store, OfficeReservationReassignment $reassignment)
    {
        $data=$request->validate(['reference'=>['required','string'],'replacement_vehicle_id'=>['required','integer'],'reason'=>['required','string','min:8','max:500']]);
        $flow=$request->session()->get('office.assistant'); abort_unless(is_array($flow)&&($flow['state']??null)==='verified',409);
        $record=$store->find($data['reference']); abort_unless($record&&$record['record_type']==='reservation',404);
        $candidate=collect($reassignment->candidates($record))->firstWhere('id',(int)$data['replacement_vehicle_id']);
        if(!$candidate||!$candidate['eligible']) return back()->withInput()->withErrors(['replacement_vehicle_id'=>'This recommendation is no longer verified.']);
        $operation=(string)Str::uuid(); $request->session()->put('office.reassignment.'.$operation,['reference'=>$record['reference'],'expected_vehicle_id'=>$record['vehicle_id'],'replacement_vehicle_id'=>(string)$candidate['id'],'operation_id'=>$operation,'reason'=>$data['reason'],'source'=>'assistant','replacement'=>$candidate,'current_vehicle'=>$record['vehicle']]);
        return redirect()->route('office.reassignments.show',$operation);
    }
}
