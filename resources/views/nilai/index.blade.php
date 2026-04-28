@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-md-12">
        <h2>Input Matriks Nilai</h2>
        <p class="text-muted">Masukkan nilai setiap laptop untuk setiap kriteria yang telah ditentukan.</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('nilai.store') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center text-white">
                        <tr>
                            <th rowspan="2" class="align-middle" style="background-color: var(--primary); color: white;">Alternatif</th>
                            <th colspan="{{ $kriterias->count() }}" style="background-color: var(--primary); color: white;">Kriteria</th>
                        </tr>
                        <tr style="background-color: var(--primary); color: white;">
                            @foreach($kriterias as $kriteria)
                            <th class="text-white">
                                {{ $kriteria->nama_kriteria }}<br>
                                <small class="fw-normal">({{ $kriteria->kode_kriteria }})</small>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatifs as $alternatif)
                        <tr>
                            <th class="bg-light text-dark">[{{ $alternatif->kode_alternatif }}] {{ $alternatif->nama_alternatif }}</th>
                            @foreach($kriterias as $kriteria)
                            <td>
                                <input type="number" step="any" 
                                    name="nilai[{{ $alternatif->id }}][{{ $kriteria->id }}]" 
                                    class="form-control form-control-sm text-center" 
                                    value="{{ $matrixNilai[$alternatif->id][$kriteria->id] ?? '' }}" 
                                    required>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-success px-4">Simpan Semua Nilai</button>
                <a href="{{ route('perhitungan.index') }}" class="btn btn-primary px-4 ms-2">Lihat Hasil Perhitungan</a>
            </div>
        </form>
    </div>
</div>
@endsection
