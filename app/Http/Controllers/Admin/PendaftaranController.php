<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Kontak;

class PendaftaranController extends Controller
{
    // 📊 DASHBOARD
    public function dashboard()
    {
        $total = Pendaftaran::count();
        $diterima = Pendaftaran::where('status', 'Diterima')->count();
        $ditolak = Pendaftaran::where('status', 'Ditolak')->count();
        $proses = Pendaftaran::where('status', 'Diproses')->count();

        // 🔥 PESAN MASUK
        $pesan = Kontak::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'total',
            'diterima',
            'ditolak',
            'proses',
            'pesan'
        ));
    }

    // 📋 LIST PENDAFTAR
    public function index()
    {
        $data = Pendaftaran::latest()->get();
        return view('admin.pendaftaran.index', compact('data'));
    }

    // 👁️ DETAIL
    public function show(int $id)
    {
        $pendaftar = Pendaftaran::findOrFail($id);
        return view('admin.pendaftaran.show', compact('pendaftar'));
    }

    // ✏️ EDIT
    public function edit(int $id)
    {
        $p = Pendaftaran::findOrFail($id);
        return view('admin.pendaftaran.edit', compact('p'));
    }

    // 🔄 UPDATE
    public function update(Request $request, int $id)
    {
        $p = Pendaftaran::findOrFail($id);

        $p->update([
            'nama' => $request->nama,
            'status' => $request->status
        ]);

        return redirect()->route('admin.pendaftar')
            ->with('success','Data berhasil diupdate');
    }

    // 🗑️ DELETE
    public function destroy(int $id)
    {
        Pendaftaran::findOrFail($id)->delete();
        return back()->with('success','Data berhasil dihapus');
    }
}