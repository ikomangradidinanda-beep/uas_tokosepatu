@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Tambah Topi</h2>

    <form method="POST" action="{{ route('hats.store') }}"
          enctype="multipart/form-data" class="space-y-4">
        @csrf

        <input name="name" placeholder="Nama Topi"
            class="w-full border rounded px-3 py-2">

        <input name="brand" placeholder="Merek"
            class="w-full border rounded px-3 py-2">

        <input type="number" name="price" placeholder="Harga"
            class="w-full border rounded px-3 py-2">

        <textarea name="description" placeholder="Deskripsi"
            class="w-full border rounded px-3 py-2"></textarea>

        <input type="file" name="image">

        <button class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
            Simpan Topi
        </button>
    </form>
</div>
@endsection
