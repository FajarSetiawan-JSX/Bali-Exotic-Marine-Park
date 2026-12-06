<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetBookingAssignmentResource extends JsonResource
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
            'session' => $this->order->session,
            'program' => $this->order->program->category . ' - ' . $this->order->program->program->name,
            'price' => $this->order->program->price,
            'methode' => $this->order->booking->methode_booking->name,
            'guide' => $this->order->booking?->guide->name ?? null,
            'name' => $this->order->booking->name,
            'payment' => $this->order->booking->payment,
            'wa' => $this->order->booking->whatsapp ? decrypt($this->order->booking->whatsapp) : null,
            'email' => $this->order->booking->email ?? null,
            'activity' => $this->order->booking->activity,
            'at' => $this->order->booking->created_at,
            'author' => $this->order->booking->basic->templete->user->name,
            'done' => $this->done,
            'sales' => $this?->sales ? $this->sales->map(function ($item) {
                return [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'product' => $item->product->name,
                    'price' => $item->product->price
                ];
            }) : []
        ];
    }
}
