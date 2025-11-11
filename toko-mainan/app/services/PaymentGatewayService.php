<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PaymentGatewayService
{
    protected $paymentMethods = [
        'card' => [
            'name' => 'Kartu Kredit/Debit',
            'icon' => 'credit-card',
            'description' => 'Visa, Mastercard, atau kartu debit lainnya',
            'color' => 'purple',
            'requires_stripe' => true,
        ],
        'ewallet' => [
            'name' => 'E-Wallet',
            'icon' => 'wallet',
            'description' => 'GoPay, Dana, OVO, ShopeePay, dan lainnya',
            'color' => 'blue',
            'requires_stripe' => false,
            'submethods' => ['gopay', 'dana', 'ovo', 'shopeepay', 'linkaja', 'gcash'],
        ],
        'bank_transfer' => [
            'name' => 'Transfer Bank',
            'icon' => 'building',
            'description' => 'Transfer langsung dari rekening bank Anda',
            'color' => 'green',
            'requires_stripe' => false,
            'submethods' => ['bca', 'mandiri', 'bni', 'cimb', 'permata', 'bri'],
        ],
        'installment' => [
            'name' => 'Cicilan 0%',
            'icon' => 'calendar',
            'description' => 'Cicilan tanpa bunga untuk pembelian tertentu',
            'color' => 'orange',
            'requires_stripe' => false,
            'submethods' => ['installment_3', 'installment_6', 'installment_12'],
        ],
    ];

    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Get all available payment methods
     */
    public function getPaymentMethods()
    {
        return Cache::remember('payment_methods', 3600, function () {
            return $this->paymentMethods;
        });
    }

    /**
     * Get specific payment method details
     */
    public function getPaymentMethod($method)
    {
        return $this->paymentMethods[$method] ?? null;
    }

    /**
     * Validate payment method
     */
    public function validatePaymentMethod($method, $submethod = null)
    {
        if (!isset($this->paymentMethods[$method])) {
            return ['valid' => false, 'error' => 'Metode pembayaran tidak valid'];
        }

        $paymentMethod = $this->paymentMethods[$method];

        if ($submethod && isset($paymentMethod['submethods'])) {
            if (!in_array($submethod, $paymentMethod['submethods'])) {
                return ['valid' => false, 'error' => 'Sub-metode pembayaran tidak valid'];
            }
        }

        return ['valid' => true];
    }

    /**
     * Create payment intent for Stripe with retry logic
     */
    public function createPaymentIntent($amount, $metadata = [])
    {
        try {
            if ($amount <= 0) {
                return ['success' => false, 'error' => 'Jumlah pembayaran tidak valid'];
            }

            $paymentIntent = PaymentIntent::create([
                'amount' => (int)($amount * 100),
                'currency' => 'idr',
                'metadata' => $metadata,
            ]);

            return [
                'success' => true,
                'clientSecret' => $paymentIntent->client_secret,
                'paymentIntentId' => $paymentIntent->id,
            ];
        } catch (\Stripe\Exception\RateLimitException $e) {
            Log::warning('Stripe rate limit: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Terlalu banyak permintaan. Silakan coba lagi.'];
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            Log::error('Stripe invalid request: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Data pembayaran tidak valid'];
        } catch (\Exception $e) {
            Log::error('Stripe Payment Intent Error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Gagal membuat payment intent'];
        }
    }

    /**
     * Verify payment intent status with caching
     */
    public function verifyPaymentIntent($paymentIntentId)
    {
        try {
            $cacheKey = "payment_intent_{$paymentIntentId}";

            $paymentIntent = Cache::remember($cacheKey, 300, function () use ($paymentIntentId) {
                return PaymentIntent::retrieve($paymentIntentId);
            });

            return [
                'success' => true,
                'status' => $paymentIntent->status,
                'amount' => $paymentIntent->amount / 100,
            ];
        } catch (\Exception $e) {
            Log::error('Stripe Verification Error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Gagal memverifikasi pembayaran'];
        }
    }

    /**
     * Get payment status based on method
     */
    public function getPaymentStatus($method, $paymentIntentId = null)
    {
        if ($method === 'card' && $paymentIntentId) {
            $verification = $this->verifyPaymentIntent($paymentIntentId);
            if ($verification['success']) {
                return $verification['status'] === 'succeeded' ? 'completed' : 'pending';
            }
        }

        return 'pending';
    }

    /**
     * Get payment details for display
     */
    public function getPaymentDetails($method, $submethod = null)
    {
        $details = '';

        switch ($method) {
            case 'card':
                $details = 'Pembayaran Kartu Kredit/Debit';
                break;
            case 'ewallet':
                $details = 'E-Wallet: ' . strtoupper($submethod ?? 'Unknown');
                break;
            case 'bank_transfer':
                $details = 'Transfer Bank: ' . strtoupper($submethod ?? 'Unknown');
                break;
            case 'installment':
                $tenor = str_replace('installment_', '', $submethod ?? '3');
                $details = "Cicilan {$tenor} Bulan 0%";
                break;
        }

        return $details;
    }
}
