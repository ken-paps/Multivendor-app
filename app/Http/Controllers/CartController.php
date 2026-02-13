<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(CartService $cart_service)
    {
        return Inertia::render('Cart/Index', [
            'view_cart_items' => $cart_service->getCartItemsGrouped()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Product $product, CartService $cart_service)
    {
        request()->mergeIfMissing(['quantity' => 1]);

        $data = request()->validate([
            'option_ids' => ['nullable', 'array'],
            'quantity' => ['required', 'integer', 'min:1']
        ]);

        $cart_service->addItemToCart($product, $data['quantity'], $data['option_ids'] ?: []);

        return back()->with('success', 'Product added to cart successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Product $product, CartService $cart_service)
    {
        request()->validate(['quantity' => ['integer', 'min:1']]);

        $option_ids = request()->input('option_ids') ?: [];
        $quantity = request()->input('quantity');

        $cart_service->updateItemQuantity($product->id, $quantity, $option_ids);

        return back()->with('success', 'Quantity was updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product, CartService $cart_service)
    {
        $option_ids = request()->input('option_ids');

        $cart_service->removeItemFromCart($product->id, $option_ids);

        return back()->with('success', 'Product was removed from cart.');
    }

    public function checkout(CartService $cart_service)
    {
        Stripe::setApiKey(config('app.stripe_secret'));

        $vendor_id = request()->input('vendor_id');
        $all_cart_items = $cart_service->getCartItemsGrouped();

        DB::beginTransaction();

        try {
            $checkout_cart_items = $all_cart_items;

            if ($vendor_id) {
                $checkout_cart_items = [$all_cart_items[$vendor_id]];
            }

            $orders = [];
            $line_items = [];

            foreach ($checkout_cart_items as $item) {
                $user = $item['user'];
                $cart_items = $item['items'];

                $order = Order::create([
                    'stripe_session_id' => null,
                    'user_id' => request()->user()->id,
                    'vendor_user_id' => $user['id'],
                    'total_price' => $item['totalPrice'],
                    'status' => OrderStatusEnum::Draft->value
                ]);

                $orders[] = $order;

                foreach ($cart_items as $cart_item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cart_item['product_id'],
                        'quantity' => $cart_item['quantity'],
                        'price' => $cart_item['price'],
                        'variation_type_option_ids' => $cart_item['option_ids']
                    ]);

                    $description = collect($cart_item['options'])
                        ->map(function ($item) {
                            return "{$item['type']['name']} : {$item['name']}";
                        })->implode(', ');

                    $line_item = [
                        'price_data' => [
                            'currency' => config('app.currency'),
                            'product_data' => [
                                'name' => $cart_item['title'],
                                'images' => [$cart_item['images']]
                            ],
                            'unit_amount' => $cart_item['price'] * 100
                        ],
                        'quantity' => $cart_item['quantity']
                    ];

                    if ($description) {
                        $line_item['price_data']['product_data']['description'] = $description;
                    }

                    $line_items[] = $line_item;
                }
            }

            $session = Session::create([
                'customer_email' => request()->user()->email,
                'line_items' => $line_items,
                'mode' => 'payment',
                'success_url' => route('stripe.success', []) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe.cancel', [])
            ]);

            foreach ($orders as $order) {
                $order->stripe_session_id = $session->id;
                $order->save();
            }

            DB::commit();

            return redirect($session->url);
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();

            return back()->with('error', $e->getMessage() ?: 'An unexpected error occured.');
        }
    }
}
