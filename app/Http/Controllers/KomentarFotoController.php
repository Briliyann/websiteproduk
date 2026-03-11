<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\KomentarFoto;
use Illuminate\Http\Request;

class KomentarFotoController extends Controller
{
    public function show($id) // Using ID directly if model binding issues arise or to be safe
    {
        $foto = Foto::with('user')->findOrFail($id);
        
        // Only get top-level comments (those without parent_id)
        $comments = $foto->komentarFotos()->whereNull('parent_id')->with(['user', 'replies.user'])->latest()->get();
        
        return view('fotos.show', compact('foto', 'comments'));
    }

    public function store(Request $request, $id)
    {
        $foto = Foto::findOrFail($id);
        $request->validate([
            'isi_komentar' => 'required|string',
            'parent_id' => 'nullable|exists:komentar_fotos,id',
        ]);

        KomentarFoto::create([
            'foto_id' => $foto->id,
            'user_id' => auth()->id(), // Works for both admin and user
            'isi_komentar' => $request->isi_komentar,
            'parent_id' => $request->parent_id,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}

