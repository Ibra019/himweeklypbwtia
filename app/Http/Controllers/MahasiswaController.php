<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();

        return view('Mahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Di Tambahkan');
    }

    public function getmahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    // Menampilkan halaman edit
    public function tampildata($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    // Memperbarui data mahasiswa
    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $data->update($request->all());

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Di Update');
    }
    public function deletemahasiswa($id)
    {
       $data = Mahasiswa::findOrFail($id);
       $data->delete();

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Di Hapus');
    }
}
