<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryProductResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
        public function toArray(Request $request): array
        {
            return [
                'id' => $this->resource['id'],
                'name' => $this->resource['name'],
                'stock' => $this->resource['stock'],
                'price' => $this->resource['price'],
            ];
        }
}
