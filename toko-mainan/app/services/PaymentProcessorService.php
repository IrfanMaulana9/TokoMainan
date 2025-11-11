<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Log;

class PaymentProcessorService
{
    /**
     * Process payment for different methods
     */
    public static function processPayment($transaction, $paymentMethod, $paymentSubmethod = null)
    {
        try {
            switch ($paymentMethod) {
                case 'card':
                    return self::processCardPayment($transaction);
                case 'ewallet':
                    return self::processEwalletPayment($transaction, $paymentSubmethod);
                case 'bank_transfer':
                    return self::processBankTransferPayment($transaction, $paymentSubmethod);
                case 'installment':
                    return self::processInstallmentPayment($transaction, $paymentSubmethod);
                default:
                    return ['success' => false, 'error' => 'Metode pembayaran tidak dikenali'];
            }
        } catch (\Exception $e) {
            Log::error('Payment Processing Error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Gagal memproses pembayaran'];
        }
    }

    /**
     * Process card payment (already verified by Stripe)
     */
    private static function processCardPayment($transaction)
    {
        try {
            // Card payment is already verified by Stripe
            // Just update transaction status
            $transaction->update([
                'payment_status' => 'completed',
                'paid_at' => now(),
            ]);

            Log::info('Card payment processed for transaction: ' . $transaction->id);

            return [
                'success' => true,
                'message' => 'Pembayaran kartu berhasil diproses',
                'status' => 'completed',
            ];
        } catch (\Exception $e) {
            Log::error('Card Payment Processing Error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Gagal memproses pembayaran kartu'];
        }
    }

    /**
     * Process e-wallet payment
     */
    private static function processEwalletPayment($transaction, $submethod)
    {
        try {
            $ewalletDetails = self::getEwalletDetails($submethod);

            $transaction->update([
                'payment_status' => 'pending',
                'payment_details' => "E-Wallet {$ewalletDetails['name']} - Menunggu konfirmasi pembayaran",
            ]);

            Log::info("E-wallet payment ({$submethod}) initiated for transaction: " . $transaction->id);

            return [
                'success' => true,
                'message' => "Pembayaran {$ewalletDetails['name']} sedang diproses",
                'status' => 'pending',
                'instructions' => $ewalletDetails['instructions'],
            ];
        } catch (\Exception $e) {
            Log::error('E-wallet Payment Processing Error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Gagal memproses pembayaran e-wallet'];
        }
    }

    /**
     * Process bank transfer payment
     */
    private static function processBankTransferPayment($transaction, $submethod)
    {
        try {
            $bankDetails = self::getBankDetails($submethod);

            $transaction->update([
                'payment_status' => 'pending',
                'payment_details' => "Transfer Bank {$bankDetails['name']} - Menunggu konfirmasi transfer",
            ]);

            Log::info("Bank transfer ({$submethod}) initiated for transaction: " . $transaction->id);

            return [
                'success' => true,
                'message' => "Silakan transfer ke rekening {$bankDetails['name']}",
                'status' => 'pending',
                'bank_details' => $bankDetails,
            ];
        } catch (\Exception $e) {
            Log::error('Bank Transfer Processing Error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Gagal memproses transfer bank'];
        }
    }

    /**
     * Process installment payment
     */
    private static function processInstallmentPayment($transaction, $submethod)
    {
        try {
            $tenor = str_replace('installment_', '', $submethod);
            $monthlyAmount = $transaction->total_harga / $tenor;

            $transaction->update([
                'payment_status' => 'pending',
                'payment_details' => "Cicilan {$tenor} Bulan 0% - Rp " . number_format($monthlyAmount, 0, ',', '.') . " per bulan",
            ]);

            Log::info("Installment payment ({$tenor} months) initiated for transaction: " . $transaction->id);

            return [
                'success' => true,
                'message' => "Cicilan {$tenor} bulan telah disetujui",
                'status' => 'pending',
                'tenor' => $tenor,
                'monthly_amount' => $monthlyAmount,
            ];
        } catch (\Exception $e) {
            Log::error('Installment Processing Error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Gagal memproses cicilan'];
        }
    }

    /**
     * Get e-wallet details
     */
    private static function getEwalletDetails($method)
    {
        $ewallets = [
            'gopay' => [
                'name' => 'GoPay',
                'instructions' => 'Buka aplikasi GoPay Anda dan lakukan pembayaran sesuai dengan nominal yang tertera.',
            ],
            'dana' => [
                'name' => 'Dana',
                'instructions' => 'Buka aplikasi Dana Anda dan lakukan pembayaran sesuai dengan nominal yang tertera.',
            ],
            'ovo' => [
                'name' => 'OVO',
                'instructions' => 'Buka aplikasi OVO Anda dan lakukan pembayaran sesuai dengan nominal yang tertera.',
            ],
            'shopeepay' => [
                'name' => 'ShopeePay',
                'instructions' => 'Buka aplikasi Shopee Anda dan lakukan pembayaran sesuai dengan nominal yang tertera.',
            ],
            'linkaja' => [
                'name' => 'LinkAja',
                'instructions' => 'Buka aplikasi LinkAja Anda dan lakukan pembayaran sesuai dengan nominal yang tertera.',
            ],
            'gcash' => [
                'name' => 'GCash',
                'instructions' => 'Buka aplikasi GCash Anda dan lakukan pembayaran sesuai dengan nominal yang tertera.',
            ],
        ];

        return $ewallets[$method] ?? ['name' => 'E-Wallet', 'instructions' => 'Lakukan pembayaran melalui e-wallet Anda.'];
    }

    /**
     * Get bank details
     */
    private static function getBankDetails($method)
    {
        $banks = [
            'bca' => [
                'name' => 'BCA',
                'code' => '014',
                'account' => '1234567890', // Replace with actual account
                'account_name' => 'Toko Mainan',
            ],
            'mandiri' => [
                'name' => 'Mandiri',
                'code' => '008',
                'account' => '1234567890',
                'account_name' => 'Toko Mainan',
            ],
            'bni' => [
                'name' => 'BNI',
                'code' => '009',
                'account' => '1234567890',
                'account_name' => 'Toko Mainan',
            ],
            'cimb' => [
                'name' => 'CIMB Niaga',
                'code' => '022',
                'account' => '1234567890',
                'account_name' => 'Toko Mainan',
            ],
            'permata' => [
                'name' => 'Permata',
                'code' => '013',
                'account' => '1234567890',
                'account_name' => 'Toko Mainan',
            ],
            'bri' => [
                'name' => 'BRI',
                'code' => '002',
                'account' => '1234567890',
                'account_name' => 'Toko Mainan',
            ],
        ];

        return $banks[$method] ?? ['name' => 'Bank', 'code' => '000', 'account' => '0000000000', 'account_name' => 'Toko Mainan'];
    }

    /**
     * Verify payment status
     */
    public static function verifyPaymentStatus($transaction)
    {
        try {
            $paymentMethod = $transaction->payment_method;

            switch ($paymentMethod) {
                case 'card':
                    // Card payments are already verified
                    return ['verified' => true, 'status' => $transaction->payment_status];
                case 'ewallet':
                case 'bank_transfer':
                case 'installment':
                    // These require manual verification or webhook
                    return ['verified' => false, 'status' => $transaction->payment_status];
                default:
                    return ['verified' => false, 'status' => 'unknown'];
            }
        } catch (\Exception $e) {
            Log::error('Payment Verification Error: ' . $e->getMessage());
            return ['verified' => false, 'status' => 'error'];
        }
    }
}
