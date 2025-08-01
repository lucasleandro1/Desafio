<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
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
            'name' => $this->name,
            'description' => $this->description,
            'price' => number_format($this->price, 2, ',', '.'),
            'price_raw' => (float) $this->price,
            'quantity' => $this->quantity,
            'code' => $this->code,
            'department_id' => $this->department_id,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'total_value' => number_format($this->price * $this->quantity, 2, ',', '.'),
            'total_value_raw' => (float) ($this->price * $this->quantity),
            'stock_status' => $this->quantity <= 10 ? 'low' : ($this->quantity <= 50 ? 'medium' : 'high'),
            'created_at' => $this->created_at?->format('d/m/Y H:i:s'),
            'updated_at' => $this->updated_at?->format('d/m/Y H:i:s'),
            'links' => [
                'self' => route('items.show', $this->id),
                'department' => route('departments.show', $this->department_id),
            ]
        ];
    }
}
