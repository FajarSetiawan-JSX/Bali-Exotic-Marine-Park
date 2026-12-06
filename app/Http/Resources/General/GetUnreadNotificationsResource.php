<?php

namespace App\Http\Resources\General;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetUnreadNotificationsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        Carbon::setLocale('en');
        return [
            'id' => $this->id,
            'level' => $this->user->user->getlevel(),
            'name' => $this->user->user->name,
            'id_author' => $this->user->user->id,
            'division' => $this->user->user->getdivision() ?? 'Unregistered in any division',
            'position' => $this->user->user->getposition() ?? null,
            'message' => $this->notification,
            'profile' => $this->user->user->profile,
            'time' => Carbon::parse($this->created_at)->diffForHumans(),
            'target' => $this->target->map(function ($item) {
                return [
                    'id' => $item->id,
                    'position' => $item->target
                ];
            })
        ];
    }
}
