<?php

namespace App\Http\Controllers;

use App\Models\Mainan;
use App\Models\Transaction;
use Illuminate\Http\Request;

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
            'mainan_id' => $request->mainan_id,
            'nama_pembeli' => $request->nama_pembeli,
            'alamat_pembeli' => $request->alamat_pembeli,
            'jumlah' => $request->jumlah,
            'total_harga' => $mainan->harga * $request->jumlah,
        ]);

        // 6. Arahkan kembali dengan pesan sukses
        return redirect('/')->with('success', 'Pesananmu berhasil dibuat!');
    }

    // Menampilkan daftar transaksi untuk admin
    public function indexAdmin()
    {
        // Kita perlu mengambil data transaksi beserta data mainannya (relasi)
        $transactions = Transaction::with('mainan')->latest()->get();
        return view('admin.transactions.index', compact('transactions'));
    }
}