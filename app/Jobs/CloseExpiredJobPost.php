<?php

namespace App\Jobs;

use App\Models\JobPost;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CloseExpiredJobPost implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly int $jobPostId
    ) {$this->onQueue(config('job-post.queue', 'job-deadlines'));}

    public function handle(): void
    {
        $jobPost = JobPost::find($this->jobPostId);

        

        if (! $jobPost || ! $jobPost->deadline) {
            Log::info('Skipped: post or deadline missing');
            return;
        }

        // Guard in case the job runs early or the deadline was pushed back
        if ($jobPost->deadline->isFuture()) {
            Log::info('Skipped: deadline is in the future');
            return;
        }

        // Avoid overwriting if already closed or handle re-runs cleanly
        if ($jobPost->status === 'closed') {
            Log::info('Skipped: already closed');
            return;
        }

        $jobPost->forceFill([
        'status'    => 'closed',
        'closed_at' => now(),
        ])->save();

        Log::info('Job Post Status Changed', [
        'id'           => $this->jobPostId,
        'found'        => (bool) $jobPost,
        'raw_deadline' => $jobPost?->getRawOriginal('deadline'),
        'deadline'     => $jobPost?->deadline?->toIso8601String(),
        'closed_at'          => $jobPost?->closed_at?->toIso8601String(),
        'status'       => $jobPost?->status,
    ]);
    }
}