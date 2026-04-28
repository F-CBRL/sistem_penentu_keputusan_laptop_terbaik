@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        <h2>Tambah Alternatif</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('alternatif.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_alternatif" class="form-label">Nama Alternatif (Merk Laptop)</label>
                <input type="text" class="form-control @error('nama_alternatif') is-invalid @enderror" id="nama_alternatif" name="nama_alternatif" value="{{ old('nama_alternatif') }}" placeholder="Contoh: Asus ROG, Lenovo Legion, dll" required>
                @error('nama_alternatif')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
