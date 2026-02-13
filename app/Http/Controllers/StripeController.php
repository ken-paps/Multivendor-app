<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatusEnum;
use App\Http\Resources\OrderViewResource;
use App\Mail\CheckoutCompleted;
use App\Mail\NewOrderMail;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Stripe\Exception\SignatureVerificationException;
use Stripe\StripeClient;
use Stripe\Webhook;

class StripeController extends Controller
{
    public function success()
    {
        $session_id = request()->get('session_id');

        $orders = Order::where('stripe_session_id', $session_id)->get();

        if ($orders->count() === 0) {
            abort(404);
        }

        foreach ($orders as $order) {
            if ($order->user_id !== auth()->user()->id) {
                abort(403);
            }

            return Inertia::render('Stripe/Success', [
                'orders' => OrderViewResource::collection($orders)->collection->toArray()
            ]);
        }
    }

    public function cancel()
    {
        // 
    }

    public function webhook()
    {
        $stripe = new StripeClient('app.stripe_secret');

        $webhook_secret = config('app.stripe_webhook_secret');

        $payload = request()->getContent();
        $signature_header = request()->header('Stripe-Signature');
        $event = null;

        try {
            $event = Webhook::constructEvent($payload, $signature_header, $webhook_secret);
        } catch (\UnexpectedValueException $e) {
            Log::error($e);
            return response('Invalid payload', 400);
        } catch (SignatureVerificationException $e) {
            Log::error($e);
            return response('Invalid payload', 400);
        }

        switch ($event->type) {
            case 'charge.updated':
                $charge = $event->data->object;
                $transaction_id = $charge['balance_transaction'];
                $payment_intent = $charge['payment_intent'];
                $balance_transaction = $stripe->balanceTransactions->retrieve($transaction_id);

                $orders = Order::where('payment_intent', $payment_intent)->get();

                $total_amount = $balance_transaction['amount'];
                $stripe_fee = 0;

                foreach ($balance_transaction['fee_details'] as $fee_detail) {
                    if ($fee_detail['type'] === 'stripe_fee') {
                        $stripe_fee = $fee_detail['amount'];
                    }
                }

                $platform_fee_percent = config('app.platform_fee_pct');

                foreach ($orders as $order) {
                    $vendor_share = $order->total_price / $total_amount;

                    $order->online_payment_commission = $vendor_share * $stripe_fee;
                    $order->website_commission = ($order->total_price - $order->online_payment_commission) / 100 * $platform_fee_percent;
                    $order->vendor_subtotal = $order->total_price - $order->online_payment_commission - $order->website_commission;

                    $order->save();

                    Mail::to($order->vendor_user)->send(new NewOrderMail($order));
                }

                Mail::to($orders[0]->user)->send(new CheckoutCompleted($orders));

            case 'checkout.session.completed':
                $session = $event->data->object;
                $pi = $session['payment_intent'];

                $orders = Order::query()->with(['order_items'])->where(['stripe_session_id' => $session['id']])->get();

                $products_to_delete_from_cart = [];

                foreach ($orders as $order) {
                    $order->payment_intent = $pi;
                    $order->status = OrderStatusEnum::Paid;
                    $order->save();

                    $products_to_delete_from_cart = [
                        ...$products_to_delete_from_cart,
                        ...$order->order_items->map(fn($item) => $item->product_id)->toArray()
                    ];

                    foreach ($order->order_items as $order_item) {
                        $options = $order_item->variation_type_option_ids;
                        $product = $order_item->product;

                        if ($options) {
                            sort($options);
                            $variation = $product->variations->where('variation_type_option_ids', $options)->first();

                            if ($variation && $variation->quantity != null) {
                                $variation->quantity -= $order_item->quantity;
                                $variation->save();
                            }
                        } else if ($product->quantity != null) {
                            $product->quantity -= $order_item->quantity;
                            $product->save();
                        }
                    }
                }

                CartItem::query()
                    ->where('user_id', $order->user_id)
                    ->whereIn('product_id', $products_to_delete_from_cart)
                    ->delete();

            default:
                echo 'Received unknown event type ' . $event->type;
        }

        return response('', 200);
    }
}
