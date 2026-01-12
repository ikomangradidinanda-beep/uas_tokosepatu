@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-8">
    <h1 class="text-xl font-bold mb-6">Edit Topi</h1>

    <form action="{{ route('hats.update', $hat->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4">

        @csrf
        @method('PUT')

        <input type="text" name="name"
               value="{{ old('name', $hat->name) }}"
               class="w-full border rounded px-3 py-2"
               placeholder="Nama topi">

        <input type="text" name="brand"
               value="{{ old('brand', $hat->brand) }}"
               class="w-full border rounded px-3 py-2"
               placeholder="Merek">

        <input type="number" name="price"
               value="{{ old('price', $hat->price) }}"
               class="w-full border rounded px-3 py-2"
               placeholder="Harga">

        <textarea name="description"
                  class="w-full border rounded px-3 py-2"
                  placeholder="Deskripsi">{{ old('description', $hat->description) }}</textarea>

        <div>
            <p class="text-sm text-gray-500 mb-1">Gambar Saat Ini</p>
            <img src="{{ asset('storage/' . $hat->image) }}"
                 class="h-32 rounded border">
        </div>

        <input type="file" name="image"
               class="w-full border rounded px-3 py-2">

        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            💾 Simpan Perubahan
        </button>
    </form>
</div>
@endsection
