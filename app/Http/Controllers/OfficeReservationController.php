<?php

namespace App\Http\Controllers;

use App\Services\DemoWorkflowStore;
use App\Services\FleetCatalog;
use App\Services\OfficeNavigation;
use App\Services\OfficeOperationsDashboard;
use App\Services\OfficeReservationReassignment;
use App\Services\VehicleImageCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Throwable;

final class OfficeReservationController extends Controller
{
    public function index(Request $request, OfficeOperationsDashboard $dashboard, DemoWorkflowStore $store, FleetCatalog $catalog, VehicleImageCatalog $images, OfficeNavigation $navigation)
    {
        $data = $dashboard->build($store, $catalog, $images);
        $references = collect($data['reservations'])->pluck('reference')->unique();
        $short = $references->mapWithKeys(fn ($ref) => [$ref => preg_match('/-(\d+)$/', $ref, $m) ? 'RES-'.str_pad($m[1], 6, '0', STR_PAD_LEFT) : $ref]);
        $duplicates = $short->countBy();
        $short = $short->map(fn ($value, $key) => $duplicates[$value] > 1 ? $key : $value);
        $states = collect($data['fleet']['rows'])->keyBy('id');
        $vehicles = collect($catalog->vehicles())->map(fn ($v) => [...$v, 'fleet_state' => $states->get($v['id'])['fleet_state'] ?? 'unverified'])->keyBy('id');
        $query = mb_strtolower(trim((string) $request->query('q', '')));
        $filter = (string) $request->query('filter', 'all');
        $reservations = array_values(array_filter($data['reservations'], function (array $item) use ($query, $filter, $short): bool {
            $queryMatch = $query === '' || str_contains(mb_strtolower(implode(' ', [$item['reference'], $short[$item['reference']], $item['vehicle'], $item['category'] ?? '', $item['client_email']])), $query);
            $filterMatch = match ($filter) {
                'today' => in_array('today', $item['views'], true),
                'upcoming' => in_array('upcoming', $item['views'], true),
                'active' => in_array('active', $item['views'], true),
                'risk' => $item['risk_reason'] !== null,
                default => true,
            };
            return $queryMatch && $filterMatch;
        }));

        $page = max(1, min((int) $request->query('page', 1), max(1, (int) ceil(count($reservations) / 10))));
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            array_slice($reservations, ($page - 1) * 10, 10), count($reservations), 10, $page,
            ['path' => $request->url(), 'query' => $request->except('page')]
        );

