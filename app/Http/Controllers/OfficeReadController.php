<?php

namespace App\Http\Controllers;

use App\Services\DemoWorkflowStore;
use App\Services\FleetCatalog;
use App\Services\OfficeNavigation;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class OfficeReadController extends Controller
{
    public function fleet(Request $request, DemoWorkflowStore $store, FleetCatalog $catalog, OfficeNavigation $nav)
    {
        $data = $this->fleetRows($store, $catalog);
        $q = $request->query('q', '');
        $q = is_string($q) ? trim($q) : '';
        $filter = $request->query('filter', 'all');
        if (!in_array($filter, ['all','ready','rented','preparing','maintenance','unverified'], true)) $filter = 'all';
        $display = $request->query('view') === 'cards' ? 'cards' : 'table';
        $matches = array_values(array_filter($data, fn($r) => ($filter === 'all' || $r['fleet_state'] === $filter) && ($q === '' || str_contains(mb_strtolower($r['name'].' '.$r['category'].' '.$r['location_name'].' '.$r['id']), mb_strtolower($q)))));
        $page = min(max(1, (int)$request->query('page',1)), max(1,(int)ceil(count($matches)/10)));
        $rows = new LengthAwarePaginator(array_slice($matches,($page-1)*10,10),count($matches),10,$page,['path'=>$request->url(),'query'=>['filter'=>$filter,'q'=>$q,'view'=>$display]]);
        return view('office.read.fleet',['title'=>'Fleet','rows'=>$rows,'query'=>$q,'filter'=>$filter,'display'=>$display,'total'=>count($data),'counts'=>array_count_values(array_column($data,'fleet_state')),'navigation'=>$nav->items('office.fleet.index')]);
    }
    public function vehicle(string $id, DemoWorkflowStore $store, FleetCatalog $catalog, OfficeNavigation $nav)
    {
        $vehicle = collect($this->fleetRows($store,$catalog))->firstWhere('id',(int)$id); abort_unless($vehicle,404);
        $records = $store->forVehicle((string)$id);
        return view('office.read.detail',['title'=>'Vehicle details','heading'=>$vehicle['name'],'description'=>$vehicle['category'].' · '.$vehicle['location_name'],'record'=>$vehicle,'rows'=>$records,'kind'=>'vehicle','navigation'=>$nav->items('office.fleet.index')]);
    }
    public function customers(Request $request, DemoWorkflowStore $store, OfficeNavigation $nav)
    {
        $groups=[]; foreach($store->officeRecords() as $r) { $email=$r['client_email']; $groups[$email]??=['id'=>rawurlencode($email),'email'=>$email,'name'=>null,'count'=>0]; $groups[$email]['count']++; }
        if (Schema::connection('demo')->hasTable('demo_client_profiles')) {
            foreach (DB::connection('demo')->table('demo_client_profiles')->get(['email','name']) as $profile) {
                $email=mb_strtolower((string)$profile->email);
                $groups[$email]??=['id'=>rawurlencode($email),'email'=>$email,'name'=>null,'count'=>0];
                $groups[$email]['name']=trim((string)$profile->name) ?: null;
            }
        }
        $rows=array_values($groups); usort($rows,fn($a,$b)=>strcmp($a['name']??$a['email'],$b['name']??$b['email'])); $q=mb_strtolower(trim((string)$request->query('q',''))); $rows=array_values(array_filter($rows,fn($r)=>$q===''||str_contains(mb_strtolower(($r['name']??'').' '.$r['email']),$q)));
        $display = $request->query('view') === 'cards' ? 'cards' : 'table';
        $page = min(max(1, (int)$request->query('page',1)), max(1,(int)ceil(count($rows)/10)));
        $rows = new LengthAwarePaginator(array_slice($rows,($page-1)*10,10),count($rows),10,$page,['path'=>$request->url(),'query'=>['q'=>$q,'view'=>$display]]);
        return view('office.read.customers',['title'=>'Customers','rows'=>$rows,'query'=>$q,'display'=>$display,'accountCount'=>count($groups),'recordCount'=>array_sum(array_column($groups,'count')),'navigation'=>$nav->items('office.customers.index')]);
    }
    public function customer(string $email, DemoWorkflowStore $store, OfficeNavigation $nav)
    {
        $email=mb_strtolower(urldecode($email)); $rows=array_values(array_filter($store->officeRecords(),fn($r)=>mb_strtolower($r['client_email'])===$email));
        $profile=Schema::connection('demo')->hasTable('demo_client_profiles') ? DB::connection('demo')->table('demo_client_profiles')->where('email',$email)->first(['email','name']) : null;
        abort_unless($rows||$profile,404);
        return view('office.read.detail',['title'=>'Customer details','heading'=>$profile?->name ?: $email,'description'=>$rows?'Shared demo reservations and returns.':'No rental records are associated with this demo profile yet.','record'=>['name'=>$profile?->name ?: $email,'email'=>$email],'rows'=>$rows,'kind'=>'customer','navigation'=>$nav->items('office.customers.index')]);
    }
    public function history(Request $request, DemoWorkflowStore $store, OfficeNavigation $nav)
    {
        $rows=array_values(array_filter($store->officeRecords(),fn($r)=>$r['record_type']==='return'&&in_array($r['workflow_state'],['completed','sent_to_office','reinspection_completed'],true)));
        $total = count($rows);
        $amounts = array_filter(array_column($rows, 'estimate'), fn($v) => $v !== null && is_numeric($v));
        $categories = array_values(array_unique(array_filter(array_column($rows, 'category'))));
        sort($categories);
        $q = $request->query('q', ''); $q = is_string($q) ? trim($q) : '';
        $category = $request->query('category', '');
        if (!in_array($category, $categories, true)) $category = '';
        $date = $request->query('date', '');
        if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) $date = '';
        $display = $request->query('view') === 'cards' ? 'cards' : 'table';
        $rows = array_values(array_filter($rows, fn($r) => ($category === '' || $r['category'] === $category) && ($date === '' || ($r['return_date'] ?? '') === $date) && ($q === '' || str_contains(mb_strtolower($r['reference'].' '.$r['vehicle'].' '.$r['category']), mb_strtolower($q)))));
        usort($rows, fn($a,$b) => strcmp((string)$b['return_date'], (string)$a['return_date']));
        $page = min(max(1,(int)$request->query('page',1)),max(1,(int)ceil(count($rows)/10)));
        $rows = new LengthAwarePaginator(array_slice($rows,($page-1)*10,10),count($rows),10,$page,['path'=>$request->url(),'query'=>['q'=>$q,'category'=>$category,'date'=>$date,'view'=>$display]]);
        return view('office.read.history',['title'=>'Rental history','rows'=>$rows,'query'=>$q,'category'=>$category,'categories'=>$categories,'date'=>$date,'display'=>$display,'total'=>$total,'amountCount'=>count($amounts),'amountTotal'=>array_sum($amounts),'navigation'=>$nav->items('office.history')]);
    }
    public function rental(string $reference, DemoWorkflowStore $store, OfficeNavigation $nav)
    {
        $record = $store->find($reference);
        abort_unless($record && $record['record_type'] === 'return' && in_array($record['workflow_state'], ['completed','sent_to_office','reinspection_completed'], true), 404);
        $profile = Schema::connection('demo')->hasTable('demo_client_profiles')
            ? DB::connection('demo')->table('demo_client_profiles')->where('email', $record['client_email'])->first(['name']) : null;
        return view('office.read.rental-detail', ['title'=>'Rental details','record'=>$record,'customerName'=>$profile?->name,'navigation'=>$nav->items('office.history')]);
    }
    public function billing(Request $request, DemoWorkflowStore $store, OfficeNavigation $nav)
    {
        $all = array_values(array_filter($store->officeRecords(), fn($r) => is_numeric($r['estimate'])));
        $total = count($all);
        $amountTotal = array_sum(array_column($all, 'estimate'));
        $query = $request->query('q', '');
        $query = is_string($query) ? trim($query) : '';
        $date = $request->query('date', '');
        $date = is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) ? $date : '';
        $matches = array_values(array_filter($all, fn($r) => ($date === '' || $r['return_date'] === $date) && ($query === '' || str_contains(mb_strtolower(implode(' ', [$r['reference'], $r['vehicle'], $r['category'], $r['client_email']])), mb_strtolower($query)))));
        $page = min(max(1, (int)$request->query('page', 1)), max(1, (int)ceil(count($matches)/10)));
        $rows = new LengthAwarePaginator(array_slice($matches, ($page-1)*10, 10), count($matches), 10, $page, ['path'=>$request->url(), 'query'=>['q'=>$query,'date'=>$date]]);
        return view('office.read.billing', ['title'=>'Billing','rows'=>$rows,'total'=>$total,'amountTotal'=>$amountTotal,'query'=>$query,'date'=>$date,'navigation'=>$nav->items('office.billing.index')]);
    }

    public function invoice(string $reference, DemoWorkflowStore $store, OfficeNavigation $nav)
    {
        $record = $store->find($reference);
        abort_unless($record && is_numeric($record['estimate']), 404);
        return view('office.read.billing-detail', ['title'=>'Rental estimate','record'=>$record,'navigation'=>$nav->items('office.billing.index')]);
    }

    public function billingPdf(string $reference, Request $request, DemoWorkflowStore $store)
    {
        $record = $store->find($reference);
        abort_unless($record && is_numeric($record['estimate']), 404);
        abort_unless(class_exists(\Dompdf\Dompdf::class), 503, 'PDF service unavailable.');
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $pdf = new \Dompdf\Dompdf($options);
        $pdf->loadHtml(view('office.read.billing-document', compact('record'))->render());
        $pdf->setPaper('letter');
        $pdf->render();
        $filename = 'estimate-'.preg_replace('/[^A-Za-z0-9_-]/', '-', $reference).'.pdf';
        $disposition = $request->query('inline') === '1' ? 'inline' : 'attachment';
        return response($pdf->output(), 200, ['Content-Type'=>'application/pdf','Content-Disposition'=>$disposition.'; filename="'.$filename.'"','Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff']);
    }
    public function activity(Request $request, DemoWorkflowStore $store, OfficeNavigation $nav, FleetCatalog $catalog)
    {
        $events = [];
        $vehicles = collect($catalog->vehicles())->keyBy('id');
        $records = $store->officeRecords();
        $shortReferences = [];
        foreach ($records as $record) {
            $ref = (string) $record['reference'];
            $prefix = ($record['record_type'] ?? null) === 'return' ? 'INS' : 'RES';
            $short = preg_match('/^PR-.*-(\d{1,6})$/D', $ref, $m) ? $prefix.'-'.str_pad($m[1], 6, '0', STR_PAD_LEFT) : $ref;
            $shortReferences[$short][] = $ref;
        }
        foreach ($records as $record) {
            $ref = (string) $record['reference'];
            $prefix = ($record['record_type'] ?? null) === 'return' ? 'INS' : 'RES';
            $short = preg_match('/^PR-.*-(\d{1,6})$/D', $ref, $m) ? $prefix.'-'.str_pad($m[1], 6, '0', STR_PAD_LEFT) : $ref;
            if (count(array_unique($shortReferences[$short])) !== 1) $short = $ref;
            foreach (($record['workflow_data']['events'] ?? []) as $event) {
                if (!is_array($event)) continue;
                $actor = (string) ($event['by'] ?? 'Unknown');
                $source = in_array($actor, ['demo', 'system'], true) ? 'system' : 'other';
                if (str_starts_with(strtolower($actor), 'yard@')) $source = 'yard';
                $vehicle = $vehicles->get($record['vehicle_id'] ?? '');
                 $events[] = ['display_reference'=>$short, 'record'=>$record, 'category'=>$vehicle['category'] ?? $record['category'] ?? 'Not recorded', 'branch'=>$vehicle['location_name'] ?? 'Not recorded', 'reference'=>$record['reference'], 'vehicle'=>$record['vehicle'], 'vehicle_id'=>$vehicle ? $vehicle['id'] : null, 'label'=>$event['label']??'Workflow event', 'at'=>$event['at']??null, 'by'=>$actor, 'source'=>$source, 'type'=>$record['record_type']??null];
            }
        }
        usort($events, fn($a,$b) => (strtotime((string)$b['at']) ?: 0) <=> (strtotime((string)$a['at']) ?: 0));
        $counts = ['all'=>count($events), 'system'=>0, 'yard'=>0, 'other'=>0];
        foreach ($events as $event) $counts[$event['source']]++;
        $filter = $request->query('filter', 'all');
        if (!is_string($filter) || !array_key_exists($filter,$counts)) $filter = 'all';
        $q = $request->query('q', '');
        $q = is_string($q) ? trim($q) : '';
        $matches = array_values(array_filter($events, fn($e) => ($filter === 'all' || $e['source'] === $filter) && ($q === '' || str_contains(mb_strtolower(implode(' ', [$e['reference'],$e['display_reference'],$e['vehicle'],$e['label'],$e['by']])),mb_strtolower($q)))));
        $page = min(max(1,(int)$request->query('page',1)),max(1,(int)ceil(count($matches)/10)));
        $rows = new LengthAwarePaginator(array_slice($matches,($page-1)*10,10),count($matches),10,$page,['path'=>$request->url(),'query'=>['filter'=>$filter,'q'=>$q]]);
        return view('office.read.activity',['title'=>'Activity history','rows'=>$rows,'counts'=>$counts,'filter'=>$filter,'query'=>$q,'navigation'=>$nav->items('office.activity')]);
    }
    private function fleetRows(DemoWorkflowStore $store, FleetCatalog $catalog): array
    {
        $records=$store->officeRecords(); $dash=app(\App\Services\OfficeOperationsDashboard::class)->build($store,$catalog,app(\App\Services\VehicleImageCatalog::class));
        return array_map(function($v) use($records,$dash){$related=array_values(array_filter($records,fn($r)=>(string)$r['vehicle_id']===(string)$v['id']));$prep=[];foreach($related as $r){$d=$r['workflow_data']['detailing']??null;if(is_array($d))$prep[]=['reference'=>$r['reference'],...$d];}return [...$v,'fleet_state'=>collect($dash['fleet']['rows'])->firstWhere('id',$v['id'])['fleet_state']??'unverified','preparation'=>$prep];},$catalog->vehicles());
    }

    private function paginate(array $items, Request $request): LengthAwarePaginator
    {
        $perPage=12; $page=max(1,(int)$request->query('page',1));
        return new LengthAwarePaginator(array_slice($items,($page-1)*$perPage,$perPage),count($items),$perPage,$page,['path'=>$request->url(),'query'=>$request->query()]);
    }
}
