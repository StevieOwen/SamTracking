<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\CancelOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    /**
     * Display the authenticated agent's orders.
     */
    public function index()
    {
        $orders = Order::query()
            ->where('agent_id', auth()->user()->user_id)
            ->withCount('orderItems')
            ->with('shipments:id,order_id')
            ->latest()
            ->paginate(15);

        return view('agent.orders.index', compact('orders'));
    }

    /**
     * Redirect to the orders page.
     * Order creation is handled through a modal.
     */
    public function create()
    {
        return redirect()->route('agent.orders.index');
    }

    /**
     * Register a purchased order.
     */
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        unset($data['attachments']);

        $order = $this->orderService->createOrder(
            $request->user(),
            $data,
            $request->file('attachments', [])
        );

        return redirect()
            ->route('agent.orders.index')
            ->with(
                'success',
                "Order {$order->order_number} registered successfully."
            );
    }

    /**
     * Display an order.
     */
    public function show(Request $request, Order $order)
    {
        abort_unless(
            $order->agent_id === $request->user()->user_id,
            403
        );

        $order->load([
            'orderItems',
            'attachments',
            'shipments',
            'activityLogs.user',
        ]);

        return view('agent.orders.show', compact('order'));
    }

    /**
     * Update order information.
     */
    public function update(
        UpdateOrderRequest $request,
        Order $order
    ) {
        $this->orderService->updateOrder(
            $order,
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('agent.orders.index')
            ->with(
                'success',
                "Order {$order->order_number} updated successfully."
            );
    }

    /**
     * Cancel an agent's own order.
     */
    public function cancel(
        CancelOrderRequest $request,
        Order $order
    ) {
        $this->orderService->cancelOrder(
            $order,
            $request->user(),
            $request->validated('cancellation_reason')
        );

        return redirect()
            ->route('agent.orders.index')
            ->with(
                'success',
                "Order {$order->order_number} cancelled successfully."
            );
    }
}
