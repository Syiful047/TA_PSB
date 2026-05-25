<?php

namespace App\Http\Controllers;

use App\Models\Galeri;


class BerandaController extends Controller
{
    public function index()
    {
        // 1. Mengambil data galeri terbaru dari database
        $galeri = Galeri::latest()->paginate(6);

        // 2. Arahkan ke file desain beranda Anda (layout/home.blade.php)
        // Pastikan nama view ini sama dengan yang ada di web.php sebelumnya
        return view('layout.home', compact('galeri'));
    }
}
