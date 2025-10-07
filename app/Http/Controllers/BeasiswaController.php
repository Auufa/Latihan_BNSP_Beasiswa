<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    public function index()
    {
        $data = Beasiswa::all();
        return view('beasiswa.index', compact('data'));
    }

    public function create()
    {
        $beasiswas = \App\Models\PilihBeasiswa::all(); // model untuk daftar jenis beasiswa
        return view('beasiswa.create', compact('beasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama' => 'required|string|max:255',
            'Email' => 'required|email',
            'Nomor_Hp' => 'required',
            'Semester_Ini' => 'required',
            'Ipk_Terakhir' => 'required',
            'Pilihan_Beasiswa' => 'required',
            'Berkas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Simpan berkas
        $fileName = time() . '.' . $request->Berkas->extension();
        $request->Berkas->move(public_path('uploads'), $fileName);

        // Simpan ke database
        Beasiswa::create([
            'Nama' => $request->Nama,
            'Email' => $request->Email,
            'Nomor_Hp' => $request->Nomor_Hp,
            'Semester_Ini' => $request->Semester_Ini,
            'Ipk_Terakhir' => $request->Ipk_Terakhir,
            'Pilihan_Beasiswa' => $request->Pilihan_Beasiswa,
            'Berkas' => $fileName,
        ]);

        // Redirect ke halaman index
        return redirect()->route('beasiswa.index')->with('success', 'Pendaftaran berhasil dikirim!');
    }
}
