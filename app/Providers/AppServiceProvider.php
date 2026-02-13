<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\VariationTypeOption;
use App\Services\CartService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CartService::class, function (){
            return new CartService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Product::updating(function ($product) {
            $old_images = $product->getOriginal('images');
            $new_images = $product->images;

            if (is_array($old_images) && is_array($new_images)) {
                $images_to_delete = array_diff($old_images, $new_images);

                foreach ($images_to_delete as $image_path) {
                    if (Storage::disk('public')->exists($image_path)) {
                        Storage::disk('public')->delete($image_path);
                    }
                }
            }
        });

        VariationTypeOption::updating(function ($variation_type) {
            $old_images = $variation_type->getOriginal('images');
            $new_images = $variation_type->images;

            if (is_array($old_images) && is_array($new_images)) {
                $images_to_delete = array_diff($old_images, $new_images);

                foreach ($images_to_delete as $image_path) {
                    if (Storage::disk('public')->exists($image_path)) {
                        Storage::disk('public')->delete($image_path);
                    }
                }
            }
        });

        Vite::prefetch(concurrency: 3);
    }
}
