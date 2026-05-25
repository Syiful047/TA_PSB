<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublikPendaftaranController extends Controller
{
    public function store(Request $request)
    {
        /*
        =====================================================
        VALIDASI
        =====================================================
        */
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|numeric|digits:16',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jk' => 'required|in:L,P',
            'alamat' => 'required|string',
            'ortu' => 'required|string|max:255',
            'hp' => 'required|string|max:20',
            'pendidikan' => 'required|string|max:255',
            'kk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ijazah' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'akta' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        /*
        =====================================================
        CEK USER LOGIN
        =====================================================
        */
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu sebelum mendaftar.');
        }

        /*
        =====================================================
        CEK NIK SUDAH TERDAFTAR
        =====================================================
        */
        $isRegistered = Pendaftaran::where('nik', $request->nik)->exists();

        if ($isRegistered) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error_nik', 'Maaf, NIK ' . $request->nik . ' sudah terdaftar dalam sistem kami.');
        }

        /*
        =====================================================
        UPLOAD FILE
        =====================================================
        */
        $pathKK = null;
        $pathAkta = null;
        $pathIjazah = null;
        $pathFoto = null;

        /* KK */
        if ($request->hasFile('kk')) {
            $pathKK = $request->file('kk')->store('berkas/kk', 'public');
        }

        /* AKTA */
        if ($request->hasFile('akta')) {
            $pathAkta = $request->file('akta')->store('berkas/akta', 'public');
        }

        /* IJAZAH */
        if ($request->hasFile('ijazah')) {
            $pathIjazah = $request->file('ijazah')->store('berkas/ijazah', 'public');
        }

        /* FOTO */
        if ($request->hasFile('foto')) {
            $pathFoto = $request->file('foto')->store('berkas/foto', 'public');
        }

        /*
        =====================================================
        SIMPAN DATABASE
        =====================================================
        */
        Pendaftaran::create([
            /* USER LOGIN */
            'user_id' => Auth::id(),

            /* DATA PENDAFTAR */
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jk' => $request->jk,
            'alamat' => $request->alamat,
            'ortu' => $request->ortu,
            'hp' => $request->hp,
            'pendidikan' => $request->pendidikan,

            /* FILE */
            'kk' => $pathKK,
            'akta' => $pathAkta,
            'ijazah' => $pathIjazah,
            'foto' => $pathFoto,

            /* STATUS */
            'status' => 'Diproses',
        ]);

        /*
        =====================================================
        REDIRECT
        =====================================================
        */
        return redirect()
            ->back()
            ->with('success', 'Pendaftaran berhasil dikirim! Silakan cek status menggunakan NIK.');
    }
}