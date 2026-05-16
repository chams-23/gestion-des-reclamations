<?php

namespace App\Http\Controllers\Api;

use App\Exports\ComplaintsReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportPeriodRequest;
use App\Models\Complaint;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function byPeriod(ReportPeriodRequest $request): JsonResponse
    {
        $user = $request->user();
        $from = $request->date('from')->startOfDay();
        $to = $request->date('to')->endOfDay();

        $base = $this->scopedComplaints($user)
            ->whereBetween('complaints.created_at', [$from, $to]);

        $rows = (clone $base)
            ->selectRaw('DATE(complaints.created_at) as date, COUNT(*) as count')
            ->groupBy(DB::raw('DATE(complaints.created_at)'))
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $rows->map(fn ($r) => [
                'date' => $r->date,
                'count' => (int) $r->count,
            ]),
            'total' => (int) (clone $base)->count(),
        ]);
    }

    public function byStatus(Request $request): JsonResponse
    {
        $user = $request->user();

        $rows = $this->scopedComplaints($user)
            ->selectRaw('complaints.status as status, COUNT(*) as count')
            ->groupBy('complaints.status')
            ->get();

        return response()->json([
            'data' => $rows->map(fn ($r) => [
                'status' => $r->status,
                'count' => (int) $r->count,
            ]),
        ]);
    }

    public function byCategory(Request $request): JsonResponse
    {
        $user = $request->user();

        $rows = $this->scopedComplaints($user)
            ->join('categories', 'categories.id', '=', 'complaints.category_id')
            ->selectRaw('categories.id as category_id, categories.name as category_name, COUNT(*) as count')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('count')
            ->get();

        return response()->json([
            'data' => $rows->map(fn ($r) => [
                'category_id' => (int) $r->category_id,
                'category_name' => $r->category_name,
                'count' => (int) $r->count,
            ]),
        ]);
    }

    public function agentPerformance(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $rows = Complaint::query()
                ->where('complaints.status', Complaint::STATUS_RESOLVED)
                ->whereNotNull('complaints.agent_id')
                ->join('users', 'users.id', '=', 'complaints.agent_id')
                ->selectRaw('users.id as agent_id, users.name as agent_name, COUNT(*) as resolved_count')
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('resolved_count')
                ->get();
        } else {
            $count = Complaint::query()
                ->where('status', Complaint::STATUS_RESOLVED)
                ->where('agent_id', $user->id)
                ->count();

            $rows = collect([
                (object) [
                    'agent_id' => $user->id,
                    'agent_name' => $user->name,
                    'resolved_count' => $count,
                ],
            ]);
        }

        return response()->json([
            'data' => $rows->map(fn ($r) => [
                'agent_id' => (int) $r->agent_id,
                'agent_name' => $r->agent_name,
                'resolved_count' => (int) $r->resolved_count,
            ]),
        ]);
    }

    public function exportPdf(ReportPeriodRequest $request)
    {
        $user = $request->user();
        $from = $request->date('from')->startOfDay();
        $to = $request->date('to')->endOfDay();

        $complaints = $this->scopedComplaints($user)
            ->with(['client', 'agent', 'category'])
            ->whereBetween('complaints.created_at', [$from, $to])
            ->orderByDesc('complaints.created_at')
            ->get();

        $byStatus = $this->scopedComplaints($user)
            ->whereBetween('complaints.created_at', [$from, $to])
            ->selectRaw('complaints.status, COUNT(*) as c')
            ->groupBy('complaints.status')
            ->pluck('c', 'status');

        $pdf = Pdf::loadView('reports.complaints-pdf', [
            'complaints' => $complaints,
            'byStatus' => $byStatus,
            'from' => $from,
            'to' => $to,
            'generatedFor' => $user->name,
        ])->setPaper('a4', 'landscape');

        $filename = 'complaints-report-'.$from->format('Y-m-d').'-'.$to->format('Y-m-d').'.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(ReportPeriodRequest $request): BinaryFileResponse
    {
        $user = $request->user();
        $from = $request->date('from')->startOfDay();
        $to = $request->date('to')->endOfDay();

        $complaints = $this->scopedComplaints($user)
            ->with(['client', 'agent', 'category'])
            ->whereBetween('complaints.created_at', [$from, $to])
            ->orderByDesc('complaints.created_at')
            ->get();

        $filename = 'complaints-report-'.$from->format('Y-m-d').'-'.$to->format('Y-m-d').'.xlsx';

        return Excel::download(new ComplaintsReportExport($complaints), $filename);
    }

    private function scopedComplaints(User $user)
    {
        $q = Complaint::query();

        if ($user->isClient()) {
            $q->where('complaints.user_id', $user->id);
        } elseif ($user->isAgent()) {
            $q->where('complaints.agent_id', $user->id);
        }

        return $q;
    }
}
