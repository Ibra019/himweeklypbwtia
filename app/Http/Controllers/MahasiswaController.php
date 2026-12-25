<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $datas = Mahasiswa::when($search, function ($query, $search)
        {
            return $query->where('nim', 'like', "%{$search}%")
                         ->orWhere('nama', 'like', "%{$search}%")
                         ->orWhere('nohp', 'like', "%{$search}%")
                         ->orWhere('prodi', 'like', "%{$search}%");

        })->latest()->paginate(2)->withQueryString();

        return view('Mahasiswa', compact('datas', 'search'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {
    $validated = $request->validate([
        'nama'  => 'required|string|max:255',
        'nim'   => 'required|integer|unique:mahasiswas,nim',
        'prodi' => 'required|string|max:255',
        'email' => 'required|email|unique:mahasiswas,email',
        'nohp'  => 'required|digits_between:1,15|unique:mahasiswas,nohp',
        'foto'  => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
   ]);

        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = $foto->hashName();

            $foto->move(public_path('images'), $namaFoto);

            $validated['foto'] = 'images/' . $namaFoto;
        }

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Di Tambahkan');
    }

    public function getmahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    public function tampildata($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => 'required',
            'prodi' => 'required|string|max:255',
            'email' => 'required|email',
            'nohp'  => 'required',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = $foto->hashName();

            $foto->move(public_path('images'), $namaFoto);

            $validated['foto'] = 'images/' . $namaFoto;
        }

        $data->update($validated);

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