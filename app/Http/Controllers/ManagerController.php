<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use App\Models\Discrepancy;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function dashboard(Request $request)
    {
        // Order statistics
        $totalOrders = Order::count();

        $activeOrders = Order::query()
            ->where('status', 'active')
            ->count();

        // Shipment statistics
        $awaitingCameroonCount = Shipment::query()
            ->whereIn('status', [
                'received_in_france',
                'awaiting_cameroon_reception',
            ])
            ->whereDoesntHave('receipts', function ($query) {
                $query->where('stage', 'cameroon')
                    ->where('result', 'received');
            })
            ->count();

        $receivedInCameroonCount = Shipment::query()
            ->where('status', 'received_in_cameroon')
            ->count();

        // Discrepancy statistics
        $openDiscrepancyCount = Discrepancy::query()
            ->whereIn('status', ['open', 'investigating'])
            ->count();

        $resolvedDiscrepancyCount = Discrepancy::query()
            ->where('status', 'resolved')
            ->count();

        $closedDiscrepancyCount = Discrepancy::query()
            ->where('status', 'closed')
            ->count();

        // Shipments that need the manager's attention
        $awaitingCameroonShipments = Shipment::query()
            ->whereIn('status', [
                'received_in_france',
                'awaiting_cameroon_reception',
            ])
            ->whereDoesntHave('receipts', function ($query) {
                $query->where('stage', 'cameroon')
                    ->where('result', 'received');
            })
            ->with([
                'order.agent',
                'shipmentItems.orderItem',
            ])
            ->withCount([
                'discrepancies as open_discrepancies_count' => function ($query) {
                    $query->whereIn('status', ['open', 'investigating']);
                },
            ])
            ->latest('updated_at')
            ->take(8)
            ->get();

        // Latest discrepancies requiring attention or monitoring
        $recentDiscrepancies = Discrepancy::query()
            ->with([
                'shipment.order',
                'assignee',
                'reporter',
            ])
            ->latest()
            ->take(8)
            ->get();

        return view('manager.dashboard', compact(
            'totalOrders',
            'activeOrders',
            'awaitingCameroonCount',
            'receivedInCameroonCount',
            'openDiscrepancyCount',
            'resolvedDiscrepancyCount',
            'closedDiscrepancyCount',
            'awaitingCameroonShipments',
            'recentDiscrepancies'
        ));
    }
}