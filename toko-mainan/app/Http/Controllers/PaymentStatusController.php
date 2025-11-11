<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentStatusController extends Controller
{
    /**
     * Get payment status for a transaction
     */
    public function getStatus($transactionId)
    {
        try {
            $transaction = Transaction::findOrFail($transactionId);

            // Verify ownership
            if ($transaction->nama_pembeli !== Auth::user()->name) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            return response()->json([
                'success' => true,
                'transaction_id' => $transaction->id,
                'payment_status' => $transaction->payment_status,
                'payment_method' => $transaction->payment_method,
                'payment_details' => $transaction->payment_details,
                'total_harga' => $transaction->total_harga,
                'paid_at' => $transaction->paid_at,
                'created_at' => $transaction->created_at,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }
    }

    /**
     * Get all transactions for current user
     */
    public function getUserTransactions()
    {
        try {
            $transactions = Transaction::where('nama_pembeli', Auth::user()->name)
                ->with('mainan')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'transactions' => $transactions->map(function ($transaction) {
                    return [
                        'id' => $transaction->id,
                        'mainan_name' => $transaction->mainan->nama,
                        'payment_status' => $transaction->payment_status,
                        'payment_method' => $transaction->payment_method,
                        'total_harga' => $transaction->total_harga,
                        'jumlah' => $transaction->jumlah,
                        'paid_at' => $transaction->paid_at,
                        'created_at' => $transaction->created_at,
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch transactions'], 500);
        }
    }

    /**
     * Manually verify payment status (for non-card methods)
     */
    public function verifyPaymentManually(Request $request, $transactionId)
    {
        $request->validate([
            'proof_of_payment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        try {
            $transaction = Transaction::findOrFail($transactionId);

            // Verify ownership
            if ($transaction->nama_pembeli !== Auth::user()->name) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Only for non-card methods
            if ($transaction->payment_method === 'card') {
                return response()->json(['error' => 'Card payments are auto-verified'], 400);
            }

            // Handle file upload if provided
            if ($request->hasFile('proof_of_payment')) {
                $file = $request->file('proof_of_payment');
                $path = $file->store('payment-proofs', 'public');

                $transaction->update([
                    'payment_proof' => $path,
                ]);
            }

            // Mark as pending verification
            $transaction->update([
                'payment_status' => 'pending_verification',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti pembayaran telah dikirim. Menunggu verifikasi admin.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to verify payment'], 500);
        }
    }
}
