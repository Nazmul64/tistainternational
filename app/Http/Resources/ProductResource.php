<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'name_bn' => $this->name_bn,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'brand_name' => $this->brand_name,
            'image' => $this->image ? asset($this->image) : null,
            'approval_status' => $this->approval_status,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'name_bn' => $this->category->name_bn,
            ]),
            'variants' => $this->whenLoaded('variants', fn () => $this->variants->map(fn ($v) => [
                'id' => $v->id,
                'sku' => $v->sku,
                'variant_name' => $v->variant_name,
                'weight' => (float) $v->weight,
                'weight_unit' => $v->weight_unit,
                'regular_price' => (float) $v->regular_price,
                'membership_price' => (float) $v->membership_price,
                'gold_price' => (float) $v->gold_price,
            ])),
        ];
    }
}
