<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel tidak mencari 'galeris'
    protected $table = 'galeri';

    protected $fillable = [
        'judul',
        'foto',
        'deskripsi'
    ];
}