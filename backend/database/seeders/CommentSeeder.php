<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $agents = User::query()->where('role', User::ROLE_AGENT)->get();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        if ($agents->isEmpty() && ! $admin) {
            return;
        }

        $complaints = Complaint::query()
            ->where(function ($q) {
                $q->whereNotNull('agent_id')
                    ->orWhere('status', '!=', Complaint::STATUS_PENDING);
            })
            ->limit(10)
            ->get();

        foreach ($complaints as $complaint) {
            $author = $agents->isNotEmpty() ? $agents->random() : $admin;
            if (! $author) {
                continue;
            }

            Comment::query()->create([
                'complaint_id' => $complaint->id,
                'user_id' => $author->id,
                'content' => 'Internal note: we are reviewing this case and will update the client shortly.',
            ]);
        }
    }
}
