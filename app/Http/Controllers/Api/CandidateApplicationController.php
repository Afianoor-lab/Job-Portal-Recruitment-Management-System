<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyToJobRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Services\ApplicationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class CandidateApplicationController extends Controller
{
    public function apply(ApplyToJobRequest $request, int $job, ApplicationService $applications)
    {
        //$jobPost = JobPost::query()->publiclyAvailable()->findOrFail($job);
        $jobPost = JobPost::query()->findOrFail($job);
        $application = $applications->apply(
            $request->user(),
            $jobPost->load(['company']),
            $request->validated('cover_letter'),
        );

        return (new ApplicationResource($application))->response()->setStatusCode(201);
    }

    public function index(Request $request)
    {
        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));
        $filter = $request->validate([
        'status'         => ['sometimes', 'string', 'max:100'],
        ]);

        $applications = JobApplication::query()
            ->where('candidate_id', $request->user()->id)
            ->when($filter['status'] ?? null, function ($q, $v) {
            $q->where('status',$v);
            })
            ->with(['jobPost.company', 'jobPost.category', 'histories.actor'])
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);


        return Response::success('Applied Job List.', [
            'items' => ApplicationResource::collection($applications->items()) ,  
            'pagination'=> [
            'current_page' => $applications->currentPage(),
            'last_page' => $applications->lastPage(),
            'per_page' => $applications->perPage(),
            'total' => $applications->total(),
        ],
        ]);

        //return ApplicationResource::collection($applications);
    }

    public function show(Request $request, int $application)
    {
        $record = JobApplication::query()
            ->where('candidate_id', $request->user()->id)
            ->with(['jobPost.company', 'jobPost.category', 'histories.actor'])
            ->findOrFail($application);

        return new ApplicationResource($record);
    }
}
