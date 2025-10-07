<?php

namespace App\Http\Controllers;

use App\Models\Pilihbeasiswa;
use Illuminate\Http\Request;

class PilihbeasiswaController extends Controller
{
    /**
     * Menampilkan daftar semua jenis beasiswa.
     */
    public function index()
    {
        $data = Pilihbeasiswa::all();
        return view('pilih.index', compact('data'));
    }

    /**
     * Menampilkan form tambah beasiswa baru.
     */
    public function create()
    {
        return view('pilih.create');
    }

    /**
     * Menyimpan data beasiswa baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_beasiswa' => 'required|string|max:255',
        ]);

        // Simpan ke database
        Pilihbeasiswa::create([
            'nama_beasiswa' => $request->nama_beasiswa,
        ]);

        // Redirect dengan pesan sukses
        return redirect()
            ->route('pilihbeasiswa.index')
            ->with('success', 'Beasiswa berhasil ditambahkan!');
    }

    /**
     * Menghapus data beasiswa berdasarkan ID.
     */
    public function destroy($id)
    {
        $data = Pilihbeasiswa::findOrFail($id);
        $data->delete();

        return redirect()
            ->route('pilihbeasiswa.index')
            ->with('success', 'Beasiswa berhasil dihapus!');
    }
}
