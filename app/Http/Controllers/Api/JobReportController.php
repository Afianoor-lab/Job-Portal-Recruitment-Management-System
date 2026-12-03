<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportJobRequest;
use App\Models\JobPost;
use App\Models\JobReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobReportController extends Controller
{
    public function store(ReportJobRequest $request, int $job)
    {
        $jobPost = JobPost::query()
        //->publiclyAvailable()
        ->where('status','open')
        ->findOrFail($job);

        $report = JobReport::query()->create([
            'job_post_id' => $jobPost->id,
            'reported_by' => $request->user()->id,
            'reason' => $request->validated('reason'),
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Job report submitted.',
            'data' => ['id' => $report->id, 'reason' => $report->reason ,'status' => $report->status],
        ], 201);
    }


     public function index(Request $request)
    {
        $filter=$request->validate([
            'status' => ['sometimes', Rule::in(['pending', 'dismissed', 'removed', 'all','under_review','resolved','rejected'])],
        ]);
        //$status = $request->query('status', 'pending');
        $status = $filter['status'] ?? 'all';

        $reports = JobReport::query()
            ->with(['reviewer'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(25);

        return response()->json($reports);
    }
}
