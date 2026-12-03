<?php

namespace App\Services;

use App\Http\Controllers\Api\ActivityLogController;
use App\Models\Company;
use App\Models\LibraryItem;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Illuminate\Http\JsonResponse;

class CompanyService
{   
    public function __construct( private  ActivityLogController $activitylog
    ) {}

    public function get(User $user): Company
    {
        return $user->company()->firstOrFail();
    }
    public function create(User $user, array $data): Company
    {   
           
        
            $company= $user->company()->updateOrCreate( [],[
                'name'        => $data['name'] ?? 'Add title',
                'description'        => $data['description'] ?? null,
                'website'     => $data['website']?? null,
                'location' =>   $data['location']?? null,
                'industry'       => $data['industry']??null,
            ]);

            $this->activitylog->store('companies','update',$company->id);
            return $company;
        
    }

    public function upload(User $user, UploadedFile $file): ?JsonResponse
    {
        $extension = strtolower($file->guessExtension() ?: $file->extension());
        $name = $user->company->id.'_'.Str::uuid()->toString() . ($extension ? '.' . $extension : '');

        $path = Storage::disk('public')->putFileAs(
            'CompaniesLogo',
            $file,
            $name
        );

        if ($path === false) {
            return ResponseFacade::error('The file could not be stored.', 500);
        }


        $user->company()->update([
            'logo' => 'CompaniesLogo/'.$name,
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
    
        ]);

        $this->activitylog->store('companies','update',$user->company?->id);

        return null;
    }

    // public function delete(User $user, int $id): void
    // {
    //     // Scoped to the user, so someone else's item returns 404
    //     $user->libraryItems()->findOrFail($id)->delete();
    // }

   
}