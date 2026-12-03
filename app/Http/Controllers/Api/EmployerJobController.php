<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Http\Resources\JobResource;
use App\Models\JobPost;
use App\Services\JobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class EmployerJobController extends Controller
{   
    public function __construct(private  ActivityLogController $activitylog,
    ) {}

    public function index(Request $request)
    {
        $company = $request->user()->company;

        if (! $company) {
            return JobResource::collection(JobPost::query()->whereRaw('1 = 0')->paginate(15));
        }

        return JobResource::collection(
            $company->jobs()->with(['company', 'category'])->latest()->paginate(15),
        );
    }

    public function store(StoreJobRequest $request, JobService $jobs)
    {
        $job = $jobs->create($request->user(), $request->validated())
            ->load(['company', 'category']);

        $this->activitylog->store('job_posts','add',$job->id);

        return (new JobResource($job))->response()->setStatusCode(201);
    }

    public function show(JobPost $job)
    {
        Gate::authorize('manage', $job);

        return new JobResource($job->load(['company', 'category']));
    }

    public function update(UpdateJobRequest $request, JobPost $job, JobService $jobs)
    {
        Gate::authorize('manage', $job);
        $job = $jobs->update($job, $request->validated())->load(['company', 'category']);
        $this->activitylog->store('job_posts','update',$job->id);

        return new JobResource($job);
    }

    public function destroy(JobPost $job)
    {
        Gate::authorize('manage', $job);
        $this->activitylog->store('job_posts','delete',$job->id);
        $job->delete();

        return response()->json(['message' => 'Job deleted.']);
    }

    public function close(JobPost $job)
    {
        Gate::authorize('manage', $job);

        $this->activitylog->store('job_posts','update',$job->id);

        if ($job->status === 'removed') {
            throw ValidationException::withMessages(['job' => 'A removed job cannot be closed or restored.']);
        }

        if ($job->status !== 'closed') {
            $job->forceFill(['status' => 'closed', 'closed_at' => now()])->save();
        }

        return new JobResource($job->load(['company', 'category']));
    }
}
