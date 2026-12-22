<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\Discrepancy;

class AgentController extends Controller
{
    
    public function dashboard()
    {
        $agentId = auth()->user()->user_id;

        // Order statistics
        $totalOrders = Order::where('agent_id', $agentId)
            ->count();

        $activeOrders = Order::where('agent_id', $agentId)
            ->where('status', 'active')
            ->count();

        $cancelledOrders = Order::where('agent_id', $agentId)
            ->where('status', 'cancelled')
            ->count();

        // Shipments still awaiting shipment information
        $awaitingShipmentInfo = Shipment::where(
            'status',
            'awaiting_shipment_info'
        )
            ->whereHas('order', function ($query) use ($agentId) {
                $query->where('agent_id', $agentId);
            })
            ->count();

        // Open discrepancies related to this agent's orders
        $openDiscrepancies = Discrepancy::whereHas(
            'shipment.order',
            function ($query) use ($agentId) {
                $query->where('agent_id', $agentId);
            }
        )
            ->whereIn('status', ['open', 'investigating'])
            ->count();

        // Most recently registered orders
        $recentOrders = Order::where('agent_id', $agentId)
            ->withCount('orderItems')
            ->latest()
            ->take(5)
            ->get();

        // Recent notifications
        $recentNotifications = auth()->user()
            ->notifications()
            ->latest()
            ->take(5)
            ->get();

        $unreadNotifications = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('agent.dashboard', compact(
            'totalOrders',
            'activeOrders',
            'cancelledOrders',
            'awaitingShipmentInfo',
            'openDiscrepancies',
            'recentOrders',
            'recentNotifications',
            'unreadNotifications'
        ));
    }

}
