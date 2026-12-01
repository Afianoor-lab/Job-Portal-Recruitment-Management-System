<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeApplicationStatusRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Services\ApplicationStatusService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class EmployerApplicationController extends Controller
{
    public function index(JobPost $job)
    {
        Gate::authorize('viewApplicants', $job);

        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));
        

        $jobapplications = $job->applications()
            ->with(['candidate', 'candidate.candidateProfile', 'cv', 'histories.actor'])
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return Response::success('Job Applications retrieved.', [
            'items' => ApplicationResource::collection($jobapplications->items()) ,  
            'pagination'=> [
            'current_page' => $jobapplications->currentPage(),
            'last_page' => $jobapplications->lastPage(),
            'per_page' => $jobapplications->perPage(),
            'total' => $jobapplications->total(),
        ],
        ]);

        //return ApplicationResource::collection($applications);
    }

    public function show(JobApplication $application)
    {
        Gate::authorize('manageAsEmployer', $application);

        return new ApplicationResource($application->load([
            'jobPost.company',
            'jobPost.category',
            'candidate',
            'candidate.candidateProfile',
            'cv',
            'histories.actor',
        ]));
    }

    // public function downloadCv(JobApplication $application)
    // {
    //     Gate::authorize('manageAsEmployer', $application);
    //     $cv = $application->cv;

    //     abort_unless(Storage::disk('local')->exists($cv->file_path), 404, 'CV file not found.');

    //     return Storage::disk('local')->download($cv->file_path, $cv->original_name);
    // }

    public function changeStatus(
        ChangeApplicationStatusRequest $request,
        JobApplication $application,
        ApplicationStatusService $statuses,
    ) {
        Gate::authorize('manageAsEmployer', $application);
        $application = $statuses->change($application, $request->user(), $request->validated('status'));

        //return new ApplicationResource($application);
        return Response::success('Job Applications status changed.', [
        new ApplicationResource($application) 
        ]);
    }
}
