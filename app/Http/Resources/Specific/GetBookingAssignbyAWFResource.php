<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetBookingAssignbyAWFResource extends JsonResource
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
            'author' => $this->order->booking->name,
            'wa' => $this->order->booking->whatsapp ? decrypt($this->order->booking->whatsapp) : null,
            'email' => $this->order->booking->email ?? null,
            'program' => $this->order->program->program->name,
            'category' => $this->order->program->category,
            'methode' => $this->order->booking->methode_booking->name,
            'session' => $this->order->session,
            'guide' => $this->order->booking?->guide ? $this->order->booking->guide->name : null,
            'officer' => $this->assignby->user->name,
            'officer_position' => $this->assignby->user->getposition(),
            'at' => $this->order->booking->created_at,
            'assigned_mm' => $this?->assignmm ? [
                'id' => $this->assignmm->id,
                'name' => $this->assignmm->taskMM->officer->user->name,
                'profile' => $this->assignmm->taskMM->officer->user->profile,
                'position' => $this->assignmm->taskMM->officer->user->getposition(),
                'assigned_at' => $this->assignmm->created_at,
            ] : null,
            'assigned_awf' => $this?->assignto ? [
                'id' => $this->assignto->id,
                'officer' => $this->assignto->officer->user->name,
                'done' => $this->assignto->done,
                'normal' => $this->assignto->normal,
                'caption' => $this->assignto->note ?? null,
                'assigned_at' => $this->assignto->created_at,
            ] : null,
        ];
    }
}
