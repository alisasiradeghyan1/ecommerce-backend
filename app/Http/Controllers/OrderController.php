<?php

namespace App\Http\Controllers;

use App\Models\Order\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Stripe\Webhook;

class OrderController extends Controller
{
    public function orderStatus(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $sessionId = $request->query('session_id');

        $session = \Stripe\Checkout\Session::retrieve($sessionId);

        $orderId = $session->metadata->order_id ?? null;

        $order = Order::find($orderId);

        return response()->json([
            'status' => $order?->status ?? 'pending',
            'order' => $order
        ]);
    }

    public function checkout()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        if (auth()->check()) {
            $userId = auth()->id();
        } else {
            $userId = null;
        }

        $order = Order::create([
            'status' => 'pending',
            'total_amount' => 2000,
            'currency' => 'usd',
            'user_id' => $userId,
        ]);

        $order->items()->create([
            'product_id' => 1,
            'product_name' => 'Test Product',
            'price' => 2000,
            'quantity' => 1,
        ]);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',

            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Test Product',
                        ],
                        'unit_amount' => 2000,
                    ],
                    'quantity' => 1,
                ]
            ],
            'metadata' => [
                'order_id' => $order->id,
            ],

            'success_url' => 'http://localhost:5173/success?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => 'http://localhost:5173/cancel?session_id={CHECKOUT_SESSION_ID}',
        ]);

        return response()->json([
            'url' => $session->url
        ]);
    }

    public function handleWebhook(Request $request)
    {

        $payload = $request->getContent();
        $sig = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sig,
                config('services.stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;

            $orderId = $session->metadata->order_id ?? null;
            Log::info('Order lookup', [
                'order_id' => $orderId,
            ]);
            if ($orderId) {
                $order = Order::find($orderId);

                if ($order && $order->status !== 'paid') {
                    $order->update([
                        'status' => 'paid',
                        'stripe_session_id' => $session->id,
                        'stripe_payment_intent' => $session->payment_intent,
                    ]);
                }

            }
        }

        return response()->json(['status' => 'ok']);
    }
}
