<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class GetNotificationsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = Auth::user();
        return [
            'id' => $this->id,
            'name' => $this->user->user->name,
            'avatar' => $this->user->user->profile,
            'position' => $this->user->divisionPosition->name ?? 'The author is not registered any division',
            'notification' => $this->notification,
            'img' => $this->img,
            'date' => $this->created_at,
            'privillage' => $this->user->user->id == $user->id ? true : false,
            'target' => $this->target->map(function ($q) {
                return [
                    'id' => $q->id,
                    'division_position_id' => $q->division_position_id,
                    'position' => $q->target->name
                ];
            })
        ];
    }
}
