<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Single endpoint for the SPA dashboard so clients (who cannot call /reports/*) still get stats.
 */
class DashboardController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        $cacheKey = 'dashboard_summary_' . $user->id;

        $data = cache()->remember($cacheKey, 60, function () use ($user) {
            $q = Complaint::query();

            if ($user->isClient()) {
                $q->where('user_id', $user->id);
            } elseif ($user->isAgent()) {
                $q->where('agent_id', $user->id);
            }

            $base = clone $q;
            $total = (clone $base)->count();

            $byStatusRows = (clone $base)
                ->selectRaw('complaints.status as status, COUNT(*) as count')
                ->groupBy('complaints.status')
                ->get();

            $byCategoryRows = (clone $base)
                ->join('categories', 'categories.id', '=', 'complaints.category_id')
                ->selectRaw('categories.id as category_id, categories.name as category_name, COUNT(*) as count')
                ->groupBy('categories.id', 'categories.name')
                ->orderByDesc('count')
                ->get();

            $agentPerformance = [];
            if ($user->isAdmin()) {
                $agentPerformance = Complaint::query()
                    ->where('complaints.status', Complaint::STATUS_RESOLVED)
                    ->whereNotNull('complaints.agent_id')
                    ->join('users', 'users.id', '=', 'complaints.agent_id')
                    ->selectRaw('users.id as agent_id, users.name as agent_name, COUNT(*) as resolved_count')
                    ->groupBy('users.id', 'users.name')
                    ->orderByDesc('resolved_count')
                    ->get()
                    ->map(fn ($r) => [
                        'agent_id' => (int) $r->agent_id,
                        'agent_name' => $r->agent_name,
                        'resolved_count' => (int) $r->resolved_count,
                    ])
                    ->values()
                    ->all();
            } elseif ($user->isAgent()) {
                $count = Complaint::query()
                    ->where('status', Complaint::STATUS_RESOLVED)
                    ->where('agent_id', $user->id)
                    ->count();
                $agentPerformance = [
                    [
                        'agent_id' => $user->id,
                        'agent_name' => $user->name,
                        'resolved_count' => $count,
                    ],
                ];
            }

            return [
                'total' => $total,
                'by_status' => $byStatusRows->map(fn ($r) => [
                    'status' => $r->status,
                    'count' => (int) $r->count,
                ])->values()->all(),
                'by_category' => $byCategoryRows->map(fn ($r) => [
                    'category_id' => (int) $r->category_id,
                    'category_name' => $r->category_name,
                    'count' => (int) $r->count,
                ])->values()->all(),
                'agent_performance' => $agentPerformance,
            ];
        });

        return response()->json($data);
    }
}
