<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignComplaintRequest;
use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateComplaintRequest;
use App\Http\Requests\UpdateComplaintStatusRequest;
use App\Http\Resources\ComplaintResource;
use App\Models\Complaint;
use App\Models\User;
use App\Support\ComplaintHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ComplaintController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $q = Complaint::query()->with(['client', 'agent', 'category']);

        if ($user->isClient()) {
            $q->where('user_id', $user->id);
        } elseif ($user->isAgent()) {
            $q->where('agent_id', $user->id);
        }

        if ($request->filled('status')) {
            $q->where('status', $request->string('status'));
        }

        if ($request->filled('category_id')) {
            $q->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('search')) {
            $term = '%'.$request->string('search').'%';
            $q->where(function ($qq) use ($term) {
                $qq->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        if ($request->filled('date_from')) {
            $q->whereDate('created_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $q->whereDate('created_at', '<=', $request->date('date_to'));
        }

        $q->orderByDesc('created_at');

        return ComplaintResource::collection($q->paginate(15)->withQueryString());
    }

    public function store(StoreComplaintRequest $request): ComplaintResource
    {
        $user = $request->user();

        $complaint = Complaint::query()->create([
            ...$request->validated(),
            'user_id' => $user->id,
            'status' => Complaint::STATUS_PENDING,
        ]);

        $complaint->load(['client', 'agent', 'category']);

        ComplaintHistory::log($complaint, $user, 'created', null, $complaint->status);

        return new ComplaintResource($complaint);
    }

    public function show(Request $request, Complaint $complaint): ComplaintResource|JsonResponse
    {
        if (! $this->canView($request->user(), $complaint)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $complaint->load(['client', 'agent', 'category', 'comments.user', 'actionHistories.user']);

        return new ComplaintResource($complaint);
    }

    public function update(UpdateComplaintRequest $request, Complaint $complaint): ComplaintResource|JsonResponse
    {
        $user = $request->user();

        if (! $this->canUpdate($user, $complaint)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $complaint->update($request->validated());
        $complaint->load(['client', 'agent', 'category']);

        ComplaintHistory::log($complaint, $user, 'updated', $complaint->status, $complaint->status);

        return new ComplaintResource($complaint);
    }

    public function destroy(Request $request, Complaint $complaint): JsonResponse
    {
        if (! $request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $complaint->delete();

        return response()->json(['message' => 'Deleted.']);
    }

    public function assign(AssignComplaintRequest $request, Complaint $complaint): ComplaintResource|JsonResponse
    {
        $admin = $request->user();
        $agentId = (int) $request->validated('agent_id');

        /** @var User $agent */
        $agent = User::query()->whereKey($agentId)->where('role', User::ROLE_AGENT)->firstOrFail();

        $complaint->agent_id = $agent->id;
        $complaint->save();
        $complaint->load(['client', 'agent', 'category']);

        ComplaintHistory::log($complaint, $admin, 'assigned', null, null);

        return new ComplaintResource($complaint);
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $complaint): ComplaintResource|JsonResponse
    {
        $user = $request->user();

        if (! $this->canChangeStatus($user, $complaint)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $old = $complaint->status;
        $complaint->status = $request->validated('status');
        $complaint->save();
        $complaint->load(['client', 'agent', 'category']);

        ComplaintHistory::log($complaint, $user, 'status_changed', $old, $complaint->status);

        return new ComplaintResource($complaint);
    }

    private function canView(User $user, Complaint $complaint): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isClient()) {
            return $complaint->user_id === $user->id;
        }

        if ($user->isAgent()) {
            return $complaint->agent_id === $user->id;
        }

        return false;
    }

    private function canUpdate(User $user, Complaint $complaint): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAgent()) {
            return $complaint->agent_id === $user->id;
        }

        if ($user->isClient()) {
            return $complaint->user_id === $user->id
                && $complaint->status === Complaint::STATUS_PENDING;
        }

        return false;
    }

    private function canChangeStatus(User $user, Complaint $complaint): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAgent()) {
            return $complaint->agent_id === $user->id;
        }

        return false;
    }
}
