<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul_foto',
        'deskripsi_foto',
        'harga',
        'lokasi_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function komentarFotos()
    {
        return $this->hasMany(KomentarFoto::class);
    }
}
