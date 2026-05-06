<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul', 'penulis', 'isbn', 'penerbit', 'tahun', 'kategori', 'stok', 'sinopsis', 'cover'
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}