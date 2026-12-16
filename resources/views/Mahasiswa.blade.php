
@extends('layouts.backend')

@section('content')
    <div class="container mt-4">
        <h1>Data Mahasiswa</h1>

        <a href="/tambahmahasiswa" class="btn btn-success mt-4">
            Tambah Data
        </a>

        @if (session('success'))
            <div class="alert alert-success mt-3" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($datas as $data)
                    <tr>
                        <th>{{ $loop->iteration }}</th>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>
                        <td>
                            <img src="{{ asset($data->foto) }}"
                                 alt="Foto {{ $data->nama }}"
                                 width="60" height="60">
                        </td>
                        <td>
                            <a href="/tampildata/{{ $data->id }}"
                               class="btn btn-primary">
                                Edit
                            </a>

                            <form action="{{ route('deletemahasiswa', $data->id) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
