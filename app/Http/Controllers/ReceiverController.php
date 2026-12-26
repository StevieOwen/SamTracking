<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use App\Models\Discrepancy;
use App\Models\Receipt_confirmation;

class ReceiverController extends Controller
{
    
    
    public function dashboard(Request $request)
    {
        // Search input
        $trackingNumber = trim((string) $request->query('tracking_number', ''));

        // Shipments awaiting France inspection
        $pendingShipments = Shipment::query()
            ->whereIn('status', [
                'in_transit',
                'awaiting_france_confirmation',
            ])
            ->whereDoesntHave('receipts', function ($query) {
                $query->where('stage', 'france')
                    ->whereIn('result', [
                        'received',
                        'received_with_exception',
                    ]);
            });

        $pendingCount = (clone $pendingShipments)->count();

        // Successfully received in France
        $receivedCount = Receipt_confirmation::query()
            ->where('stage', 'france')
            ->whereIn('result', [
                'received',
                'received_with_exception',
            ])
            ->count();

        // Open France discrepancies
        $exceptionCount = Discrepancy::query()
            ->where('stage', 'france')
            ->whereIn('status', [
                'open',
                'investigating',
            ])
            ->count();

        // Unsuccessful reception attempts
        $notReceivedCount = Receipt_confirmation::query()
            ->where('stage', 'france')
            ->where('result', 'not_received')
            ->count();

        // Recent incoming shipments
        $recentShipments = (clone $pendingShipments)
            ->with([
                'order.agent',
                'shipmentItems.orderItem',
            ])
            ->withCount([
                'discrepancies as open_discrepancies_count' => function ($query) {
                    $query->whereIn('status', ['open', 'investigating']);
                },
            ])
            ->latest('shipment_date')
            ->take(5)
            ->get();

        // Search shipments by full or partial tracking number
        $searchResults = null;

        if ($trackingNumber !== '') {
            $searchResults = Shipment::query()
                ->whereNotNull('tracking_number')
                ->where('tracking_number', 'ilike', '%' . $trackingNumber . '%')
                ->with([
                    'order.agent',
                    'shipmentItems.orderItem',
                ])
                ->withCount([
                    'discrepancies as open_discrepancies_count' => function ($query) {
                        $query->whereIn('status', ['open', 'investigating']);
                    },
                ])
                ->latest('shipment_date')
                ->paginate(10)
                ->withQueryString();
        }

        // Recent France confirmations
        $recentConfirmations = Receipt_confirmation::query()
            ->where('stage', 'france')
            ->with([
                'shipment.order',
                'confirmer',
            ])
            ->latest('confirmed_at')
            ->take(5)
            ->get();

        return view('receiver.dashboard', compact(
            'pendingCount',
            'receivedCount',
            'exceptionCount',
            'notReceivedCount',
            'recentShipments',
            'recentConfirmations',
            'trackingNumber',
            'searchResults'
        ));
    }


}
