<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobResource;
use App\Models\JobPost;
use App\Models\SavedJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\ValidationException;

class SavedJobController extends Controller
{
    public function index(Request $request)
    {
        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));

        $saved = SavedJob::query()
            ->where('candidate_id', $request->user()->id)
            ->whereHas('job')
            //->whereHas('job', fn ($query) => $query->publiclyAvailable())
            ->with('job.company', 'job.category')
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        $jobs = $saved->getCollection()
        ->pluck('job')
        ->filter()
        ->values();    



        return Response::success('Saved-Jobs retrieved.', [
            'saved-jobs' => JobResource::collection($jobs) ,  
            'pagination'=> [
            'current_page' => $saved->currentPage(),
            'last_page' => $saved->lastPage(),
            'per_page' => $saved->perPage(),
            'total' => $saved->total(),
        ],
        ]);

        //return JobResource::collection($saved->through(fn (SavedJob $record) => $record->job));
    }

    public function store(Request $request, int $job)
    {
        $jobPost = JobPost::query()->where('status','open')->findOrFail($job);
        $exists = SavedJob::query()
            ->where('candidate_id', $request->user()->id)
            ->where('job_post_id', $jobPost->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages(['job' => 'This job is already saved.']);
        }

        SavedJob::query()->create([
            'candidate_id' => $request->user()->id,
            'job_post_id' => $jobPost->id,
        ]);

        return response()->json(['message' => 'Job saved.'], 201);
    }

    public function destroy(Request $request, int $job)
    {
        $deleted = SavedJob::query()
            ->where('candidate_id', $request->user()->id)
            ->where('job_post_id', $job)
            ->delete();

        abort_if($deleted === 0, 404);

        return response()->json(['message' => 'Saved job removed.']);
    }
}
