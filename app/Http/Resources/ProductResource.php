<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $firstCategory = $this->categories->first();

        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'slug'         => optional($this->slugable)->key,
            'price'        => $this->price,
            'sale_price'   => $this->sale_price,
            'currency'     => 'KES',
            'thumbnail'    => $this->image,
            'short_desc'   => $this->description,
            'is_featured'  => (bool) $this->is_featured,
            'in_stock'     => $this->quantity > 0,
            'category'     => $firstCategory ? [
                'id'   => $firstCategory->id,
                'name' => $firstCategory->name,
                'slug' => $firstCategory->slug,
            ] : null,
            'created_at'   => optional($this->created_at)->toIso8601String(),
            'updated_at'   => optional($this->updated_at)->toIso8601String(),
        ];
    }
}
