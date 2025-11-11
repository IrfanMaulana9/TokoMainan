<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create payment intent for cart checkout
     */
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat_pembeli' => 'required|string',
            'payment_method' => 'required|in:card,ewallet,bank_transfer,installment',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('mainan')
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Keranjang kosong'], 400);
        }

        $total = $cartItems->sum(function ($item) {
            return $item->mainan->harga * $item->jumlah;
        });

        try {
            if ($request->payment_method === 'card') {
                $paymentIntent = PaymentIntent::create([
                    'amount' => (int)($total * 100), // Convert to cents
                    'currency' => 'idr',
                    'metadata' => [
                        'user_id' => Auth::id(),
                        'nama_pembeli' => $request->nama_pembeli,
                        'alamat_pembeli' => $request->alamat_pembeli,
                        'payment_method' => $request->payment_method,
                    ],
                ]);

                return response()->json([
                    'success' => true,
                    'clientSecret' => $paymentIntent->client_secret,
                    'paymentIntentId' => $paymentIntent->id,
                    'total' => $total,
                ]);
            } else {
                // For other payment methods, return success without Stripe
                return response()->json([
                    'success' => true,
                    'total' => $total,
                    'payment_method' => $request->payment_method,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Payment Intent Error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal membuat payment intent: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Confirm payment and create transactions
     */
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat_pembeli' => 'required|string',
            'payment_method' => 'required|in:card,ewallet,bank_transfer,installment',
        ]);

        try {
            $cartItems = Cart::where('user_id', Auth::id())
                ->with('mainan')
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json(['error' => 'Keranjang kosong'], 400);
            }

            $total = $cartItems->sum(function ($item) {
                return $item->mainan->harga * $item->jumlah;
            });

            $paymentIntentId = null;
            $paymentStatus = 'pending';
            $paymentDetails = null;

            if ($request->payment_method === 'card') {
                if (!$request->has('payment_intent_id')) {
                    return response()->json(['error' => 'Payment intent ID tidak ditemukan'], 400);
                }

                $paymentIntentId = $request->payment_intent_id;

                try {
                    $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

                    if ($paymentIntent->status !== 'succeeded') {
                        return response()->json(['error' => 'Pembayaran belum berhasil. Status: ' . $paymentIntent->status], 400);
                    }

                    $paymentStatus = 'completed';
                } catch (\Exception $e) {
                    \Log::error('Payment Verification Error: ' . $e->getMessage());
                    return response()->json(['error' => 'Gagal memverifikasi pembayaran: ' . $e->getMessage()], 400);
                }
            } elseif ($request->payment_method === 'ewallet') {
                $paymentDetails = 'E-Wallet Payment - Pending Confirmation';
                $paymentStatus = 'pending';
            } elseif ($request->payment_method === 'bank_transfer') {
                $paymentDetails = 'Bank Transfer - Menunggu konfirmasi transfer';
                $paymentStatus = 'pending';
            } elseif ($request->payment_method === 'installment') {
                $paymentDetails = 'Cicilan 0% - Menunggu persetujuan';
                $paymentStatus = 'pending';
            }

            $lastTransaction = null;

            // Process each cart item
            foreach ($cartItems as $cartItem) {
                $mainan = $cartItem->mainan;

                // Check stock
                if ($mainan->stok < $cartItem->jumlah) {
                    return response()->json(['error' => "Stok {$mainan->nama} tidak mencukupi!"], 400);
                }

                // Reduce stock
                $mainan->stok -= $cartItem->jumlah;
                $mainan->save();

                // Create transaction
                $lastTransaction = Transaction::create([
                    'mainan_id' => $mainan->id,
                    'nama_pembeli' => $request->nama_pembeli,
                    'alamat_pembeli' => $request->alamat_pembeli,
                    'jumlah' => $cartItem->jumlah,
                    'total_harga' => $mainan->harga * $cartItem->jumlah,
                    'stripe_payment_intent_id' => $paymentIntentId,
                    'payment_status' => $paymentStatus,
                    'payment_method' => $request->payment_method,
                    'payment_details' => $paymentDetails,
                    'paid_at' => $paymentStatus === 'completed' ? now() : null,
                ]);
            }

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil!',
                'redirect' => route('payment.success', $lastTransaction->id)
            ]);
        } catch (\Exception $e) {
            \Log::error('Confirm Payment Error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal memproses pembayaran: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show payment success page
     */
    public function success(Transaction $transaction)
    {
        $currentUser = Auth::user();

        // Verify that the transaction belongs to the current user
        if (!$currentUser || $transaction->nama_pembeli !== $currentUser->name) {
            abort(403);
        }

        return view('public.payment-success', compact('transaction'));
    }
}
