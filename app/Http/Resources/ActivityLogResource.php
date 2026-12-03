<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,  
                ]),
            'role' => $this->role,          
            'table_name' => $this->table_name,
            'action' => $this->action,
            'resource_id' => $this->resource_id,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
