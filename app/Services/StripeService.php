<?php

namespace App\Services;

use App\Models\Order;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\StripeClient;

class StripeService
{
    protected StripeClient $client;

    public function __construct()
    {
        $this->client = new StripeClient(config('services.stripe.secret'));
    }

    /**
     * Crea un PaymentIntent en Stripe para una orden.
     *
     * @throws ApiErrorException
     */
    public function createPaymentIntent(Order $order): PaymentIntent
    {
        return $this->client->paymentIntents->create([
            'amount' => $this->toMinorUnits((float) $order->total),
            'currency' => config('services.stripe.currency', 'usd'),
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'user_id' => $order->user_id,
            ],
            'automatic_payment_methods' => ['enabled' => true],
        ]);
    }

    /**
     * Confirma un PaymentIntent existente con un método de pago (token/paymentMethod de prueba).
     *
     * @throws ApiErrorException
     */
    public function confirmPaymentIntent(string $paymentIntentId, string $paymentMethod): PaymentIntent
    {
        return $this->client->paymentIntents->confirm($paymentIntentId, [
            'payment_method' => $paymentMethod,
        ]);
    }

    /**
     * Recupera el estado actual de un PaymentIntent.
     *
     * @throws ApiErrorException
     */
    public function retrievePaymentIntent(string $paymentIntentId): PaymentIntent
    {
        return $this->client->paymentIntents->retrieve($paymentIntentId);
    }

    /**
     * Convierte un monto decimal (ej. 45.99) a la unidad mínima que espera Stripe (centavos).
     */
    protected function toMinorUnits(float $amount): int
    {
        return (int) round($amount * 100);
    }
}
