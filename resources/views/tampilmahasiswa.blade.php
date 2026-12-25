@extends('layouts.backend')

@section('content')

<div class="text-center mt-4">
    <h2>Edit Data Mahasiswa</h2>
</div>

<div class="row justify-content-center">
    <div class="col-6">
        <div class="card">
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/editmahasiswa/{{ $data->id }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control"
                               id="nama" name="nama" required
                               value="{{ old('nama', $data->nama) }}">
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control"
                               id="nim" name="nim" required
                               value="{{ old('nim', $data->nim) }}">
                    </div>

                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" class="form-control"
                               id="prodi" name="prodi" required
                               value="{{ old('prodi', $data->prodi) }}">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control"
                               id="email" name="email" required
                               value="{{ old('email', $data->email) }}">
                    </div>

                    <div class="mb-3">
                        <label for="nohp" class="form-label">No. HP</label>
                        <input type="text" class="form-control"
                               id="nohp" name="nohp" required
                               value="{{ old('nohp', $data->nohp) }}">
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>

                        @if ($data->foto)
                            <div class="mb-2">
                                <img src="{{ asset($data->foto) }}"
                                     width="150"
                                     alt="Foto {{ $data->nama }}">
                            </div>
                        @endif

                        <input type="file"
                               accept="image/*"
                               class="form-control"
                               id="foto"
                               name="foto">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>

                    <a href="/mahasiswa" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection