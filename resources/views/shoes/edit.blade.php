@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Sepatu</h2>

    <a href="{{ route('shoes.index') }}">← Kembali ke Katalog</a>
    <hr>

    {{-- TAMPILKAN ERROR VALIDASI --}}
    @if ($errors->any())
        <div style="color:red; margin-bottom:10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('shoes.update', $shoe->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:10px;">
            <label>Nama Sepatu</label><br>
            <input type="text" name="name" value="{{ old('name', $shoe->name) }}" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Merek</label><br>
            <input type="text" name="brand" value="{{ old('brand', $shoe->brand) }}" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Harga</label><br>
            <input type="number" name="price" value="{{ old('price', $shoe->price) }}" required>
        </div>

        <div style="margin-bottom:10px;">
            <label>Deskripsi</label><br>
            <textarea name="description" rows="4">{{ old('description', $shoe->description) }}</textarea>
        </div>

        <button type="submit">💾 Update Sepatu</button>
    </form>
</div>
@endsection
