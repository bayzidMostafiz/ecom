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
            'slug' => $this->slug,
            'sku' => $this->sku,
            'short_description' => $this->short_description,
            'description' => $this->when($request->routeIs('*.show'), $this->description),
            'price' => (float) $this->price,
            'compare_price' => $this->compare_price !== null ? (float) $this->compare_price : null,
            'stock_qty' => $this->stock_qty,
            'has_variants' => $this->has_variants,
            'is_featured' => $this->is_featured,
            'approval_status' => $this->approval_status,
            'status' => $this->status,
            'vendor' => $this->whenLoaded('vendor', fn () => [
                'id' => $this->vendor->id,
                'store_name' => $this->vendor->store_name,
                'slug' => $this->vendor->slug,
            ]),
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
            'brand' => $this->whenLoaded('brand', fn () => [
                'id' => $this->brand->id,
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ]),
            'images' => $this->whenLoaded('images', fn () => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'path' => $img->path,
                'alt_text' => $img->alt_text,
                'is_primary' => $img->is_primary,
            ])),
            'variants' => $this->whenLoaded('variants', fn () => $this->variants->map(fn ($v) => [
                'id' => $v->id,
                'sku' => $v->sku,
                'price' => (float) $v->price,
                'stock_qty' => $v->stock_qty,
                'attributes' => $v->relationLoaded('attributeValues')
                    ? $v->attributeValues->map(fn ($av) => [
                        'attribute' => $av->attribute?->name,
                        'value' => $av->value,
                        'swatch_hex' => $av->swatch_hex,
                    ])
                    : [],
            ])),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
