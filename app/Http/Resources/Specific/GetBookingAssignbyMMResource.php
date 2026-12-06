<?php

namespace App\Http\Resources\Specific;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetBookingAssignbyMMResource extends JsonResource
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
            'author' => $this->bookingAssignMultimedia->assignAWF->order->booking->name,
            'wa' => $this->bookingAssignMultimedia->assignAWF->order->booking->whatsapp ? decrypt($this->bookingAssignMultimedia->assignAWF->order->booking->whatsapp) : null,
            'email' => $this->bookingAssignMultimedia->assignAWF->order->booking->email ?? null,
            'program' => $this->bookingAssignMultimedia->assignAWF->order->program->program->name,
            'category' => $this->bookingAssignMultimedia->assignAWF->order->program->category,
            'methode' => $this->bookingAssignMultimedia->assignAWF->order->booking->methode_booking->name,
            'session' => $this->bookingAssignMultimedia->assignAWF->order->session,
            'guide' => $this->bookingAssignMultimedia->assignAWF->order->booking?->guide ? $this->bookingAssignMultimedia->assignAWF->order->booking->guide->name : null,
            'officer' => $this->bookingAssignMultimedia->assignby ? $this->bookingAssignMultimedia->assignby->user->name : null,
            'officer_position' => $this->bookingAssignMultimedia->assignby ? $this->bookingAssignMultimedia->assignby->user->getposition() : null,
            'at' => $this->bookingAssignMultimedia->created_at,
            'done' => $this->done,
            'sales' => $this?->sales ? $this->sales->map(function ($sale) {
                return [
                    'id' => $sale->id,
                    'product' => $sale->product->name,
                    'quantity' => $sale->quantity,
                    'price' => $sale->product->price,
                ];
            }) : null,
        ];
    }
}
