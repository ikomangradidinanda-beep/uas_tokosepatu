@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-6">
    <h2 class="text-2xl font-bold mb-6">🛒 Keranjang Belanja</h2>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($carts->isEmpty())
        <div class="text-center py-20 text-gray-400">
            Keranjang masih kosong 🛍️
        </div>
    @else
        <div class="space-y-4">
            @php $total = 0; @endphp

            @foreach ($carts as $cart)
                @php
                    $subtotal = $cart->shoe->price * $cart->qty;
                    $total += $subtotal;
                @endphp

                {{-- CARD ITEM --}}
                <div
                    class="flex items-center justify-between gap-4 bg-white p-4 rounded-xl shadow-sm
                           hover:shadow-lg transition duration-300 hover:scale-[1.01]"
                >
                    {{-- PRODUK --}}
                    <div class="flex items-center gap-4">
                        <img
                            src="{{ asset('storage/' . $cart->shoe->image) }}"
                            class="h-20 w-20 object-cover rounded-lg border"
                        >

                        <div>
                            <p class="font-semibold">{{ $cart->shoe->name }}</p>
                            <p class="text-sm text-gray-500">{{ $cart->shoe->brand }}</p>
                            <p class="text-indigo-600 font-bold mt-1">
                                Rp {{ number_format($cart->shoe->price) }}
                            </p>
                        </div>
                    </div>

                    {{-- QTY --}}
                    <div class="text-center">
                        <p class="text-xs text-gray-400">Qty</p>
                        <p class="font-semibold text-lg">{{ $cart->qty }}</p>
                    </div>

                    {{-- SUBTOTAL --}}
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Subtotal</p>
                        <p class="font-bold">
                            Rp {{ number_format($subtotal) }}
                        </p>
                    </div>

                    {{-- AKSI --}}
                    <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            onclick="return confirm('Hapus item ini?')"
                            class="text-red-500 hover:text-red-700 transition"
                        >
                            🗑
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- TOTAL --}}
        <div
            class="mt-8 flex items-center justify-between bg-white p-6 rounded-xl shadow
                   hover:shadow-lg transition"
        >
            <p class="text-lg font-semibold">Total</p>
            <p class="text-2xl font-bold text-indigo-600">
                Rp {{ number_format($total) }}
            </p>
        </div>
    @endif
</div>
@endsection
