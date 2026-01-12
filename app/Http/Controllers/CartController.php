<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Shoe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * TAMPILKAN KERANJANG
     */
    public function index()
    {
        $carts = Cart::with('shoe')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.index', compact('carts'));
    }

    /**
     * TAMBAH KE KERANJANG
     */
    public function store(Shoe $shoe)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('shoe_id', $shoe->id)
            ->first();

        if ($cart) {
            $cart->increment('qty');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'shoe_id' => $shoe->id,
                'qty'     => 1,
            ]);
        }

        return back()->with('success', 'Sepatu ditambahkan ke keranjang');
    }

        public function destroy(Cart $cart)
        {
            // pastikan hanya pemilik cart yang bisa hapus
            if ($cart->user_id !== Auth::id()) {
                abort(403);
            }

            $cart->delete();

            return back()->with('success', 'Item berhasil dihapus dari keranjang');
        }

}
