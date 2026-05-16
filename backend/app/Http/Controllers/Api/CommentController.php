<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Complaint;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    public function index(Request $request, Complaint $complaint): AnonymousResourceCollection|JsonResponse
    {
        if (! $this->canAccessComplaint($request->user(), $complaint)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $comments = $complaint->comments()->with('user')->get();

        return CommentResource::collection($comments);
    }

    public function store(StoreCommentRequest $request, Complaint $complaint): CommentResource|JsonResponse
    {
        $user = $request->user();

        if (! $this->canComment($user, $complaint)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $comment = Comment::query()->create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'content' => $request->validated('content'),
        ]);

        $comment->load('user');

        return new CommentResource($comment);
    }

    private function canAccessComplaint(User $user, Complaint $complaint): bool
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

    private function canComment(User $user, Complaint $complaint): bool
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
