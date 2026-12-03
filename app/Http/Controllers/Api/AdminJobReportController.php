<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewJobReportRequest;
use App\Models\JobPost;
use App\Models\JobReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminJobReportController extends Controller
{
    public function index(Request $request)
    {
        $filter=$request->validate([
            'status' => ['sometimes', Rule::in(['pending', 'dismissed', 'removed', 'all','under_review','resolved','rejected'])],
        ]);
        //$status = $request->query('status', 'pending');
        $status = $filter['status'] ?? 'all';

        $reports = JobReport::query()
            ->with(['job.company', 'reporter', 'reviewer'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(25);

        return response()->json($reports);
    }

    public function update(ReviewJobReportRequest $request, JobReport $report)
    {
        $status = $request->validated('status');

        DB::transaction(function () use ($request, $report, $status): void {
            $report->forceFill([
                'status' => $status,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ])->save();

            if ($status === 'resolved') {
                $job = JobPost::query()->find($report->job_post_id);

                if ($job) {
                    $job->forceFill(['status' => 'close'])->save();
                    //$job->delete();
                }
            }
        });

        return response()->json([
            'message' => 'Report reviewed.',
            'data' => $report->fresh(['job', 'reporter', 'reviewer']),
        ]);
    }
}
