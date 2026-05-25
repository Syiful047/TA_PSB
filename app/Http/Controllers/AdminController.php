<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function index(): View
    {
        $total = Pendaftaran::count();

        $diterima = Pendaftaran::where(
            'status',
            'Diterima'
        )->count();

        $ditolak = Pendaftaran::where(
            'status',
            'Ditolak'
        )->count();

        $proses = Pendaftaran::where(
            'status',
            'Diproses'
        )->count();

        // Ambil 5 pesan terbaru
        $pesan = Kontak::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'total',
            'diterima',
            'ditolak',
            'proses',
            'pesan'
        ));
    }

    /**
     * Halaman Semua Pesan Masuk
     */
    public function kontak(): View
    {
        $kontaks = Kontak::latest()->get();

        return view(
            'admin.kontak.index',
            compact('kontaks')
        );
    }

    /**
     * Hapus Pesan
     */
    public function hapus(int $id): RedirectResponse
    {
        $kontak = Kontak::findOrFail($id);

        $kontak->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'Pesan berhasil dihapus'
            );
    }
}