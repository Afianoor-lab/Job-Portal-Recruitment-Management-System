<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveProfileRequest;
use App\Http\Requests\UploadCVRequest;
use App\Http\Resources\CandidateProfileResource;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\UploadCVResource;
use App\Models\CandidateCv;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function __construct(private readonly CompanyService $company,
    private  ActivityLogController $activitylog) {}

    public function show(Request $request): JsonResponse
    {
        return  Response::success('Company Profile Fetched successfully. ', [
            'company' => new CompanyResource($this->company->get($request->user())),]);
    }

    // Returns 201 when the profile is created and 200 when it is updated.
    public function store(Request $request): JsonResponse
        
    {   
        $validated = $request->validate([ 
            'name' => ['required_without:logo', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'website' => ['nullable', 'url', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ]);
        $company=$this->company->create($request->user(),  $validated);

        if ($request->hasFile('logo')) {
        $this->company->upload($request->user(),  $validated['logo']);
        }
    
        return  Response::success('Company Profile Added. ', [
            'candidate' => new CompanyResource($company)
            ], 200);
    }

    // public function delete(Request $request): JsonResponse
    // {   
    //     $this->profiles->destroy($request->user());
    //     return  Response::success('Candidate Profile Deleted. ');
    // }

   

    public function showlogo(Request $request,?Company $id=null)
    {
        $company = $id ?? $request->user()->company;
       

        if (! $company->logo ) {
        return response()->json([
            'status' => false,
            'message' => 'No Company logo found.',
        ], 404);
    }
        abort_unless(Storage::disk('public')->exists($company->logo), 404);
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        return  $disk->download($company->logo);    
    }

    public function remove(Request $request)
    {
            $company = $request->user()->company;
            if ($company->logo && Storage::disk('public')->exists($company->logo)) {
                Storage::disk('public')->delete($company->logo);
            }
            $company->update(['logo'=>null,'mime_type'=>null,'size'=>null]);
            return  Response::error('Company logo Removed',200);
    }


    
    
}
