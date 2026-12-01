<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use RuntimeException;
final class YardTaskQueue {
 public function rows(DemoWorkflowStore $store, DetailingQueue $queueService): array {
 $store->ensureReady();
$queue = $queueService->rows($store);
$tasks = [];
foreach (\Illuminate\Support\Facades\DB::connection('demo')->table('demo_workflow_records')->where('record_type','reservation')->where('booking_status','Confirmed')->orderBy('pickup_date')->get() as $r) {
    $tasks[] = ['key'=>'pickup:'.$r->reference,'reference'=>$r->reference,'vehicle'=>$r->vehicle,'type'=>'Pickup','due'=>$r->pickup_date,'status'=>'Readiness unverified','priority'=>'Unscheduled','revision'=>null,'url'=>ctype_digit((string)$r->vehicle_id)?route('yard.vehicle',$r->vehicle_id):route('yard.fleet'),'action'=>'View vehicle'];
}
foreach ($store->returnQueue() as $r) {
    $tasks[] = ['key'=>'return:'.$r['reference'],'reference'=>$r['reference'],'vehicle'=>$r['vehicle'],'type'=>'Return / inspection','due'=>$r['return_date'],'status'=>match($r['workflow_state']){'return_due'=>'Awaiting inspection','inspection'=>'Inspection in progress','damage_review'=>'Damage review','submitting'=>'Submission pending',default=>'Review required'},'priority'=>'Unscheduled','revision'=>null,'url'=>route('yard.return',$r['reference']),'action'=>'Inspect / review'];
}
foreach ($queue as $r) {
    if ($r['detail_status']==='Completed') continue;
    $tasks[] = ['key'=>'detail:'.$r['reference'],'reference'=>$r['reference'],'vehicle'=>$r['vehicle'],'type'=>'Detailing','due'=>$r['next_pickup'],'status'=>$r['detail_status'],'priority'=>$r['priority'],'revision'=>$r['revision'],'url'=>route('yard.detailing'),'action'=>'View queue'];
}
foreach ($store->reinspectionQueue() as $r) {
    $tasks[] = ['key'=>'reinspection:'.$r['reference'],'reference'=>$r['reference'],'vehicle'=>$r['vehicle'],'type'=>'Reinspection','due'=>null,'status'=>$r['workflow_state']==='reinspection_in_progress'?'In progress':'Requested','priority'=>'Unscheduled','revision'=>null,'url'=>route('yard.reinspection'),'action'=>'Review request'];
}

 foreach ($tasks as &$task) {
  $record=$store->find($task['reference']);
  $data=$record['workflow_data'] ?? [];
  $field=$task['type']==='Detailing'?'detailing':'task_priorities';
  $key=$task['type']==='Detailing'?'priority':$task['type'];
  $task['priority']=$data[$field][$key] ?? $task['priority'];
  $task['revision']=$this->revision($task,$data);
 }
 unset($task);
 return $tasks;
 }
 private function revision(array $task,array $data): string {
  unset($task['revision']);
  return hash('sha256',json_encode([$task,$data],JSON_THROW_ON_ERROR));
 }
 private function write(string $ref,array $data): void {
  DB::connection('demo')->table('demo_workflow_records')->where('reference',$ref)->update(['workflow_data'=>json_encode($data,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
 }
 public function change(DemoWorkflowStore $store,DetailingQueue $queue,array $selected,string|array $priority): array {
  return DB::connection('demo')->transaction(function() use($store,$queue,$selected,$priority){
   $rows=collect($this->rows($store,$queue))->keyBy('key'); $undo=[];
   foreach($selected as $key=>$revision){
    $task=$rows->get($key);
    if(!$task || !hash_equals($task['revision'],$revision)) throw new RuntimeException('Tasks changed. Refresh and review again.');
   }
   foreach($selected as $key=>$revision){
    $task=$rows->get($key); $ref=$task['reference']; $data=$store->find($ref)['workflow_data'];
    $field=$task['type']==='Detailing'?'detailing':'task_priorities'; $slot=$task['type']==='Detailing'?'priority':$task['type'];
    $newPriority=is_array($priority)?$priority[$key]:$priority;
    $undo[]=['key'=>$key,'ref'=>$ref,'field'=>$field,'slot'=>$slot,'before'=>$data[$field][$slot]??null,'after'=>$newPriority];
    $data[$field][$slot]=$newPriority; $this->write($ref,$data);
   }
   $after=collect($this->rows($store,$queue))->keyBy('key');
   foreach($undo as &$u) $u['revision']=$after->get($u['key'])['revision']; unset($u);
   return $undo;
  });
 }
 public function undo(DemoWorkflowStore $store,DetailingQueue $queue,array $snapshot): void {
  DB::connection('demo')->transaction(function() use($store,$queue,$snapshot){
   $rows=collect($this->rows($store,$queue))->keyBy('key');
   foreach($snapshot as $u){$task=$rows->get($u['key']); if(!$task || !hash_equals($u['revision'],$task['revision'])) throw new RuntimeException('Undo unavailable: task changed.');}
   foreach($snapshot as $u){$data=$store->find($u['ref'])['workflow_data']; if($u['before']===null) unset($data[$u['field']][$u['slot']]); else $data[$u['field']][$u['slot']]=$u['before']; $this->write($u['ref'],$data);}
  });
 }
}
