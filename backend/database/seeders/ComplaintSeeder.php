<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use App\Support\ComplaintHistory;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $clients = User::query()->where('role', User::ROLE_CLIENT)->get();
        $agents = User::query()->where('role', User::ROLE_AGENT)->get();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();
        $categories = Category::query()->get();

        if ($clients->isEmpty() || $categories->isEmpty() || ! $admin) {
            return;
        }

        $statuses = [
            Complaint::STATUS_PENDING,
            Complaint::STATUS_IN_PROGRESS,
            Complaint::STATUS_RESOLVED,
            Complaint::STATUS_REJECTED,
        ];

        foreach ($clients as $i => $client) {
            for ($n = 0; $n < 4; $n++) {
                $cat = $categories->random();
                $status = $statuses[($i + $n) % count($statuses)];
                $agent = $agents->isNotEmpty() && $status !== Complaint::STATUS_PENDING
                    ? $agents->random()
                    : null;

                $complaint = Complaint::query()->create([
                    'title' => 'Sample complaint '.($i * 4 + $n + 1).' — '.$cat->name,
                    'description' => 'This is seeded complaint content for testing dashboards and reports.',
                    'status' => $status,
                    'user_id' => $client->id,
                    'agent_id' => $agent?->id,
                    'category_id' => $cat->id,
                ]);

                ComplaintHistory::log($complaint, $admin, 'created', null, $complaint->status);

                if ($agent) {
                    ComplaintHistory::log($complaint, $admin, 'assigned', null, null);
                }

                if ($status !== Complaint::STATUS_PENDING) {
                    ComplaintHistory::log($complaint, $agent ?? $admin, 'status_changed', Complaint::STATUS_PENDING, $status);
                }
            }
        }
    }
}
