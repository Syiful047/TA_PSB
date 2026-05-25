<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    /*
    =====================================================
    NAMA TABEL
    =====================================================
    */
    protected $table = 'pendaftarans';

    /*
    =====================================================
    FILLABLE
    =====================================================
    */
    protected $fillable = [
        'user_id',
        'nama',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jk',
        'alamat',
        'ortu',
        'hp',
        'pendidikan',
        'kk',
        'akta',
        'ijazah',
        'foto',
        'status',
    ];

    /*
    =====================================================
    RELASI USER
    =====================================================
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}