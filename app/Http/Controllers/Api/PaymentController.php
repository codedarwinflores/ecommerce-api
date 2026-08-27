<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Models\Payment;
use App\Services\StripeService;
use Illuminate\Support\Facades\Auth;
use Stripe\Exception\ApiErrorException;

class PaymentController extends Controller
{
    public function __construct(protected StripeService $stripeService)
    {
    }

    /**
     * @OA\Post(
     *     path="/orders/{id}/pay/intent",
     *     tags={"Pagos"},
     *     summary="Crear un PaymentIntent de Stripe para una orden pendiente",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=201,
     *         description="PaymentIntent creado; usar client_secret en el frontend con Stripe.js",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="payment", ref="#/components/schemas/Payment"),
     *                 @OA\Property(property="client_secret", type="string", example="pi_3Nk8..._secret_...")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=403, description="No autorizado", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=409, description="La orden ya fue pagada o no está pendiente", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=502, description="Error al comunicarse con Stripe", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function createIntent(Order $order)
    {
        if ($order->user_id !== Auth::guard('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No tiene permisos para pagar esta orden.',
            ], 403);
        }

        if ($order->status !== Order::STATUS_PENDING) {
            return response()->json([
                'success' => false,
                'message' => 'Esta orden no está pendiente de pago.',
            ], 409);
        }

        try {
            $intent = $this->stripeService->createPaymentIntent($order);

            $payment = Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'stripe_payment_intent_id' => $intent->id,
                    'amount' => $order->total,
                    'currency' => config('services.stripe.currency', 'usd'),
                    'status' => $intent->status,
                    'raw_response' => $intent->toArray(),
                ]
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'payment' => new PaymentResource($payment),
                    'client_secret' => $intent->client_secret,
                ],
            ], 201);
        } catch (ApiErrorException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al comunicarse con Stripe: '.$e->getMessage(),
            ], 502);
        }
    }

    /**
     * @OA\Post(
     *     path="/orders/{id}/pay/confirm",
     *     tags={"Pagos"},
     *     summary="Confirmar el pago de una orden con un método de pago de Stripe",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"payment_method"},
     *             @OA\Property(property="payment_method", type="string", example="pm_card_visa", description="ID de método de pago de prueba de Stripe")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Pago procesado, se actualiza el estado de la orden"),
     *     @OA\Response(response=403, description="No autorizado", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=404, description="No existe un PaymentIntent para esta orden", @OA\JsonContent(ref="#/components/schemas/ErrorResponse")),
     *     @OA\Response(response=502, description="Error al comunicarse con Stripe", @OA\JsonContent(ref="#/components/schemas/ErrorResponse"))
     * )
     */
    public function confirm(ConfirmPaymentRequest $request, Order $order)
    {
        if ($order->user_id !== Auth::guard('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'No tiene permisos para pagar esta orden.',
            ], 403);
        }

        $payment = $order->payment;

        if (! $payment) {
            return response()->json([
                'success' => false,
                'message' => 'Debe crear un PaymentIntent antes de confirmar el pago.',
            ], 404);
        }

        try {
            $intent = $this->stripeService->confirmPaymentIntent(
                $payment->stripe_payment_intent_id,
                $request->payment_method
            );

            $payment->update([
                'status' => $intent->status,
                'stripe_charge_id' => $intent->latest_charge,
                'raw_response' => $intent->toArray(),
            ]);

            if ($intent->status === 'succeeded') {
                $order->update(['status' => Order::STATUS_PAID]);
            } elseif (in_array($intent->status, ['canceled'], true)) {
                $order->update(['status' => Order::STATUS_CANCELLED]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Pago procesado. Estado: '.$intent->status,
                'data' => [
                    'order_status' => $order->fresh()->status,
                    'payment' => new PaymentResource($payment->fresh()),
                ],
            ]);
        } catch (ApiErrorException $e) {
            $order->update(['status' => Order::STATUS_FAILED]);
            $payment->update(['status' => Payment::STATUS_FAILED]);

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el pago con Stripe: '.$e->getMessage(),
            ], 502);
        }
    }
}
