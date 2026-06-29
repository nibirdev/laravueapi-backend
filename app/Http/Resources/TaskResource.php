<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'title'    => $this->title,
            'status'   => $this->status,
            'priority' => $this->priority,
            'is_done'  => $this->status === 'done',

            'priority_level' => match ($this->priority) {
                'high'   => 3,
                'medium' => 2,
                'low'    => 1,
                default  => 0,
            },

            // Attachment
            'attachment' => $this->when($this->attachment, [
                'url'       => asset('storage/' . $this->attachment),
                'name'      => $this->attachment_name,
                'type'      => $this->attachment_type,
                'size'      => $this->attachment_size,
                'size_human' => $this->humanFileSize($this->attachment_size),
                'is_image'  => str_starts_with($this->attachment_type ?? '', 'image/'),
            ]),

            'owner'       => $this->whenLoaded('user', fn() => [
                'id'   => $this->user->id,
                'name' => $this->user->name,
            ]),

            'created_at'  => $this->created_at->format('Y-m-d H:i'),
            'updated_at'  => $this->updated_at->format('Y-m-d H:i'),
            'created_ago' => $this->created_at->diffForHumans(),
        ];
    }

    // Helper
    private function humanFileSize(?int $bytes): string
    {
        if (!$bytes) return '0 B';
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes, 1024));
        return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i];
    }
}
