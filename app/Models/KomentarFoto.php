<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    use HasFactory;

    protected $table = 'komentar_fotos';

    protected $fillable = [
        'foto_id',
        'user_id',
        'isi_komentar',
        'parent_id',
    ];

    public function foto()
    {
        return $this->belongsTo(Foto::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(KomentarFoto::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(KomentarFoto::class, 'parent_id');
    }
}
