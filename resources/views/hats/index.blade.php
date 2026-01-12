@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Katalog Topi</h1>
            <p class="text-gray-500 mt-1">
                Topi stylish untuk gaya modern
            </p>
        </div>

        {{-- TOMBOL TAMBAH (ADMIN ONLY) --}}
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('hats.create') }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl shadow hover:bg-indigo-700 transition">
                    <span class="text-lg">+</span>
                    Tambah Topi
                </a>
            @endif
        @endauth
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl bg-green-100 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- KATALOG --}}
    @if($hats->isEmpty())
        <div class="text-center text-gray-500 py-16">
            Belum ada topi.
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

            @foreach($hats as $hat)
                <div
                    class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition overflow-hidden">

                    {{-- GAMBAR --}}
                    <div class="bg-gray-100 h-48 flex items-center justify-center overflow-hidden">
                        @if($hat->image)
                            <img
                                src="{{ asset('storage/' . $hat->image) }}"
                                alt="{{ $hat->name }}"
                                class="h-full object-contain transition-transform duration-300 group-hover:scale-110"
                            >
                        @else
                            <span class="text-gray-400 text-sm">No Image</span>
                        @endif
                    </div>

                    {{-- INFO --}}
                    <div class="p-4 space-y-1">
                        <p class="font-semibold text-sm truncate">
                            {{ $hat->name }}
                        </p>

                        <p class="text-xs text-gray-500">
                            {{ $hat->brand }}
                        </p>

                        <p class="text-indigo-600 font-bold text-sm">
                            Rp {{ number_format($hat->price) }}
                        </p>
                    </div>

                    {{-- AKSI ADMIN --}}
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <div class="flex gap-2 px-4 pb-4">
                                <a href="{{ route('hats.edit', $hat->id) }}"
                                   class="flex-1 text-xs text-center border rounded-lg py-1.5 hover:bg-gray-100 transition">
                                    ✏️ Edit
                                </a>

                                <form action="{{ route('hats.destroy', $hat->id) }}"
                                      method="POST"
                                      class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        onclick="return confirm('Hapus topi ini?')"
                                        class="w-full text-xs border border-red-300 text-red-600 rounded-lg py-1.5 hover:bg-red-50 transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            @endforeach

        </div>
    @endif
</div>
@endsection
