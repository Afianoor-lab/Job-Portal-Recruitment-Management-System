<?php

namespace App\Services;

use App\Http\Controllers\Api\ActivityLogController;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    public function __construct( private  ActivityLogController $activitylog
    ) {}

    /**
     * Register a new user and provision their default company, team,
     * and channel, all inside a single database transaction, then
     * issue an authentication token.
     *
     * 
     */
    public function register(array $data, string $token = ''): array
    {
        return DB::transaction(function () use ($data) {    
            $user = $this->createUser($data);

            if( $data['role'] =='candidate'){
            $data = CandidateProfile::create( [
                    'user_id'        => $user->id,
                    'name'        =>  $data['name']
                ]);
            $this->activitylog->store('candidate_profiles','add',$data->id, $user);    
            }
            if( $data['role'] =='employer'){
            $data = Company::create( [
                    'user_id'        => $user->id,
                    'name'        =>  $data['name'],
                ]);
            $this->activitylog->store('companies','add',$data->id, $user);
            }


            return ['user' => $user];
        });    

    }

    private function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'email_verified_at' => null,
            'password' => $data['password'],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'role' => $data['role'],
            'created_at' => now(),
        ]);


    }

}

    
