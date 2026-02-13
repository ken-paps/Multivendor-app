<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\VariationType;
use App\Models\VariationTypeOption;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartService
{
    private ?array $cached_cart_items = null;

    protected const COOKIE_NAME = 'cart_items';

    protected const COOKIE_LIFETIME = 60 * 24 * 365;

    public function addItemToCart(Product $product, $quantity = 1, $option_ids = null)
    {
        if ($option_ids === null) {
            $option_ids = $product->variation_types
                ->mapWithKeys(fn(VariationType $type) => [$type->id => $type->options[0]?->id])->toArray();
        }

        $price = $product->getPriceFromOptions($option_ids);

        if (Auth::check()) {
            $this->saveItemToDb($product->id, $quantity, $price, $option_ids);
        } else {
            $this->saveItemToCookies($product->id, $quantity, $price, $option_ids);
        }
    }

    public function updateItemQuantity($product_id, $quantity, $option_ids = null)
    {
        if (Auth::check()) {
            $this->updateItemQuantityInDb($product_id, $quantity, $option_ids);
        } else {
            $this->updateItemQuantityInCookies($product_id, $quantity, $option_ids);
        }
    }

    public function removeItemFromCart($product_id, $option_ids = null)
    {
        if (Auth::check()) {
            $this->removeItemsFromDb($product_id, $option_ids);
        } else {
            $this->removeItemFromCookies($product_id, $option_ids);
        }
    }

    public function getCartItems(): array
    {
        try {
            if ($this->cached_cart_items === null) {
                if (Auth::check()) {
                    $cart_items = $this->getCartItemsFromDb();
                } else {
                    $cart_items = $this->getCartItemsFromCookies();
                }

                $product_ids = collect($cart_items)->map(fn($item) => $item['product_id']);
                $products = Product::whereIn('id', $product_ids)->with('user.vendor')->forWebsite()->get()->keyBy('id');

                $cart_item_data = [];

                foreach ($cart_items as $key => $cart_item) {
                    $product = data_get($products, $cart_item['product_id']);

                    if (!$product) continue;

                    $option_info = [];
                    $options = VariationTypeOption::with('variation_type')->whereIn('id', $cart_item['option_ids'])->get()->keyBy('id');
                    $image = null;

                    foreach ($cart_item['option_ids'] as $option_id) {
                        $option = data_get($options, $option_id);

                        if (!$image) {
                            $image = $option->images[0];
                        }

                        $option_info[] = [
                            'id' => $option_id,
                            'name' => $option->name,
                            'type' => [
                                'id' => $option->variation_type->id,
                                'name' => $option->variation_type->name
                            ]

                        ];
                    }

                    $cart_item_data[] = [
                        'id' => $cart_item['id'],
                        'product_id' => $product->id,
                        'title' => $product->title,
                        'slug' => $product->slug,
                        'price' => $cart_item['price'],
                        'quantity' => $cart_item['quantity'],
                        'option_ids' => $cart_item['option_ids'],
                        'options' => $option_info,
                        'images' => $image ?: $product->images[0],
                        'user' => [
                            'id' => $product->created_by,
                            'store_name' => $product->user->vendor->store_name,
                        ]
                    ];
                }

                $this->cached_cart_items = $cart_item_data;
            }

            return $this->cached_cart_items;
        } catch (\Exception $e) {
            Log::error($e->getMessage() . PHP_EOL . $e->getTraceAsString());
        }

        return [];
    }

    public function getTotalQuantity(): int
    {
        $total_qty = 0;

        foreach ($this->getCartItems() as $item) {
            $total_qty += $item['quantity'];
        }

        return $total_qty;
    }

    public function getTotalPrice(): float
    {
        $total_price = 0;

        foreach ($this->getCartItems() as $item) {
            $total_price += $item['quantity'] * $item['price'];
        }

        return $total_price;
    }

    protected function updateItemQuantityInDb($product_id, $quantity, $option_ids)
    {
        $cart_item = CartItem::where('user_id', auth()->user()->id)->where('product_id', $product_id)->where('variation_type_option_ids', json_encode($option_ids))->first();

        if ($cart_item) {
            $cart_item->update(['quantity' => $quantity]);
        }
    }

    protected function updateItemQuantityInCookies($product_id, $quantity, $option_ids)
    {
        $cart_items = $this->getCartItemsFromCookies();

        ksort($option_ids);

        $item_key = $product_id . '_' . json_encode($option_ids);

        if (isset($cart_items[$item_key])) {
            $cart_items[$item_key]['quantity'] = $quantity;
        }

        Cookie::queue(self::COOKIE_NAME, json_encode($cart_items), self::COOKIE_LIFETIME);
    }

    protected function saveItemToDb($product_id, $quantity, $price, $option_ids)
    {
        ksort($option_ids);

        $cart_item = CartItem::where('user_id', auth()->user()->id)->where('product_id', $product_id)->where('variation_type_option_ids', json_encode($option_ids))->first();

        if ($cart_item) {
            $cart_item->update(['quantity' => DB::raw('quantity + ' . $quantity)]);
        } else {
            CartItem::create([
                'user_id' => auth()->user()->id,
                'product_id' => $product_id,
                'quantity' => $quantity,
                'price' => $price,
                'variation_type_option_ids' => $option_ids
            ]);
        }
    }

    protected function saveItemToCookies($product_id, $quantity, $price, $option_ids)
    {
        $cart_items = $this->getCartItemsFromCookies();

        ksort($option_ids);

        $item_key = $product_id . '_' . json_encode($option_ids);

        if (isset($cart_items[$item_key])) {
            $cart_items[$item_key]['quantity'] += $quantity;
            $cart_items[$item_key]['price'] = $price;
        } else {
            $cart_items[$item_key] = [
                'id' => \Illuminate\Support\Str::uuid(),
                'product_id' => $product_id,
                'quantity' => $quantity,
                'price' => $price,
                'option_ids' => $option_ids
            ];
        }

        Cookie::queue(self::COOKIE_NAME, json_encode($cart_items), self::COOKIE_LIFETIME);
    }

    protected function removeItemsFromDb($product_id, $option_ids)
    {
        ksort($option_ids);

        CartItem::where('user_id', auth()->user()->id)->where('product_id', $product_id)->where('variation_type_option_ids', json_encode($option_ids))->delete();
    }

    protected function removeItemFromCookies($product_id, $option_ids)
    {
        $cart_items = $this->getCartItemsFromCookies();

        ksort($option_ids);

        $cart_key = $product_id . '_' . json_encode($option_ids);

        unset($cart_items[$cart_key]);

        Cookie::queue(self::COOKIE_NAME, json_encode($cart_items), self::COOKIE_LIFETIME);
    }

    protected function getCartItemsFromDb()
    {
        $cart_items = CartItem::where('user_id', auth()->user()->id)->get()
            ->map(function ($cart_item) {
                return [
                    'id' => $cart_item->id,
                    'product_id' => $cart_item->product_id,
                    'quantity' => $cart_item->quantity,
                    'price' => $cart_item->price,
                    'option_ids' => $cart_item->variation_type_option_ids
                ];
            })->toArray();

        return $cart_items;
    }

    protected function getCartItemsFromCookies()
    {
        $cart_items = json_decode(Cookie::get(self::COOKIE_NAME, '[]'), true);

        return $cart_items;
    }

    public function getCartItemsGrouped(): array
    {
        $cart_items = $this->getCartItems();

        return collect($cart_items)
            ->groupBy(fn($item) => $item['user']['id'])
            ->map(fn($items) => [
                'user' => $items->first()['user'],
                'items' => $items->toArray(),
                'totalQty' => $items->sum('quantity'),
                'totalPrice' => $items->sum(fn($item) => $item['price'] * $item['quantity'])
            ])->toArray();
    }

    public function moveCartItemsToDb($user_id)
    {
        $cart_items = $this->getCartItemsFromCookies();

        foreach ($cart_items as $key => $cart_item) {
            $existing_item = CartItem::where('user_id', $user_id)->where('product_id', $cart_item['product_id'])->where('variation_type_option_ids', json_encode($cart_item['option_ids']))->first();

            if ($existing_item) {
                $existing_item->update([
                    'quantity' => $existing_item->quantity + $cart_item['quantity'],
                    'price' => $cart_item['price']
                ]);
            } else {
                CartItem::create([
                    'user_id' => $user_id,
                    'product_id' => $cart_item['product_id'],
                    'quantity' => $cart_item['quantity'],
                    'price' => $cart_item['price'],
                    'variation_type_option_ids' => $cart_item['option_ids'],
                ]);
            }
        }

        Cookie::queue(self::COOKIE_NAME, '', -1);
    }
}
