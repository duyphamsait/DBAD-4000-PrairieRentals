<?php
namespace App\Services;

final class AdminReportCenter
{
    public const TYPES = ['rental'=>'Rental Activity','financial'=>'Financial Estimates','fleet'=>'Fleet Status','location'=>'Location Performance'];
    public function build(array $records, array $fleet, array $f): array
    {
        $match = fn($r,$key,$value) => $value === '' || ($r[$key] ?? '') === $value;
        $rows = array_values(array_filter($records, fn($r) => $match($r,'pickup_location',$f['location']) && $match($r,'category',$f['category']) && !empty($r['pickup_date']) && substr($r['pickup_date'],0,10) >= $f['from'] && substr($r['pickup_date'],0,10) <= $f['to']));
        $groups=[]; $details=[]; $summary=[];
        if ($f['type']==='fleet') {
            $vehicles=array_filter($fleet['rows'] ?? [],fn($r)=>$match($r,'location_name',$f['location']) && $match($r,'category',$f['category']));
            foreach($vehicles as $r) { $state=$r['fleet_state']??'unverified'; $groups[$state]=($groups[$state]??0)+1; $details[]=[$r['name']??$r['id'],$r['category']??'',$r['location_name']??'',ucfirst($state)]; }
            $headers=['Vehicle','Category','Location','Status']; $summary=['Vehicles'=>count($vehicles),'Ready'=>$groups['ready']??0,'Rented'=>$groups['rented']??0,'Unverified'=>$groups['unverified']??0];
        } else {
            $total=0; $known=0; $completed=0; $reservations=0;
            foreach($rows as $r) {
                $key=$f['type']==='location'?($r['pickup_location']??'Unspecified'):($f['type']==='financial'?($r['category']??'Unspecified'):substr($r['pickup_date'],0,7));
                $groups[$key]=($groups[$key]??0)+($f['type']==='financial'?(float)($r['estimate']??0):1);
                if(isset($r['estimate'])) {$total+=(float)$r['estimate']; $known++;}
                $completed+=(int)(($r['workflow_state']??'')==='completed'); $reservations+=(int)(($r['record_type']??'')==='reservation');
                $details[]=[$r['reference']??'',substr($r['pickup_date'],0,10),$r['pickup_location']??'Unspecified',$r['category']??'Unspecified',$r['workflow_state']??'',isset($r['estimate'])?number_format((float)$r['estimate'],2,'.',''):''];
            }
            $headers=['Reference','Pickup date','Location','Category','Workflow status','Estimate (CAD)'];
            $summary=$f['type']==='financial'?['Recorded estimates (CAD)'=>number_format($total,2),'Records with estimate'=>$known,'Missing estimate'=>count($rows)-$known]:['Records'=>count($rows),'Reservations'=>$reservations,'Completed'=>$completed];
        }
        if($f['type']==='rental') ksort($groups); else arsort($groups);
        return ['id'=>bin2hex(random_bytes(12)),'title'=>self::TYPES[$f['type']],'filters'=>$f,'created'=>date('c'),'summary'=>$summary,'groups'=>$groups,'headers'=>$headers,'details'=>$details];
    }
    public static function csvCell($v): string { $v=(string)$v; return preg_match('/^[\s]*[=+\-@\t\r]/u',$v)?"'".$v:$v; }
}