        return view('office.reservations.index', [
            'shortReferences' => $short, 'vehicles' => $vehicles, 'title' => 'Reservations', 'reservations' => $paginated, 'filter' => $filter, 'query' => $request->query('q', ''),
            'counts' => ['all'=>count($data['reservations']), 'today'=>$data['counts']['today'], 'upcoming'=>$data['counts']['upcoming'], 'active'=>$data['counts']['active'], 'risk'=>$data['counts']['at_risk']],
            'navigation' => $navigation->items('office.reservations.index'),
        ]);
    }

    public function show(string $reference, OfficeOperationsDashboard $dashboard, DemoWorkflowStore $store, FleetCatalog $catalog, VehicleImageCatalog $images, OfficeReservationReassignment $reassignment, OfficeNavigation $navigation)
    {
        $record = collect($dashboard->build($store, $catalog, $images)['records'])->firstWhere('reference', $reference);
        abort_unless($record && $record['record_type'] === 'reservation', 404);
        $candidates = $reassignment->candidates($record);
        $image = $images->find($record['vehicle_id'], $record['vehicle'], $record['category']);

        return view('office.reservations.show', [
            'title' => 'Reservation details', 'record' => $record, 'image' => $image, 'candidates' => $candidates,
            'riskReason' => collect($dashboard->build($store, $catalog, $images)['reservations'])->firstWhere('reference', $reference)['risk_reason'] ?? null,
            'operationId' => (string) Str::uuid(), 'undoToken' => $reassignment->undoTokenFor($record),
            'navigation' => $navigation->items('office.reservations.index'),
        ]);
    }

    public function review(Request $request, string $reference, DemoWorkflowStore $store, OfficeReservationReassignment $reassignment)
    {
        $reservation = $store->find($reference);
        abort_unless($reservation && $reservation['record_type'] === 'reservation', 404);
        $data = $request->validate([
            'replacement_vehicle_id' => ['required', 'integer'],
            'expected_vehicle_id' => ['nullable', 'string', 'max:40'],
            'operation_id' => ['required', 'uuid'],
            'reason' => ['required', 'string', 'min:8', 'max:500'],
            'source' => ['required', Rule::in(['manual', 'assistant'])],
        ]);
        $candidate = collect($reassignment->candidates($reservation))->firstWhere('id', (int) $data['replacement_vehicle_id']);
        if (! $candidate || ! $candidate['eligible']) return back()->withInput()->withErrors(['replacement_vehicle_id' => 'This vehicle does not meet all verified replacement checks.']);
        if (($reservation['vehicle_id'] ?? null) !== ($data['expected_vehicle_id'] ?: null)) throw new ConflictHttpException('The reservation assignment changed. Refresh before reviewing a replacement.');

        $request->session()->put('office.reassignment.'.$data['operation_id'], [
            ...$data,
            'reference' => $reference,
            'replacement' => $candidate,
            'current_vehicle' => $reservation['vehicle'],
        ]);

        return redirect()->route('office.reassignments.show', $data['operation_id']);
    }

    public function reviewPage(string $operation, Request $request, OfficeNavigation $navigation)
    {
        $pending = $request->session()->get('office.reassignment.'.$operation);
        abort_unless(is_array($pending) && ($pending['operation_id'] ?? null) === $operation, 404);
        return view('office.reservations.reassignment-review', ['title'=>'Review reassignment','pending'=>$pending,'navigation'=>$navigation->items('office.reservations.index')]);
    }

    public function cancelReview(string $operation, Request $request)
    {
        $key = 'office.reassignment.'.$operation;
        $pending = $request->session()->get($key);
        abort_unless(is_array($pending) && ($pending['operation_id'] ?? null) === $operation, 404);
        $request->session()->forget($key);
        return redirect()->route('office.reservations.show', $pending['reference'])->with('office_notice', 'Reassignment canceled. The reservation was not changed.');
    }

    public function confirm(string $operation, Request $request, DemoWorkflowStore $store, OfficeReservationReassignment $reassignment)
    {
        $key = 'office.reassignment.'.$operation;
        $pending = $request->session()->get($key);
        abort_unless(is_array($pending) && ($pending['operation_id'] ?? null) === $operation, 404);
        try {
            $record = $reassignment->confirm($pending['reference'], $pending['expected_vehicle_id'] ?: null, (string) $pending['replacement_vehicle_id'], $operation, $pending['reason'], $pending['source'], (string) $request->session()->get('demo_staff.email'));
        } catch (ConflictHttpException $error) {
            return redirect()->route('office.reservations.show', $pending['reference'])->with('office_error', 'The reservation or replacement data changed. Review the current eligibility before trying again.');
        } catch (Throwable $error) {
            report($error);
            return redirect()->route('office.reservations.show', $pending['reference'])->with('office_error', 'The reassignment could not be verified. Refresh the reservation before retrying.');
        }

        $request->session()->forget($key);
        return redirect()->route('office.reservations.show', $record['reference'])->with('office_success', 'Reservation updated. The assigned vehicle is '.$record['vehicle'].'. You can undo this change for 30 seconds if the original assignment remains safe.');
    }

    public function undo(string $reference, string $operation, Request $request, DemoWorkflowStore $store, OfficeReservationReassignment $reassignment)
    {
        $record = $store->find($reference);
        abort_unless($record && $record['record_type'] === 'reservation', 404);
        try {
            $updated = $reassignment->undo($reference, $operation, (string) $request->input('undo_token'), (string) $request->session()->get('demo_staff.email'));
        } catch (ConflictHttpException $error) {
            return redirect()->route('office.reservations.show', $reference)->with('office_error', $error->getMessage());
        } catch (Throwable $error) {
            report($error);
            return redirect()->route('office.reservations.show', $reference)->with('office_error', 'Undo could not be verified. Refresh to review the current assignment.');
        }

        return redirect()->route('office.reservations.show', $reference)->with('office_success', 'The previous vehicle assignment was restored.');
    }
}
