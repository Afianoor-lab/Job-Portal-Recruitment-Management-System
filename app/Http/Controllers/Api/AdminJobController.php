<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModerateJobRequest;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\JobResource;
use App\Http\Resources\RegistrationResource;
use App\Models\Company;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\ValidationException;

class AdminJobController extends Controller

{   public function __construct(private  ActivityLogController $activitylog,
    ) {}

    public function index()
    {
        $jobs = JobPost::withTrashed()
            ->with(['company', 'category'])
            ->latest()
            ->paginate(25);

        return JobResource::collection($jobs);
    }
    public function companylist(Request $request)
    {
        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));
        $filter = $request->validate([
        'search'         => ['sometimes', 'string', 'max:100'],
        'status'         => ['sometimes', 'string', 'max:100'],
        ]);
        $company = Company::withTrashed()
            ->when($filter['search'] ?? null, function ($q, $v) {
            $term = addcslashes($v, '%_\\'); // escape LIKE wildcards
            $q->where('name', 'like', "%{$term}%");
            })
            ->when($filter['status'] ?? null, function ($q, $v) {
            $q->where('status',$v);
            })
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return Response::success('Companies  retrieved.', [
            'company' => CompanyResource::collection($company->items()) ,  
            'pagination'=> [
            'current_page' => $company->currentPage(),
            'last_page' => $company->lastPage(),
            'per_page' => $company->perPage(),
            'total' => $company->total(),
        ],
        ]);

    }

    public function show(int $job)
    {
        return new JobResource(
            JobPost::withTrashed()->with(['company', 'category'])->findOrFail($job),
        );
    }

    public function updateStatus(ModerateJobRequest $request, int $job)
    {
        $record = JobPost::withTrashed()->findOrFail($job);

        if ($record->status === 'removed') {
            throw ValidationException::withMessages(['status' => 'Removed jobs cannot be restored.']);
        }

        $status = $request->validated('status');
        DB::transaction(function () use ($record, $status): void {
            $record->status = $status;

            if ($status === 'active' && ! $record->approved_at) {
                $record->approved_at = now();
            }

            if ($status === 'removed') {
                $record->delete();
            } else {
                $record->save();
            }
        });

        return new JobResource($record->load(['company', 'category']));
    }


    public function updateCompanyStatus(ModerateJobRequest $request, int $company)
    {
        $record = Company::withTrashed()->findOrFail($company);

        if ($record->status === 'removed') {
            throw ValidationException::withMessages(['status' => 'Removed jobs cannot be restored.']);
        }

        $status = $request->validated('status');
        $record->status = $status;
        $this->activitylog->store('companies','update',$record->id);
        $record->save();
        return  Response::success('Company status updated. ', [
            'company' => new CompanyResource($record)
            ], 200);
        //return new CompanyResource($record);
    }

    public function users(Request $request)
    {
        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));
        $filter = $request->validate([
        'search'         => ['sometimes', 'string', 'max:100'],
        //'status'         => ['sometimes', 'string', 'max:100'],
        ]);
        $users = User::withTrashed()
            ->when($filter['search'] ?? null, function ($q, $v) {
            $term = addcslashes($v, '%_\\'); // escape LIKE wildcards
            $q->where('name', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%")
            ->orWhere('role', 'like', "%{$term}%");
            })
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return Response::success('Users  retrieved.', [
            'users' => RegistrationResource::collection($users->items()) ,  
            'pagination'=> [
            'current_page' => $users->currentPage(),
            'last_page' => $users->lastPage(),
            'per_page' => $users->perPage(),
            'total' => $users->total(),
        ],
        ]);

    }
}
