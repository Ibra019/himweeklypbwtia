@extends('layouts.backend')

@section('content')
    <div class="container mt-4">
        <h3>Data Mahasiswa</h3>

        <a href="/tambahmahasiswa" type="button" class="btn btn-success mt-4">
            Tambah +
        </a>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('mahasiswa') }}" method="GET" class="mb-3">
            <div class="input-group mt-4">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Cari NIM/Nama/...">

                <button type="submit" class="btn btn-primary">
                    Cari
                </button>

                @if (request('search'))
                    <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Nim</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Email</th>
                    <th scope="col">No. HP</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($datas as $data)
                    <tr>
                        <th scope="row">
                            {{ $datas->firstItem() + $loop->index }}
                        </th>

                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>

                        <td>
                            <img src="{{ asset($data->foto) }}"
                                 alt="Foto {{ $data->nama }}"
                                 width="150">
                        </td>

                        <td>
                            <a href="/tampildata/{{ $data->id }}"
                               type="button"
                               class="btn btn-primary">
                                Edit
                            </a>

                            <form action="{{ route('deletemahasiswa', $data->id) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('Data akan hilang permanen, apakah anda yakin ingin menghapus?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $datas->links() }}

    </div>
@endsection