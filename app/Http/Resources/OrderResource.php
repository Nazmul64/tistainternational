<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'subtotal' => (float) $this->subtotal,
            'discount_amount' => (float) $this->discount_amount,
            'total_amount' => (float) $this->total_amount,
            'advance_percentage' => (float) $this->advance_percentage,
            'advance_amount' => (float) $this->advance_amount,
            'paid_advance' => (float) $this->paid_advance,
            'remaining_amount' => (float) $this->remaining_amount,
            'agent_point' => $this->whenLoaded('agentPoint', fn () => [
                'id' => $this->agentPoint->id,
                'name' => $this->agentPoint->name,
                'location' => $this->agentPoint->location,
            ]),
            'items' => $this->whenLoaded('items'),
            'invoice' => $this->whenLoaded('invoice'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
