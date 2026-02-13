<?php

namespace App\Models;

use App\Enums\ProductStatusEnum;
use App\Enums\VendorStatusEnum;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Product extends Model
{
    protected $casts = ['images' => 'array', 'cart_items' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function variation_types(): HasMany
    {
        return $this->hasMany(VariationType::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class, 'product_id');
    }

    public function scopeForVendor(Builder $query): Builder
    {
        return $query->where('created_by', auth()->user()->id);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('products.status', ProductStatusEnum::Published);
    }

    public function scopeVendorApproved(Builder $query)
    {
        return $query->join('vendors', 'vendors.user_id', '=', 'products.created_by')->where('vendors.status', VendorStatusEnum::Approved->value);
    }

    public function scopeForWebsite(Builder $query): Builder
    {
        return $query->published()->vendorApproved();
    }

    public function getPriceFromOptions($option_ids = [])
    {
        $option_ids = array_values($option_ids);

        sort($option_ids);

        foreach ($this->variations as $variation) {
            $var = $variation->variation_type_option_ids;
            sort($var);

            if ($option_ids == $var) {
                return $variation->price !== null ? $variation->price : $this->price;
            }
        }

        return $this->price;
    }

    public function getImageForOptions($option_ids = null): array
    {
        if ($option_ids) {
            $option_ids = array_values($option_ids);

            sort($option_ids);

            $options = VariationTypeOption::whereIn('id', $option_ids)->get();

            foreach ($options as $option) {
                $image = $option->images;
                if ($image) {
                    return $image;
                }
            }
        }

        return $this->images;
    }
}
