<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'customer' => [
                'name' => $this->user->name,
                'email' => $this->user->email,
            ],
            'summary' => [
                'items_count' => $this->items->count(),
                'total_price' => number_format($this->total_price, 2, '.', ''),
            ],
            'items' => $this->items->map(function ($item) {
                return [
                    'product' => [
                        'id' => $item->product->id,
                        'name' => $item->product->name,
                        'price' => $item->product->price,
                    ],
                    'qty' => $item->qty,
                    'subtotal' => $item->subtotal,
                ];
            }),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}