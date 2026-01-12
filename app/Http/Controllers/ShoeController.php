<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shoe;
use Illuminate\Support\Facades\Storage;

class ShoeController extends Controller
{
    // ===============================
    // HALAMAN KATALOG
    // ===============================
    public function index()
    {
        $shoes = Shoe::latest()->get();
        return view('shoes.index', compact('shoes'));
    }

    // ===============================
    // FORM TAMBAH SEPATU
    // ===============================
    public function create()
    {
        return view('shoes.create');
    }

    // ===============================
    // SIMPAN DATA SEPATU + GAMBAR
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'brand'       => 'required',
            'price'       => 'required|numeric',
            'description' => 'nullable',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('shoes', 'public');
        }

        Shoe::create([
            'name'        => $request->name,
            'brand'       => $request->brand,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return redirect('/')
            ->with('success', 'Sepatu berhasil ditambahkan');
    }

    // ===============================
    // FORM EDIT SEPATU
    // ===============================
    public function edit(Shoe $shoe)
    {
        return view('shoes.edit', compact('shoe'));
    }

    // ===============================
    // UPDATE DATA SEPATU + GAMBAR
    // ===============================
    public function update(Request $request, Shoe $shoe)
    {
        $request->validate([
            'name'        => 'required',
            'brand'       => 'required',
            'price'       => 'required|numeric',
            'description' => 'nullable',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // jika upload gambar baru
        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($shoe->image && Storage::disk('public')->exists($shoe->image)) {
                Storage::disk('public')->delete($shoe->image);
            }

            $shoe->image = $request->file('image')->store('shoes', 'public');
        }

        $shoe->update([
            'name'        => $request->name,
            'brand'       => $request->brand,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $shoe->image,
        ]);

        return redirect('/')
            ->with('success', 'Sepatu berhasil diupdate');
    }

    // ===============================
    // HAPUS DATA SEPATU + GAMBAR
    // ===============================
    public function destroy(Shoe $shoe)
    {
        if ($shoe->image && Storage::disk('public')->exists($shoe->image)) {
            Storage::disk('public')->delete($shoe->image);
        }

        $shoe->delete();

        return redirect('/')
            ->with('success', 'Sepatu berhasil dihapus');
    }
}
