<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLogs extends Model
{
    protected $table = 'activity_logs';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'role', 'action','table_name','resource_id','created_at',
    ];

    protected function casts(): array
    {
        return [
           'created_at' => 'datetime',
           'resource_id' => 'integer',
           
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    
}
