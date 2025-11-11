<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class WebhookController extends Controller
{
    /**
     * Handle Stripe webhook
     */
    public function handleStripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $endpoint_secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sig_header,
                $endpoint_secret
            );
        } catch (\UnexpectedValueException $e) {
            Log::error('Invalid Stripe webhook payload: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Invalid Stripe webhook signature: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle the event
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;
            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;
            case 'charge.refunded':
                $this->handleChargeRefunded($event->data->object);
                break;
            default:
                Log::info('Received unknown Stripe event type: ' . $event->type);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Handle payment intent succeeded
     */
    private function handlePaymentIntentSucceeded($paymentIntent)
    {
        try {
            $transaction = Transaction::where('stripe_payment_intent_id', $paymentIntent->id)->first();

            if ($transaction) {
                $transaction->update([
                    'payment_status' => 'completed',
                    'paid_at' => now(),
                ]);

                Log::info('Payment intent succeeded for transaction: ' . $transaction->id);
            }
        } catch (\Exception $e) {
            Log::error('Error handling payment intent succeeded: ' . $e->getMessage());
        }
    }

    /**
     * Handle payment intent failed
     */
    private function handlePaymentIntentFailed($paymentIntent)
    {
        try {
            $transaction = Transaction::where('stripe_payment_intent_id', $paymentIntent->id)->first();

            if ($transaction) {
                $transaction->update([
                    'payment_status' => 'failed',
                ]);

                Log::warning('Payment intent failed for transaction: ' . $transaction->id);
            }
        } catch (\Exception $e) {
            Log::error('Error handling payment intent failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle charge refunded
     */
    private function handleChargeRefunded($charge)
    {
        try {
            $transaction = Transaction::where('stripe_payment_intent_id', $charge->payment_intent)->first();

            if ($transaction) {
                $transaction->update([
                    'payment_status' => 'refunded',
                ]);

                Log::info('Charge refunded for transaction: ' . $transaction->id);
            }
        } catch (\Exception $e) {
            Log::error('Error handling charge refunded: ' . $e->getMessage());
        }
    }
}
