<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'images' => $this->images,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name
            ],
            'department' => [
                'id' => $this->department->id,
                'name' => $this->department->name
            ],
            'variation_types' => $this->variation_types->map(function ($variation_type) {
                return [
                    'id' => $variation_type->id,
                    'name' => $variation_type->name,
                    'type' => $variation_type->type,
                    'options' => $variation_type->options->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'name' => $option->name,
                            'images' => $option->images,
                        ];
                    })
                ];
            }),
            'variations' => $this->variations->map(function ($variation) {
                return [
                    'id' => $variation->id,
                    'variation_type_option_ids' => $variation->variation_type_option_ids,
                    'quantity' => $variation->quantity,
                    'price' => $variation->price,
                ];
            })
        ];
    }
}
