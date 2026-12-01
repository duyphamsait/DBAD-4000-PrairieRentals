<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use LogicException;
final class DemoCheckoutBackfill
{
 public function __construct(private DemoWorkflowStore $workflows) {}
 private const MAP=[
 'PR-YARD-1001'=>['checkout_odometer'=>24680,'checkout_fuel'=>'full','checkout_energy_type'=>'fuel','checkout_location'=>'Calgary International Airport','known_damage_status'=>'confirmed_none','known_damage'=>[]],
 'PR-YARD-1002'=>['checkout_odometer'=>31842,'checkout_fuel'=>'three_quarter','checkout_energy_type'=>'fuel','checkout_location'=>'Edmonton South','known_damage_status'=>'recorded','known_damage'=>[['location'=>'Passenger door','description'=>'Pre-existing minor scratch']]],
 'PR-YARD-1003'=>['checkout_odometer'=>55210,'checkout_fuel'=>'half','checkout_energy_type'=>'fuel','checkout_location'=>'Calgary International Airport','known_damage_status'=>'confirmed_none','known_damage'=>[]],
 'PR-YARD-1004'=>['checkout_odometer'=>18240,'checkout_fuel'=>'electric','checkout_battery_percent'=>92,'checkout_energy_type'=>'battery','checkout_location'=>'Vancouver Downtown','known_damage_status'=>'recorded','known_damage'=>[['location'=>'Rear bumper','description'=>'Pre-existing minor dent']]],
 'PR-ACTIVE-1005'=>['checkout_odometer'=>40310,'checkout_fuel'=>'full','checkout_energy_type'=>'fuel','checkout_location'=>'Calgary International Airport','known_damage_status'=>'confirmed_none','known_damage'=>[]],
 ];
 public function run(bool $dryRun=false): array {
  if(config('app.data_mode')!=='demo') throw new LogicException('Demo checkout backfill is disabled outside demo mode.');
  $this->workflows->ensureReady();$db=DB::connection('demo');$db->getPdo();$result=['updated'=>0,'preserved'=>0,'drafts_preserved'=>0,'missing'=>[],'invalid_drafts'=>[]];
  $work=function()use($db,$dryRun,&$result){
   foreach(self::MAP as $ref=>$map){
    $row=$db->table('demo_workflow_records')->where('reference',$ref)->first();
    if(!$row){$result['missing'][]=$ref;continue;}
    $data=json_decode((string)$row->workflow_data,true);$data=is_array($data)?$data:[];$changed=false;
    foreach($map as $key=>$value)if(!array_key_exists($key,$data)){$data[$key]=$value;$changed=true;}
    foreach(['checkout_at'=>$row->pickup_date?$row->pickup_date.'T09:00:00-07:00':null,'checkout_vehicle'=>$row->vehicle,'checkout_reference'=>$row->reference] as $key=>$value)if(!array_key_exists($key,$data)){$data[$key]=$value;$changed=true;}
    if($changed){$result['updated']++;if(!$dryRun)$db->table('demo_workflow_records')->where('id',$row->id)->update(['workflow_data'=>json_encode($data,JSON_THROW_ON_ERROR),'updated_at'=>now()]);}else $result['preserved']++;
    $drafts=Schema::connection('demo')->hasTable('demo_inspection_drafts') ? DB::connection('demo')->table('demo_inspection_drafts')->where('record_id',$row->id)->get(['payload']) : collect();$result['drafts_preserved']+=$drafts->count();
    foreach($drafts as $draft){$payload=json_decode($draft->payload,true);$odo=$payload['values']['odometer']??null;if(is_numeric($odo)&&isset($data['checkout_odometer'])&&(int)$odo<(int)$data['checkout_odometer'])$result['invalid_drafts'][]=$ref;}
   }
  };
  if($dryRun)$work();else $db->transaction($work);
  return $result;
 }
}
