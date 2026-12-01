<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\DemoWorkflowStore;

final class ClientPortalController extends Controller
{
    public function dashboard(DemoWorkflowStore $workflows)
    {
        $today = now()->toDateString();
        $groups = ['reservations'=>[], 'active'=>[], 'returns'=>[], 'history'=>[]];
        $reservations = $this->getReservations($workflows);
        foreach ($reservations as $item) {
            [$section, $group, $label, $tone] = \App\Services\ClientRentalLifecycle::classify($item, $today);
            $groups[$section][] = [...$item, 'client_group'=>$group, 'client_label'=>$label, 'client_tone'=>$tone];
        }
        $rank = ['overdue'=>0, 'due'=>1, 'active'=>2];
        usort($groups['active'], fn ($a,$b) => (($rank[$a['client_group']] ?? 3) <=> ($rank[$b['client_group']] ?? 3)) ?: strcmp($a['return_date'] ?? '', $b['return_date'] ?? ''));
        usort($groups['reservations'], fn ($a,$b) => strcmp($a['pickup_date'] ?? '', $b['pickup_date'] ?? ''));
        $activity = collect($reservations)->flatMap(fn ($item) => array_map(fn ($event) => [...$event, 'reference'=>$item['reference']], $item['workflow_data']['events'] ?? []))->sortByDesc('at')->take(3)->values()->all();
        return view('client.dashboard', ['groups'=>$groups, 'activity'=>$activity]);
    }

    public function reservations(DemoWorkflowStore $workflows) { return $this->rentalPage($workflows, 'reservations'); }
    public function active(DemoWorkflowStore $workflows) { return $this->rentalPage($workflows, 'active'); }
    public function history(DemoWorkflowStore $workflows) { return $this->rentalPage($workflows, 'history'); }
    public function returns(DemoWorkflowStore $workflows) { return $this->rentalPage($workflows, 'returns'); }

    private function rentalPage(DemoWorkflowStore $workflows, string $page)
    {
        $items = [];
        foreach ($this->getReservations($workflows) as $item) {
            [$section, $group, $label, $tone] = \App\Services\ClientRentalLifecycle::classify($item, now()->toDateString());
            if ($section === $page) $items[] = [...$item, 'client_group' => $group, 'client_label' => $label, 'client_tone' => $tone];
        }
        return view('client.reservations', ['reservations' => $items, 'page' => $page]);
    }

    public function payments(DemoWorkflowStore $workflows)
    {
        return view('client.payments', ['records' => $this->billingRecords($workflows), 'demo' => config('app.data_mode') === 'demo']);
    }

    private function billingRecords(DemoWorkflowStore $workflows): array
    {
        return array_map(function (array $item): array {
            $subtotal = $item['estimate'] ?? null;
            $pricing = is_numeric($subtotal) ? \App\Services\RentalPricing::estimate(1, $subtotal) : null;
            $completed = in_array($item['workflow_state'] ?? '', ['completed', 'reinspection_completed'], true);

            return [...$item, 'pricing' => $pricing, 'document_type' => $completed && $pricing && config('app.data_mode') === 'demo' ? 'Demo invoice' : ($pricing ? 'Rental estimate' : 'Amount unavailable')];
        }, $this->getReservations($workflows));


    }

    public function downloadBilling(DemoWorkflowStore $workflows, string $reference)
    {
        $record = collect($this->billingRecords($workflows))->firstWhere('reference', $reference);
        abort_unless($record && $record['pricing'], 404);
        $invoice = $record['document_type'] === 'Demo invoice';
        $filename = ($invoice ? 'invoice-' : 'estimate-').preg_replace('/[^A-Za-z0-9_-]/', '-', $reference).'.pdf';
        abort_unless(class_exists(\Dompdf\Dompdf::class), 503, 'PDF service unavailable. Please try again later.');
        $customer = $this->billingCustomer();
        $pdf = new \Dompdf\Dompdf();
        $pdf->loadHtml(view('client.billing-document', compact('record', 'invoice', 'customer'))->render());
        $pdf->setPaper('letter');
        $pdf->render();
        return response($pdf->output(), 200, ['Content-Type'=>'application/pdf', 'Content-Disposition'=>'attachment; filename="'.$filename.'"', 'Cache-Control'=>'private, no-store']);
    }

    private function billingCustomer(): array
    {
        return app(\App\Services\ClientProfileStore::class)->current();
    }

    public function profile(\App\Services\ClientProfileStore $profiles)
    {
        return view('client.profile', ['profile' => $profiles->current()]);
    }

    public function updateProfile(\Illuminate\Http\Request $request, \App\Services\ClientProfileStore $profiles)
    {
        abort_unless($profiles->demo(), 403);
        $section = $request->validate(['section'=>'required|in:personal,address,payment'])['section'];
        $rules = match ($section) {
            'personal' => ['name'=>'required|string|max:120', 'phone'=>'nullable|string|max:40|regex:/^[0-9+(). xX-]+$/'],
            'address' => ['address'=>'nullable|string|max:250'],
            'payment' => ['payment_preference'=>'nullable|in:credit_card,debit_card,cash'],
        };
        $profiles->update($request->validate($rules));
        return redirect()->route('account.profile')->with('profile_saved', 'Your changes have been saved.');
    }

    /** @return array<int, array<string, mixed>> */
    private function getReservations(DemoWorkflowStore $workflows): array
    {
        if (config('app.data_mode') === 'demo') {
            return $workflows->clientReservations((string) session('demo_client.email'));
        }

        $customerId = Auth::user()->customer_id;

        return DB::connection('pgsql')->table('reservation as r')
            ->leftJoin('vehicle as v', 'v.vehicleid', '=', 'r.vehicleid')
            ->leftJoin('vehicle_type as vt', 'vt.vehicletypeid', '=', 'r.vehicletypeid')
            ->leftJoin('pickup_location as pl', 'pl.locationpickupid', '=', 'r.locationpickupid')
            ->leftJoin('location as l', 'l.locationid', '=', 'pl.locationid')
            ->where('r.customerid', $customerId)
            ->select([
                'r.reservationid', 'r.pickupdate', 'r.returndate', 'r.status',
                'v.manufacturer', 'v.model', 'vt.classification', 'l.city as pickup_city',
            ])
            ->orderByDesc('r.pickupdate')->limit(100)->get()
            ->map(fn ($row) => [
                'reference' => 'R-'.$row->reservationid,
                'vehicle' => trim(($row->manufacturer ?? '').' '.($row->model ?? '')) ?: ($row->classification ?: 'Vehicle assignment pending'),
                'category' => $row->classification ?: null,
                'pickup_date' => substr((string) $row->pickupdate, 0, 10),
                'return_date' => substr((string) $row->returndate, 0, 10),
                'pickup_location' => $row->pickup_city ?: 'Location details unavailable',
                'return_location' => null,
                'status' => $row->status,
                'estimate' => null,
            ])->all();
    }
}
