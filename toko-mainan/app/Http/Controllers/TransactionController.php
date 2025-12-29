<?php

namespace App\Http\Controllers;

use App\Models\Mainan;
use App\Models\Transaction;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // Menampilkan halaman checkout
    public function show(Mainan $mainan)
    {
        return view('public.checkout', compact('mainan'));
    }

    // Memproses pesanan
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat_pembeli' => 'required|string',
            'mainan_id' => 'required|exists:mainans,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        // 2. Ambil data mainan dari database
        $mainan = Mainan::find($request->mainan_id);

        // 3. Pastikan stok masih tersedia
        if ($mainan->stok < $request->jumlah) {
            return back()->with('error', 'Maaf, stok tidak mencukupi.');
        }

        // 4. Kurangi stok mainan
        $mainan->stok -= $request->jumlah;
        $mainan->save();

        // 5. Buat transaksi baru
        Transaction::create([
            'user_id' => Auth::id(),
            'mainan_id' => $request->mainan_id,
            'nama_pembeli' => $request->nama_pembeli,
            'alamat_pembeli' => $request->alamat_pembeli,
            'jumlah' => $request->jumlah,
            'total_harga' => $mainan->harga * $request->jumlah,
        ]);

        // 6. Arahkan kembali dengan pesan sukses
        return redirect('/')->with('success', 'Pesananmu berhasil dibuat!');
    }

    public function checkoutCart()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('mainan')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->mainan->harga * $item->jumlah;
        });

        return view('public.checkout-cart', compact('cartItems', 'total'));
    }

    public function storeCart(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat_pembeli' => 'required|string',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('mainan')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        // Process each cart item
        foreach ($cartItems as $cartItem) {
            $mainan = $cartItem->mainan;

            // Check stock
            if ($mainan->stok < $cartItem->jumlah) {
                return back()->with('error', "Stok {$mainan->nama} tidak mencukupi!");
            }

            // Reduce stock
            $mainan->stok -= $cartItem->jumlah;
            $mainan->save();

            // Create transaction
            Transaction::create([
                'user_id' => Auth::id(),
                'mainan_id' => $mainan->id,
                'nama_pembeli' => $request->nama_pembeli,
                'alamat_pembeli' => $request->alamat_pembeli,
                'jumlah' => $cartItem->jumlah,
                'total_harga' => $mainan->harga * $cartItem->jumlah,
            ]);
        }

        // Clear cart
        Cart::where('user_id', Auth::id())->delete();

        return redirect('/')->with('success', 'Pesananmu berhasil dibuat!');
    }

    // Menampilkan daftar transaksi untuk admin
    public function indexAdmin()
    {
        // Kita perlu mengambil data transaksi beserta data mainannya (relasi)
        $transactions = Transaction::with('mainan')->latest()->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    // Konfirmasi transaksi oleh admin
    public function confirmTransaction($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->status = 'sukses';
        $transaction->save();

        return redirect()->route('admin.transactions.index')->with('success', 'Pesanan berhasil dikonfirmasi!');
    }
}
