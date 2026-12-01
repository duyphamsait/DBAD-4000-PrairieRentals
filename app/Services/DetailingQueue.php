<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use RuntimeException;

final class DetailingQueue
{
    public function rows(DemoWorkflowStore $store): array
    {
        $returns = $store->yardRecords();
        $bookings = DB::connection('demo')->table('demo_workflow_records')->whereIn('booking_status', ['Confirmed','Active'])->get();
        $rows = [];
        foreach ($returns as $r) {
            if ($r['workflow_state'] !== 'completed' || !empty($r['workflow_data']['damages'])) continue;
            $d = $r['workflow_data']['detailing'] ?? [];
            $next = $bookings->filter(fn($b) => $b->vehicle_id === $r['vehicle_id'] && $b->license_plate && $b->license_plate === $r['license_plate'] && $b->pickup_date >= now()->toDateString())->sortBy('pickup_date')->first();
            $date = $next?->pickup_date;
            $days = $date ? (int) now()->startOfDay()->diffInDays(Carbon::parse($date)->startOfDay(), false) : null;
            $priority = $days === null ? 'Unscheduled' : ($days <= 0 ? 'High' : ($days <= 3 ? 'Normal' : 'Low'));
            $rows[] = [...$r, 'next_pickup'=>$date, 'calculated'=>$priority, 'priority'=>$d['priority'] ?? $priority, 'detail_status'=>$d['status'] ?? 'Not started', 'revision'=>hash('sha256',json_encode($r['workflow_data'])), 'confidence'=>'Low'];
        }
        return $rows;
    }
    public function change(DemoWorkflowStore $store, array $selected, string $priority): array
    {
        return DB::connection('demo')->transaction(function() use ($store,$selected,$priority) {
            $rows = collect($this->rows($store))->keyBy('reference'); $undo=[];
            foreach ($selected as $ref=>$revision) {
                $r=$rows->get($ref);
                if (!$r || !hash_equals($r['revision'],$revision) || $r['detail_status']==='Completed') throw new RuntimeException('Queue changed. Refresh and review again.');
                $data=$r['workflow_data']; $before=$data['detailing'] ?? null;
                $data['detailing']['priority']=$priority;
                $this->write($r,$data);
                $undo[$ref]=['before'=>$before,'after'=>hash('sha256',json_encode($data))];
            }
            return $undo;
        });
    }
    public function undo(DemoWorkflowStore $store,array $snapshot): void
    {
        DB::connection('demo')->transaction(function() use ($store,$snapshot) {
            foreach ($snapshot as $ref=>$s) {
                $r=$store->find($ref);
                if (!$r || hash('sha256',json_encode($r['workflow_data']))!==$s['after']) throw new RuntimeException('Undo unavailable: record changed.');
                $data=$r['workflow_data'];
                if ($s['before']===null) unset($data['detailing']); else $data['detailing']=$s['before'];
                $this->write($r,$data);
            }
        });
    }
    public function transition(DemoWorkflowStore $store, string $ref, string $revision, string $target): void
    {
        DB::connection('demo')->transaction(function () use ($store, $ref, $revision, $target) {
            $r = collect($this->rows($store))->firstWhere('reference', $ref);
            if (!$r || !hash_equals($r['revision'], $revision)) throw new RuntimeException('Queue changed. Refresh and review again.');
            $allowed = ['Not started'=>'In progress', 'In progress'=>'Completed'];
            if (($allowed[$r['detail_status']] ?? null) !== $target) throw new RuntimeException('Invalid detailing transition.');
            $data = $r['workflow_data'];
            $data['detailing']['status'] = $target;
            $data['detailing'][$target === 'Completed' ? 'completed_at' : 'started_at'] = now()->toIso8601String();
            $this->write($r, $data);
        });
    }
    private function write(array $r,array $data): void
    {
        DB::connection('demo')->table('demo_workflow_records')->where('reference',$r['reference'])->update(['workflow_data'=>json_encode($data,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
    }
}
