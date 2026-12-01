<?php
namespace App\Http\Controllers;
use App\Services\DetailingQueue;
use App\Services\DemoWorkflowStore;
use Illuminate\Http\Request;
use RuntimeException;
final class DetailingController extends Controller
{
    public function index(Request $request,DetailingQueue $queue,DemoWorkflowStore $store) {
        return view('yard.detailing',['rows'=>$queue->rows($store),'title'=>'Detailing']);
    }
    public function apply(Request $request,DetailingQueue $queue,DemoWorkflowStore $store) {
        if ($request->input('operation') === 'transition') {
            $v = $request->validate(['reference'=>'required|string','revision'=>'required|string|size:64','target'=>'required|in:In progress,Completed']);
            try { $queue->transition($store,$v['reference'],$v['revision'],$v['target']); }
            catch (RuntimeException $e) { return back()->withErrors(['queue'=>$e->getMessage()]); }
            return back()->with('status','Detailing status updated.');
        }
        $v=$request->validate(['selected'=>'required|array|min:1|max:100','selected.*'=>'required|string|size:64','priority'=>'required|in:Urgent,High,Normal,Low']);
        try { $snapshot=$queue->change($store,$v['selected'],$v['priority']); }
        catch(RuntimeException $e) { return back()->withErrors(['queue'=>$e->getMessage()]); }
        $request->session()->put('detailing_undo',['expires'=>now()->timestamp+30,'snapshot'=>$snapshot]);
        return back()->with('status','Priorities updated. Undo is available for 30 seconds.');
    }
    public function undo(Request $request,DetailingQueue $queue,DemoWorkflowStore $store) {
        $u=$request->session()->pull('detailing_undo');
        if (!$u || $u['expires']<now()->timestamp) return back()->withErrors(['queue'=>'Undo expired.']);
        try {$queue->undo($store,$u['snapshot']);} catch(RuntimeException $e){return back()->withErrors(['queue'=>$e->getMessage()]);}
        return back()->with('status','Priorities restored.');
    }
}
