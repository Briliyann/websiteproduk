<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fotos = Foto::latest()->get();
        return view('admin.fotos.index', compact('fotos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.fotos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'lokasi_file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $request->file('lokasi_file')->store('fotos', 'public');

        Foto::create([
            'judul_foto' => $request->judul_foto,
            'deskripsi_foto' => $request->deskripsi_foto,
            'harga' => $request->harga,
            'lokasi_file' => $path,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.fotos.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Foto $foto)
    {
        $foto->load('user');
        $comments = $foto->komentarFotos()->whereNull('parent_id')->with(['user', 'replies.user'])->latest()->get();
        return view('admin.fotos.show', compact('foto', 'comments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Foto $foto)
    {
        return view('admin.fotos.edit', compact('foto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Foto $foto)
    {
        $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'lokasi_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('lokasi_file')) {
            // Delete old file
            if ($foto->lokasi_file) {
                Storage::disk('public')->delete($foto->lokasi_file);
            }
            $foto->lokasi_file = $request->file('lokasi_file')->store('fotos', 'public');
        }

        $foto->judul_foto = $request->judul_foto;
        $foto->deskripsi_foto = $request->deskripsi_foto;
        $foto->harga = $request->harga;
        $foto->save();

        return redirect()->route('admin.fotos.index')->with('success', 'Foto berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Foto $foto)
    {
        if ($foto->lokasi_file) {
            Storage::disk('public')->delete($foto->lokasi_file);
        }
        $foto->delete();

        return redirect()->route('admin.fotos.index')->with('success', 'Foto berhasil dihapus.');
    }
}
