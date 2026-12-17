<?php

namespace App\Http\Resources\SuperAdmin;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetJobHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'job_id' => $this->job_id,
            'user' => $this->user->name,
            'name' => $this->name,
            'queue' => $this->queue,
            'uuid' => $this->uuid,
            'status' => $this->status,
            'action' => $this->action,
            'type' => $this->type,
            'started_at' => $this->started_at ? Carbon::parse($this->started_at)->format('H:i') : null,
            'completed_at' => $this->completed_at ? Carbon::parse($this->completed_at)->format('H:i') : null,
            'created_at' => Carbon::parse($this->created_at)->format('H:i'),
            'path' => $this->path,
        ];
    }
}
