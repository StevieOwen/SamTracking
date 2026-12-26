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
    public function managerIndex()
    {
        $shipments = Shipment::query()
            ->with([
                'order.agent',
                'shipmentItems.orderItem',
            ])
            ->latest()
            ->paginate(15);

        return view('manager.shipments.index', compact('shipments'));
    }
}