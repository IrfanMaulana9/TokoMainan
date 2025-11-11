<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Mainan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display cart items
     */
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('mainan')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->mainan->harga * $item->jumlah;
        });

        return view('public.cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add item to cart
     */
    public function add(Request $request, Mainan $mainan)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $jumlah = $request->jumlah;

        // Check stock
        if ($mainan->stok < $jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // Check if item already in cart
        $cartItem = Cart::where('user_id', Auth::id())
            ->where('mainan_id', $mainan->id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->jumlah + $jumlah;
            if ($mainan->stok < $newQuantity) {
                return back()->with('error', 'Stok tidak mencukupi untuk jumlah yang diminta!');
            }
            $cartItem->update(['jumlah' => $newQuantity]);
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => Auth::id(),
                'mainan_id' => $mainan->id,
                'jumlah' => $jumlah,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        // Check authorization
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized');
        }

        // Check stock
        if ($cart->mainan->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $cart->update(['jumlah' => $request->jumlah]);

        return back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    /**
     * Remove item from cart
     */
    public function remove(Cart $cart)
    {
        // Check authorization
        if ($cart->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized');
        }

        $cart->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Keranjang berhasil dikosongkan!');
    }
}
