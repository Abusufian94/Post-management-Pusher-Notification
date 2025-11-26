<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        // Get the first item of the order
        $item = $this->items->first();

        return [
            'id' => $this->id,
            'item' => $item ? [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
            ] : null,
            'subtotal' => $this->subtotal,
            'tax' => $this->tax,
            'total' => $this->total,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
