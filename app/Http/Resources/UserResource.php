<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    // /**
    //  * Transform the resource into an array.
    //  *
    //  * @return array<string, mixed>
    //  */
    // public function toArray(Request $request): array
    // {
    //     return parent::toArray($request);
    // }

    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'email'       => $this->email,
            'role'        => $this->role,
            'is_admin'    => $this->isAdmin(),
            'tasks_count' => $this->whenCounted('tasks'),
            'joined_at'   => $this->created_at->format('Y-m-d'),
            'joined_ago'  => $this->created_at->diffForHumans(),

            // Tasks only when loaded
            'tasks' => TaskResource::collection(
                $this->whenLoaded('tasks')
            ),
        ];
    }
}
