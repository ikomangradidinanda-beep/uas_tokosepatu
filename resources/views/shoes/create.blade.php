@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Sepatu</h2>
    <a href="/" style="display:inline-block; margin-bottom:15px;">
    ← Kembali ke Katalog
</a>

    <form action="{{ route('shoes.store') }}" 
      method="POST" 
      enctype="multipart/form-data">
        @csrf

        <div>
            <label>Gambar Sepatu</label><br>
            <input type="file" name="image">
        </div>

        <div style="margin-bottom:10px;">
            <label>Nama Sepatu</label><br>
            <input type="text" name="name" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Merek</label><br>
            <input type="text" name="brand" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Harga</label><br>
            <input type="number" name="price" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Deskripsi</label><br>
            <textarea name="description"></textarea>
        </div>

        <button type="submit">Simpan Sepatu</button>
    </form>
</div>
@endsection
