<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    /**
     * Display shipments belonging to the authenticated agent.
     */
    public function index(Request $request)
    {
        $agent = $request->user();

        $shipments = Shipment::query()
            ->whereHas('order', function ($query) use ($agent) {
                $query->where('agent_id', $agent->user_id);
            })
            ->with([
                'order',
                'shipmentItems.orderItem',
            ])
            ->latest()
            ->paginate(15);

        // Active orders available for shipment registration.
        $orders = Order::query()
                ->where('agent_id', $agent->user_id)
                ->where('status', 'active')
                ->with([
                    'orderItems',
                    'shipments.shipmentItems',
                ])
                ->latest()
                ->get();

        return view('agent.shipments.index', compact(
            'shipments',
            'orders'
        ));
    }

    /**
     * Register a shipment for one of the agent's orders.
     */
    public function store(StoreShipmentRequest $request)
    {
        $shipment = $this->shipmentService->createShipment(
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('agent.shipments.show', $shipment)
            ->with('success', 'Shipment registered successfully.');
    }

    /**
     * Display shipment details.
     */
    public function show(Request $request, Shipment $shipment)
    {
        abort_unless(
            $shipment->order()
                ->where('agent_id', $request->user()->user_id)
                ->exists(),
            403
        );

        $shipment->load([
            'order',
            'shipmentItems.orderItem',
            'attachments',
        ]);

        $activityLogs = \App\Models\Activity_log::query()
            ->where('subject_type', Shipment::class)
            ->where('subject_id', (string) $shipment->getKey())
            ->with('user')
            ->latest('created_at')
            ->get();

        $shipment->setRelation('activityLogs', $activityLogs);

        return view('agent.shipments.show', compact('shipment'));
    }

    /**
     * Display shipments for the manager.
     *
     * Retained because the existing manager route uses this method.
     */
    
    public function managerIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $allowedStatuses = [
            'awaiting_shipment_info',
            'in_transit',
            'awaiting_france_confirmation',
            'received_in_france',
            'awaiting_cameroon_reception',
            'received_in_cameroon',
        ];

        // Company-wide shipment query.
        $shipmentQuery = Shipment::query()
            ->with([
                'order.agent',
                'shipmentItems.orderItem',
            ])
            ->withCount([
                'discrepancies as open_discrepancies_count' => function ($query) {
                    $query->whereIn('status', ['open', 'investigating']);
                },
                'receipts as france_confirmations_count' => function ($query) {
                    $query->where('stage', 'france');
                },
                'receipts as cameroon_confirmations_count' => function ($query) {
                    $query->where('stage', 'cameroon');
                },
            ]);

        // Search tracking number, order number, vendor or agent.
        if ($search !== '') {
            $shipmentQuery->where(function ($query) use ($search) {
                $term = '%' . $search . '%';

                $query->where('tracking_number', 'ilike', $term)
                    ->orWhereHas('order', function ($orderQuery) use ($term) {
                        $orderQuery->where('order_number', 'ilike', $term)
                            ->orWhere('vendor_name', 'ilike', $term)
                            ->orWhereHas('agent', function ($agentQuery) use ($term) {
                                $agentQuery->where('name', 'ilike', $term)
                                    ->orWhere('email', 'ilike', $term);
                            });
                    });
            });
        }

        // Apply status filter only when it is a valid shipment status.
        if (in_array($status, $allowedStatuses, true)) {
            $shipmentQuery->where('status', $status);
        } else {
            $status = '';
        }

        $shipments = $shipmentQuery
            ->latest('shipment_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Dashboard-style summary counts.
        $totalShipments = Shipment::count();

        $inTransitCount = Shipment::query()
            ->whereIn('status', [
                'in_transit',
                'awaiting_france_confirmation',
            ])
            ->count();

        $awaitingCameroonCount = Shipment::query()
            ->whereIn('status', [
                'received_in_france',
                'awaiting_cameroon_reception',
            ])
            ->count();

        $receivedInCameroonCount = Shipment::query()
            ->where('status', 'received_in_cameroon')
            ->count();

        return view('manager.shipments.index', compact(
            'shipments',
            'search',
            'status',
            'totalShipments',
            'inTransitCount',
            'awaitingCameroonCount',
            'receivedInCameroonCount',
            'allowedStatuses'
        ));
    }
}