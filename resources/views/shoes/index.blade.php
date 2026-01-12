@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-6">

    <div class="flex items-center justify-between mb-6">

        <div class="mb-10">
         <h1 class="text-3xl font-bold tracking-tight text-gray-900">
        Katalog Sepatu
         </h1>
            <p class="mt-2 text-sm text-gray-600">
                Temukan sepatu terbaik dengan desain modern dan kualitas premium
            </p>
        </div>

        {{-- TOMBOL ADMIN --}}
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('shoes.create') }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    ➕ Tambah Sepatu
                </a>
            @endif
        @endauth
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- GRID --}}
   <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">


        @forelse ($shoes as $shoe)
            <div class="group bg-white border rounded-xl shadow-sm hover:shadow-xl transition">

                {{-- GAMBAR --}}
                <div class="bg-gray-100 p-4 rounded-t-xl">
                    @if ($shoe->image)
                        <img
                            src="{{ asset('storage/' . $shoe->image) }}"
                            alt="{{ $shoe->name }}"
                            class="h-40 w-full object-contain mx-auto transition-transform duration-300 group-hover:scale-105"
                        />

                    @else
                        <div class="h-48 flex items-center justify-center text-gray-400">
                            No Image
                        </div>
                    @endif
                </div>

                {{-- INFO --}}
                <div class="p-4 space-y-1">
                    <h3 class="font-semibold text-sm truncate">{{ $shoe->name }}</h3>
                    <p class="text-xs text-gray-500">{{ $shoe->brand }}</p>

                    <p class="text-indigo-600 font-bold text-sm">
                        Rp {{ number_format($shoe->price) }}
                    </p>

                    {{-- USER --}}
                    @auth
                        @if(auth()->user()->role === 'user')
                            <form action="{{ route('cart.store', $shoe->id) }}" method="POST" class="mt-3">
                                @csrf
                                <button
                                    class="w-full mt-3 flex items-center justify-center gap-2
                                        bg-indigo-600 text-white py-2 rounded-lg
                                        hover:bg-indigo-700 hover:shadow-md
                                        transition duration-300 active:scale-95"
                                >
                                    🛒 Tambah ke Keranjang
                                </button>

                            </form>
                        @endif
                    @endauth

                    {{-- ADMIN --}}
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <div class="flex gap-2 mt-3">
                                <a href="{{ route('shoes.edit', $shoe->id) }}"
                                   class="flex-1 text-xs text-center border rounded py-1 hover:bg-gray-100">
                                    ✏️ Edit
                                </a>

                                <form action="{{ route('shoes.destroy', $shoe->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        onclick="return confirm('Hapus sepatu?')"
                                        class="w-full text-xs border border-red-300 text-red-600 rounded py-1 hover:bg-red-50">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-full">Belum ada sepatu.</p>
        @endforelse

    </div>
</div>
@endsection
