<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id"=> $this->id,
            "name"=> $this->name,
            "is_completed"=> $this->is_completed, 
            "updated_at"=> $this->updated_at?->format('d M H:i'),  
            'priority' => PriorityResource::make($this->whenLoaded('priority')),
            'due_date' => $this->due_date,      
        ];
    }
}
