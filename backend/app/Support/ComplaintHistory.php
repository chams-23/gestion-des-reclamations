<?php

namespace App\Support;

use App\Models\ActionHistory;
use App\Models\Complaint;
use App\Models\User;

class ComplaintHistory
{
    public static function log(
        Complaint $complaint,
        User $user,
        string $action,
        ?string $oldStatus = null,
        ?string $newStatus = null
    ): void {
        ActionHistory::query()->create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'action' => $action,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);
    }
}
