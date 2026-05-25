<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * =========================================================
     * TAMPIL HALAMAN GALERI
     * =========================================================
     */
    public function index()
    {
        $galeri = Galeri::latest()->paginate(6);

        return view(
            'admin.galeri.index',
            compact('galeri')
        );
    }

    /**
     * =========================================================
     * SIMPAN DATA GALERI
     * =========================================================
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',

            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'deskripsi' => 'required|string',
        ]);

        /*
        upload foto
        */
        $validated['foto'] = $request
            ->file('foto')
            ->store('galeri', 'public');

        /*
        simpan database
        */
        Galeri::create($validated);

        return redirect()
            ->back()
            ->with(
                'success',
                'Galeri berhasil ditambahkan!'
            );
    }

    /**
     * =========================================================
     * AMBIL DATA UNTUK EDIT MODAL (AJAX)
     * =========================================================
     */
    public function edit(int $id)
    {
        $galeri = Galeri::findOrFail($id);

        return response()->json($galeri);
    }

    /**
     * =========================================================
     * UPDATE DATA GALERI
     * =========================================================
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',

            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'deskripsi' => 'required|string',
        ]);

        $galeri = Galeri::findOrFail($id);

        /*
        cek upload foto baru
        */
        if ($request->hasFile('foto')) {

            /*
            hapus foto lama
            */
            if ($galeri->foto) {

                Storage::disk('public')
                    ->delete($galeri->foto);
            }

            /*
            upload foto baru
            */
            $validated['foto'] = $request
                ->file('foto')
                ->store('galeri', 'public');
        }

        /*
        update database
        */
        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri')
            ->with(
                'success',
                'Galeri berhasil diperbarui!'
            );
    }

    /**
     * =========================================================
     * HAPUS GALERI
     * =========================================================
     */
    public function destroy(int $id)
    {
        $galeri = Galeri::findOrFail($id);

        /*
        hapus file gambar
        */
        if ($galeri->foto) {

            Storage::disk('public')
                ->delete($galeri->foto);
        }

        /*
        hapus database
        */
        $galeri->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'Galeri berhasil dihapus!'
            );
    }
}