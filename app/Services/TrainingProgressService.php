<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Training;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TrainingProgressService
{
    public function sessionIds(Training $training): array
    {
        return DB::table('training_sessions')
            ->join('training_modules', 'training_modules.id', '=', 'training_sessions.training_module_id')
            ->where('training_modules.training_id', $training->id)
            ->pluck('training_sessions.id')
            ->all();
    }

    public function completedSessionIds(Enrollment $enrollment): array
    {
        return DB::table('training_session_progress')
            ->where('enrollment_id', $enrollment->id)
            ->whereNotNull('completed_at')
            ->pluck('training_session_id')
            ->all();
    }

    /** Progress = completed sessions / total sessions x 100. Never taken from the browser. */
    public function recalculate(Enrollment $enrollment, Training $training): int
    {
        $all   = $this->sessionIds($training);
        $total = count($all);
        $done  = count(array_intersect($all, $this->completedSessionIds($enrollment)));
        $pct   = $total ? (int) floor($done / $total * 100) : 0;

        $status = $enrollment->status;
        if ($status !== Enrollment::STATUS_COMPLETED && $done > 0) {
            $status = Enrollment::STATUS_IN_PROGRESS;
        }

        $enrollment->update(['progress' => $pct, 'status' => $status]);

        return $pct;
    }

    public function markSession(Enrollment $enrollment, Training $training, int $sessionId, bool $completed = true): int
    {
        abort_unless(in_array($sessionId, $this->sessionIds($training), true), 404);

        if ($completed) {
            DB::table('training_session_progress')->updateOrInsert(
                ['enrollment_id' => $enrollment->id, 'training_session_id' => $sessionId],
                ['completed_at' => now(), 'updated_at' => now(), 'created_at' => now()]
            );
        } else {
            DB::table('training_session_progress')
                ->where('enrollment_id', $enrollment->id)
                ->where('training_session_id', $sessionId)
                ->delete();
        }

        return $this->recalculate($enrollment, $training);
    }

    /** Reasons the learner is NOT yet eligible. Empty array = eligible. */
    public function blockers(Enrollment $enrollment, Training $training): array
    {
        $blockers = [];
        $progress = $this->recalculate($enrollment, $training);
        $required = (int) ($training->certificate_min_progress ?: 100);

        if ($progress < $required) {
            $blockers[] = "Complete at least {$required}% of the sessions (you are at {$progress}%).";
        }
        if ($training->certificate_requires_assessment && ! $this->assessmentsPassed($enrollment, $training)) {
            $blockers[] = 'Pass the required assessment.';
        }
        if ($training->certificate_requires_attendance && ! $this->attendanceMet($enrollment, $training)) {
            $blockers[] = 'Attend the required live sessions.';
        }

        return $blockers;
    }

    public function complete(Enrollment $enrollment, Training $training): array
    {
        $blockers = $this->blockers($enrollment, $training);
        if ($blockers) {
            return ['ok' => false, 'message' => implode(' ', $blockers)];
        }

        $enrollment->update([
            'status'       => Enrollment::STATUS_COMPLETED,
            'completed_at' => $enrollment->completed_at ?? now(),
        ]);

        $message = 'Congratulations! Training completed.';

        if ($training->certificate_enabled) {
            if ($training->certificate_requires_verification && ! $enrollment->mentor_verified_at) {
                $message .= ' Your certificate will be issued once your mentor verifies your completion.';
            } else {
                $this->issueCertificate($enrollment);
            }
        }

        return ['ok' => true, 'message' => $message];
    }

    public function issueCertificate(Enrollment $enrollment): Certificate
    {
        return Certificate::firstOrCreate(
            ['enrollment_id' => $enrollment->id],
            [
                'certificate_number' => 'CERT-' . strtoupper(Str::random(10)),
                'issued_at'          => now(),
            ]
        );
    }

    /** Mentor verifies a completed learner and the certificate is issued. */
    public function verifyAndIssue(Enrollment $enrollment, Training $training): bool
    {
        if ($enrollment->status !== Enrollment::STATUS_COMPLETED || ! $training->certificate_enabled) {
            return false;
        }

        $enrollment->update(['mentor_verified_at' => now()]);
        $this->issueCertificate($enrollment);

        return true;
    }

    /* Extension points: return true until the Assessment / Attendance modules exist. */
    protected function assessmentsPassed(Enrollment $e, Training $t): bool { return true; }
    protected function attendanceMet(Enrollment $e, Training $t): bool { return true; }
}