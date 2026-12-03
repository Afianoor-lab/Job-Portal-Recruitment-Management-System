<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Http\Resources\JobCategoryResource;
use App\Models\CandidateCv;
use App\Models\JobCategory;
use App\Services\CandidateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class JobCategoriesController extends Controller
{
    public function __construct(private  ActivityLogController $activitylog,
    ) {}


  
    public function store(Request $request): JsonResponse
    {  
        $validated = $request->validate([ 
            'name' => ['required', 'string', 'max:255'],
        ]);
        $job=JobCategory::create([
                'name'        => $validated['name'],
                'user_id'        => $request->user()->id,
            ]);
        $job->refresh(); 
        $this->activitylog->store('job_categories','add',$job->id);   

        return  Response::success('Job Category Added. ', [
            'job' => new JobCategoryResource($job)
            ], 201);
    }


    public function index(Request $request)
    {
        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));

        $jobs = JobCategory::query()
            ->where('is_active',true)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);
            //->withQueryString();

        return Response::success('Job Categories  retrieved.', [
            'jobs' => JobCategoryResource::collection($jobs->items()) ,  
            'pagination'=> [
            'current_page' => $jobs->currentPage(),
            'last_page' => $jobs->lastPage(),
            'per_page' => $jobs->perPage(),
            'total' => $jobs->total(),
        ],
        ]);

    }

    
}
