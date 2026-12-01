<?php
namespace App\Http\Controllers;
use App\Services\{YardTaskQueue,DemoWorkflowStore,DetailingQueue};
use Illuminate\Http\Request;
use RuntimeException;
final class YardTaskController extends Controller {
 public function apply(Request $request,YardTaskQueue $tasks,DemoWorkflowStore $store,DetailingQueue $queue){
  abort_unless(config('app.data_mode')==='demo',403);
  $v=$request->validate(['selected'=>'required|array|min:1|max:100','selected.*'=>'required|string|size:64','priority'=>'required_without:priorities|nullable|in:Urgent,High,Normal,Low','priorities'=>'required_without:priority|array|max:100','priorities.*'=>'required|in:Urgent,High,Normal,Low']);
  if(isset($v['priorities']) && (array_diff_key($v['selected'],$v['priorities']) || array_diff_key($v['priorities'],$v['selected']))) return redirect()->route('yard.dashboard')->withErrors(['queue'=>'Assign a priority to every selected task.']);
  try{$snapshot=$tasks->change($store,$queue,$v['selected'],$v['priorities']??$v['priority']);}catch(RuntimeException $e){return redirect()->route('yard.dashboard')->withErrors(['queue'=>'Tasks changed or could not be saved. Refresh and review again.']);}
  $request->session()->put('yard_task_undo',['expires'=>now()->timestamp+30,'snapshot'=>$snapshot]);
  return redirect()->route('yard.dashboard')->with('status','Task priorities updated.');
 }
 public function undo(Request $request,YardTaskQueue $tasks,DemoWorkflowStore $store,DetailingQueue $queue){
  abort_unless(config('app.data_mode')==='demo',403);
  $u=$request->session()->pull('yard_task_undo');
  if(!$u || $u['expires']<=now()->timestamp) return redirect()->route('yard.dashboard')->withErrors(['queue'=>'Undo expired.']);
  try{$tasks->undo($store,$queue,$u['snapshot']);}catch(RuntimeException $e){return redirect()->route('yard.dashboard')->withErrors(['queue'=>'Undo unavailable: tasks changed or could not be restored.']);}
  return redirect()->route('yard.dashboard')->with('status','Task priorities restored.');
 }
}
