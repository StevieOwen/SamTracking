<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignDiscrepancyRequest;
use App\Http\Requests\CloseDiscrepancyRequest;
use App\Http\Requests\RespondDiscrepancyRequest;
use App\Http\Requests\ResolveDiscrepancyRequest;
use App\Http\Requests\StoreDiscrepancyRequest;
use App\Models\Activity_log;
use App\Models\Discrepancy;
use App\Models\Shipment;
use App\Models\User;
use App\Services\DiscrepancyService;
use Illuminate\Http\Request;

class DiscrepancyController extends Controller
{
    public function __construct(
        protected DiscrepancyService $discrepancyService
    ) {}

    /**
     * France receiver reports a discrepancy.
     */
    public function store(
        StoreDiscrepancyRequest $request,
        Shipment $shipment
    ) {
        $discrepancy = $this->discrepancyService->reportDiscrepancy(
            $shipment,
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('receiver.receptions.index')
            ->with(
                'success',
                "Discrepancy #{$discrepancy->id} reported successfully."
            );
    }

    /**
     * Agent views discrepancies assigned to them.
     */
    public function agentIndex(Request $request)
    {
        $discrepancies = Discrepancy::query()
            ->where('assigned_to', $request->user()->user_id)
            ->with([
                'shipment.order',
                'reporter',
                'assignee',
                'resolver',
                'closer',
            ])
            ->latest()
            ->paginate(15);

        return view(
            'agent.discrepancies.index',
            compact('discrepancies')
        );
    }

    /**
     * Agent views one assigned discrepancy.
     */
    public function show(
        Request $request,
        Discrepancy $discrepancy
    ) {
        abort_unless(
            $discrepancy->assigned_to === $request->user()->user_id,
            403
        );

        $discrepancy->load([
            'shipment.order',
            'reporter',
            'assignee',
            'assignments.assignee',
            'assignments.assigner',
            'resolver',
            'closer',
        ]);

        $activityLogs = $this->getActivityLogs($discrepancy);

        return view(
            'agent.discrepancies.show',
            compact('discrepancy', 'activityLogs')
        );
    }

    /**
     * Agent submits a response.
     */
    public function respond(
        RespondDiscrepancyRequest $request,
        Discrepancy $discrepancy
    ) {
        $this->discrepancyService->respondToDiscrepancy(
            $discrepancy,
            $request->user(),
            $request->validated()['response']
        );

        return redirect()
            ->route('agent.discrepancies.show', $discrepancy)
            ->with('success', 'Your response has been submitted.');
    }

    /**
     * Manager views all discrepancies.
     */
    
    public function managerIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');
        $stage = $request->query('stage', '');

        $allowedStatuses = [
            'open',
            'investigating',
            'resolved',
            'closed',
        ];

        $allowedStages = [
            'france',
            'cameroon',
        ];

        $query = Discrepancy::query()
            ->with([
                'shipment.order.agent',
                'reporter',
                'assignee',
                'resolver',
                'closer',
                'assignments.assignee',
                'assignments.assigner',
            ]);

        // Search by discrepancy description/type, order, tracking number or agent.
        if ($search !== '') {
            $term = '%' . $search . '%';

            $query->where(function ($builder) use ($term) {
                $builder->where('description', 'ilike', $term)
                    ->orWhere('type', 'ilike', $term)
                    ->orWhereHas('shipment', function ($shipmentQuery) use ($term) {
                        $shipmentQuery->where('tracking_number', 'ilike', $term)
                            ->orWhereHas('order', function ($orderQuery) use ($term) {
                                $orderQuery->where('order_number', 'ilike', $term)
                                    ->orWhere('vendor_name', 'ilike', $term)
                                    ->orWhereHas('agent', function ($agentQuery) use ($term) {
                                        $agentQuery->where('name', 'ilike', $term)
                                            ->orWhere('email', 'ilike', $term);
                                    });
                            });
                    });
            });
        }

        if (in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        if (in_array($stage, $allowedStages, true)) {
            $query->where('stage', $stage);
        } else {
            $stage = '';
        }

        $discrepancies = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Overall counts, independent of the selected filters.
        $totalDiscrepancies = Discrepancy::count();

        $openDiscrepancyCount = Discrepancy::query()
            ->whereIn('status', ['open', 'investigating'])
            ->count();

        $resolvedDiscrepancyCount = Discrepancy::query()
            ->where('status', 'resolved')
            ->count();

        $closedDiscrepancyCount = Discrepancy::query()
            ->where('status', 'closed')
            ->count();

        // Only active agents can receive a reassignment.
        $agents = User::query()
            ->where('role', 'agent')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['user_id', 'name', 'email']);

        // Fetch activity logs separately to avoid the polymorphic
        // VARCHAR subject_id / integer discrepancy ID mismatch.
        $discrepancyIds = $discrepancies->getCollection()
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        $activityLogsByDiscrepancy = empty($discrepancyIds)
            ? collect()
            : Activity_log::query()
                ->where('subject_type', Discrepancy::class)
                ->whereIn('subject_id', $discrepancyIds)
                ->with('user')
                ->latest('created_at')
                ->get()
                ->groupBy('subject_id');

        return view('manager.discrepancies.index', compact(
            'discrepancies',
            'agents',
            'search',
            'status',
            'stage',
            'allowedStatuses',
            'allowedStages',
            'totalDiscrepancies',
            'openDiscrepancyCount',
            'resolvedDiscrepancyCount',
            'closedDiscrepancyCount',
            'activityLogsByDiscrepancy'
        ));
    }

    /**
     * Manager assigns or reassigns a discrepancy.
     */
    public function assign(
        AssignDiscrepancyRequest $request,
        Discrepancy $discrepancy
    ) {
        $data = $request->validated();

        $targetAgent = User::query()
            ->where('user_id', $data['assigned_to'])
            ->firstOrFail();

        $this->discrepancyService->assignDiscrepancy(
            $discrepancy,
            $request->user(),
            $targetAgent,
            $data['reason']
        );

        return redirect()
            ->route('manager.discrepancies.index')
            ->with('success', 'Discrepancy assigned successfully.');
    }

    /**
     * Manager resolves a discrepancy.
     */
    public function resolve(
        ResolveDiscrepancyRequest $request,
        Discrepancy $discrepancy
    ) {
        $this->discrepancyService->resolveDiscrepancy(
            $discrepancy,
            $request->user(),
            $request->validated()['resolution']
        );

        return redirect()
            ->route('manager.discrepancies.index')
            ->with('success', 'Discrepancy resolved successfully.');
    }

    /**
     * Manager closes a discrepancy.
     */
    public function close(
        CloseDiscrepancyRequest $request,
        Discrepancy $discrepancy
    ) {
        $this->discrepancyService->closeDiscrepancy(
            $discrepancy,
            $request->user(),
            $request->validated()['reason']
        );

        return redirect()
            ->route('manager.discrepancies.index')
            ->with('success', 'Discrepancy closed successfully.');
    }

    /**
     * Avoid the VARCHAR/integer mismatch in the polymorphic activity log.
     */
    private function getActivityLogs(Discrepancy $discrepancy)
    {
        return Activity_log::query()
            ->where('subject_type', Discrepancy::class)
            ->where('subject_id', (string) $discrepancy->getKey())
            ->with('user')
            ->latest('created_at')
            ->get();
    }
}
