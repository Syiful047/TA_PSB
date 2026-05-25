<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;
use Illuminate\Support\Facades\Mail;
use App\Mail\KontakMail;

class KontakController extends Controller
{
    // 🔥 TAMBAHKAN INI
    public function index()
    {
        return view('pages.kontak');
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'subjek' => 'required',
            'pesan' => 'required',
        ]);

        $kontak = Kontak::create($request->all());

        Mail::to(config('mail.from.address'))->send(new KontakMail($kontak));

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}