<?php

namespace App\Http\Controllers;

use App\Models\Hat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HatController extends Controller
{
    /**
     * TAMPILKAN KATALOG TOPI (PUBLIC)
     */
    public function index()
    {
        $hats = Hat::latest()->get();
        return view('hats.index', compact('hats'));
    }

    /**
     * FORM TAMBAH TOPI (ADMIN)
     */
    public function create()
    {
        return view('hats.create');
    }

    /**
     * SIMPAN TOPI BARU + UPLOAD GAMBAR (ADMIN)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('hats', 'public');
        }

        Hat::create($validated);

        return redirect()
            ->route('hats.index')
            ->with('success', 'Topi berhasil ditambahkan');
    }

    /**
     * FORM EDIT TOPI (ADMIN)
     */
    public function edit(Hat $hat)
    {
        return view('hats.edit', compact('hat'));
    }

    /**
     * UPDATE TOPI + GAMBAR (ADMIN)
     */
    public function update(Request $request, Hat $hat)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'price'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // jika upload gambar baru
        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($hat->image) {
                Storage::disk('public')->delete($hat->image);
            }

            $validated['image'] = $request->file('image')
                ->store('hats', 'public');
        }

        $hat->update($validated);

        return redirect()
            ->route('hats.index')
            ->with('success', 'Topi berhasil diperbarui');
    }

    /**
     * HAPUS TOPI + GAMBAR (ADMIN)
     */
    public function destroy(Hat $hat)
    {
        if ($hat->image) {
            Storage::disk('public')->delete($hat->image);
        }

        $hat->delete();

        return back()->with('success', 'Topi berhasil dihapus');
    }
}
