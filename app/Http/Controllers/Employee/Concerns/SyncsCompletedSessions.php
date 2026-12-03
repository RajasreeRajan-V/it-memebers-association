<?php

namespace App\Http\Controllers\Employee\Concerns;

use App\Models\MentorshipSession;
use Illuminate\Support\Facades\Schema;

trait SyncsCompletedSessions
{
    /**
     * If the mentor side marked a session finished through a "completed_at"
     * timestamp (or similar) without changing `status`, bring `status` in line
     * so every employee page (upcoming / completed / detail) agrees.
     */
    protected function syncCompletedSessions(int $userId): void
    {
        $table = (new MentorshipSession)->getTable();

        if (Schema::hasColumn($table, 'completed_at')) {
            MentorshipSession::where('student_id', $userId)
                ->whereNotNull('completed_at')
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->update(['status' => 'completed']);
        }
    }
}
