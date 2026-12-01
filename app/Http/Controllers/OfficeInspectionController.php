<?php

namespace App\Http\Controllers;

use App\Services\DemoEvidenceStorage;
use App\Services\DemoWorkflowStore;
use App\Services\OfficeNavigation;
use Illuminate\Http\Request;
use Throwable;

final class OfficeInspectionController extends Controller
{
    public function index(DemoWorkflowStore $store, OfficeNavigation $navigation, \App\Services\FleetCatalog $catalog, \App\Services\OfficeOperationsDashboard $dashboard, \App\Services\VehicleImageCatalog $images)
    {
        $rows = array_values(array_filter($store->officeRecords(), fn (array $r) => $r['record_type'] === 'return' && in_array($r['workflow_state'], ['sent_to_office','reinspection_completed','reinspection_required','reinspection_in_progress'], true)));
        $states = collect($dashboard->build($store, $catalog, $images)['fleet']['rows'])->keyBy('id');
        $vehicles = collect($catalog->vehicles())->map(fn ($v) => [...$v, 'fleet_state' => $states->get($v['id'])['fleet_state'] ?? 'unverified'])->keyBy('id');
        return view('office.inspections.index', ['title'=>'Inspection reviews','rows'=>$rows,'vehicles'=>$vehicles,'navigation'=>$navigation->items('office.inspections.index')]);
    }

    public function show(string $reference, DemoWorkflowStore $store, OfficeNavigation $navigation)
    {
        $record = $store->find($reference);
        abort_unless($record && $record['record_type'] === 'return', 404);
        return view('office.inspections.show', ['title'=>'Inspection review','record'=>$record,'navigation'=>$navigation->items('office.inspections.index')]);
    }

    public function evidence(string $reference, string $photo, DemoWorkflowStore $store, DemoEvidenceStorage $evidence)
    {
        $record = $store->find($reference);
        abort_unless($record && $record['record_type'] === 'return', 404);
        return $evidence->responseFor(is_array($record['workflow_data']['photos'] ?? null) ? $record['workflow_data']['photos'] : [], $photo);
    }

    public function action(Request $request, string $reference, DemoWorkflowStore $store)
    {
        $data = $request->validate(['action'=>['required','in:reinspection,complete'],'reason'=>['required','string','min:8','max:500']]);
        try {
            $updated = $store->officeReviewAction($reference, $data['action'], $data['reason'], (string) $request->session()->get('demo_staff.email'));
            return redirect()->route('office.inspections.show',$reference)->with('office_success', $data['action'] === 'complete' ? 'Review completed. No customer charge or liability decision was recorded.' : 'Reinspection request sent to Yard Staff.');
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('office.inspections.show',$reference)->withInput()->with('office_error', 'The review was not changed. Refresh the record and try again if its current state still supports this action.');
        }
    }
}
