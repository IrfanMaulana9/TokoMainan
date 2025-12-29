<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Transaction;
use App\Services\PaymentGatewayService;
use App\Services\PaymentProcessorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected $paymentGateway;

    public function __construct(PaymentGatewayService $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    /**
     * Create payment intent for cart checkout
     */
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat_pembeli' => 'required|string|max:1000',
            'payment_method' => 'required|string',
            'payment_submethod' => 'nullable|string',
        ]);

        try {
            $validation = $this->paymentGateway->validatePaymentMethod(
                $request->payment_method,
                $request->payment_submethod
            );

            if (!$validation['valid']) {
                return response()->json(['error' => $validation['error']], 400);
            }

            $cartItems = Cart::where('user_id', Auth::id())
                ->with('mainan:id,nama,harga,stok')
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json(['error' => 'Keranjang kosong'], 400);
            }

            $total = $cartItems->sum(function ($item) {
                return $item->mainan->harga * $item->jumlah;
            });

            if ($request->payment_method === 'card') {
                $result = $this->paymentGateway->createPaymentIntent($total, [
                    'user_id' => Auth::id(),
                    'nama_pembeli' => $request->nama_pembeli,
                    'alamat_pembeli' => $request->alamat_pembeli,
                    'payment_method' => $request->payment_method,
                ]);

                if (!$result['success']) {
                    return response()->json(['error' => $result['error']], 500);
                }

                return response()->json([
                    'success' => true,
                    'clientSecret' => $result['clientSecret'],
                    'paymentIntentId' => $result['paymentIntentId'],
                    'total' => $total,
                ]);
            }

            return response()->json([
                'success' => true,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_submethod' => $request->payment_submethod,
            ]);
        } catch (\Exception $e) {
            Log::error('Create Payment Intent Error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal membuat payment intent'], 500);
        }
    }

    /**
     * Confirm payment and create transactions
     */
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat_pembeli' => 'required|string|max:1000',
            'payment_method' => 'required|string',
            'payment_submethod' => 'nullable|string',
            'payment_intent_id' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            try {
                $validation = $this->paymentGateway->validatePaymentMethod(
                    $request->payment_method,
                    $request->payment_submethod
                );

                if (!$validation['valid']) {
                    return response()->json(['error' => $validation['error']], 400);
                }

                $cartItems = Cart::where('user_id', Auth::id())
                    ->with('mainan:id,nama,harga,stok')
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

                    $verification = $this->paymentGateway->verifyPaymentIntent($request->payment_intent_id);

                    if (!$verification['success']) {
                        return response()->json(['error' => $verification['error']], 400);
                    }

                    if ($verification['status'] !== 'succeeded') {
                        return response()->json([
                            'error' => 'Pembayaran belum berhasil. Status: ' . $verification['status']
                        ], 400);
                    }

                    $paymentIntentId = $request->payment_intent_id;
                    $paymentStatus = 'completed';
                } else {
                    $paymentDetails = $this->paymentGateway->getPaymentDetails(
                        $request->payment_method,
                        $request->payment_submethod
                    );
                    $paymentStatus = 'pending';
                }

                $lastTransaction = null;

                foreach ($cartItems as $cartItem) {
                    $mainan = $cartItem->mainan;

                    if ($mainan->stok < $cartItem->jumlah) {
                        throw new \Exception("Stok {$mainan->nama} tidak mencukupi!");
                    }

                    $mainan->decrement('stok', $cartItem->jumlah);

                    $lastTransaction = Transaction::create([
                        'user_id' => Auth::id(),
                        'mainan_id' => $mainan->id,
                        'nama_pembeli' => $request->nama_pembeli,
                        'alamat_pembeli' => $request->alamat_pembeli,
                        'jumlah' => $cartItem->jumlah,
                        'total_harga' => $mainan->harga * $cartItem->jumlah,
                        'stripe_payment_intent_id' => $paymentIntentId,
                        'payment_status' => $paymentStatus,
                        'payment_method' => $request->payment_method,
                        'payment_submethod' => $request->payment_submethod,
                        'payment_details' => $paymentDetails,
                        'paid_at' => $paymentStatus === 'completed' ? now() : null,
                    ]);

                    PaymentProcessorService::processPayment(
                        $lastTransaction,
                        $request->payment_method,
                        $request->payment_submethod
                    );
                }

                Cart::where('user_id', Auth::id())->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'Pembayaran berhasil diproses!',
                    'redirect' => route('payment.success', $lastTransaction->id)
                ]);
            } catch (\Exception $e) {
                Log::error('Confirm Payment Error: ' . $e->getMessage());
                return response()->json(['error' => $e->getMessage()], 500);
            }
        });
    }

    /**
     * Show payment success page
     */
    public function success(Transaction $transaction)
    {
        $currentUser = Auth::user();

        // Check if user is owner of transaction using ID if available, fallback to name
        if (!$currentUser || ($transaction->user_id && $transaction->user_id !== $currentUser->id) || (!$transaction->user_id && $transaction->nama_pembeli !== $currentUser->name)) {
            abort(403);
        }

        $transaction->load('mainan:id,nama,gambar,harga');

        return view('public.payment-success', compact('transaction'));
    }
}
