<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewJobReportRequest;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLogs;
use App\Models\JobPost;
use App\Models\JobReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $filter=$request->validate([
            'status' => ['sometimes', Rule::in(['pending', 'dismissed', 'removed', 'all','under_review','resolved','rejected'])],
        ]);
        $page = max(1, (int) request('page', 1));
        $perPage = max(1, min(100, (int) request('per_page', 19)));
        
        $status = $filter['status'] ?? 'all';

        $logs = ActivityLogs::query()
            ->with([ 'user'])
            //->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return Response::success('Activity Logs  retrieved.', [
            'logs' => ActivityLogResource::collection($logs->items()) ,  
            'pagination'=> [
            'current_page' => $logs->currentPage(),
            'last_page' => $logs->lastPage(),
            'per_page' => $logs->perPage(),
            'total' => $logs->total(),
        ],
        ]);
    }

    public function store(string $table,string $action ,int $id,?User $u=null):void
    {   
        $user=request()->user() ??$u ;
        ActivityLogs::create([
            'user_id'=>$user->id,
            'role'=>$user->role,
            'table_name'=>$table,
            'action'=>$action,
            'resource_id'=>$id,
            ]);   
    }
}
