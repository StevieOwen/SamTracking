<?php

namespace App\Http\Controllers;
use App\Models\Shipment;
use App\Models\Receipt_confirmation;
use App\Models\Discrepancy;
use App\Http\Requests\StoreFranceReceiptRequest;
use App\Services\ReceiptConfirmationService;


use Illuminate\Http\Request;

class ReceiptConfirmationController extends Controller
{
    public function __construct(
    protected ReceiptConfirmationService $receiptConfirmationService
    ) {}
   
    public function franceIndex(Request $request)
    {
        $pendingQuery = Shipment::query()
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

        $pendingCount = (clone $pendingQuery)->count();

        $openDiscrepancyCount = Discrepancy::query()
            ->where('stage', 'france')
            ->whereIn('status', ['open', 'investigating'])
            ->count();

        $receivedCount = Receipt_confirmation::query()
            ->where('stage', 'france')
            ->whereIn('result', ['received', 'received_with_exception'])
            ->count();

        $shipments = $pendingQuery
            ->with([
                'order.agent',
                'shipmentItems.orderItem',
                'discrepancies',
            ])
            ->withCount([
                'discrepancies as open_discrepancies_count' => function ($query) {
                    $query->whereIn('status', ['open', 'investigating']);
                },
            ])
            ->latest('shipment_date')
            ->paginate(15);

        $recentConfirmations = Receipt_confirmation::query()
            ->where('stage', 'france')
            ->with(['shipment.order'])
            ->latest('confirmed_at')
            ->paginate(8, ['*'], 'confirmations_page');

        return view('receiver.receptions.index', compact(
            'shipments',
            'pendingCount',
            'openDiscrepancyCount',
            'receivedCount',
            'recentConfirmations'
        ));
    }


    public function confirmFrance(
        StoreFranceReceiptRequest $request,
        Shipment $shipment
    ) {
        $this->receiptConfirmationService->confirmFrance(
            $shipment,
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('receiver.receptions.index')
            ->with('success', 'France reception inspection recorded successfully.');
    }

    
    
}
