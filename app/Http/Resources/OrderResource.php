<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],
            'order_number' => $this['order_number'],
            'status' => $this['status'],
            'total_amount' => $this['total_amount'],
            'tags' => TagResource::collection($this->tags) ,
            'created_at' =>$this['created_at']->format('Y.m.d H:i:s'),
            'updated_at' => $this['updated_at']->format('Y.m.d H:i:s'),
        ];
    }
}
