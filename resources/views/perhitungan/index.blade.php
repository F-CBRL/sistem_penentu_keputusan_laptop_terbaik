@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Dashboard Perhitungan</h2>
        <p class="text-muted">Hasil akhir seleksi laptop menggunakan metode Weighted Product (WP).</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #4e73df;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Kriteria</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kriterias->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-list-check fs-2 text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #1cc88a;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Alternatif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $alternatifs->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-laptop fs-2 text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-12 mb-4">
        <div class="card border-left-warning shadow h-100 py-2" style="border-left: 4px solid #f6c23e;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Rekomendasi Terbaik</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            @if($hasilAkhir)
                                {{ $hasilAkhir[0]->alternatif->nama_alternatif }} ({{ number_format($hasilAkhir[0]->nilai_v, 4) }})
                            @else
                                Belum ada hasil
                            @endif
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-trophy fs-2 text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tahap 1: Normalisasi Bobot -->
<div class="card mb-4">
    <div class="card-header text-white" style="background-color: var(--dark);">
        <h5 class="mb-0">Tahap 1: Perbaikan Bobot & Penentuan Pangkat</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-primary text-white">
                    <tr style="background-color: var(--primary); color: white;">
                        <th class="text-white">Kriteria</th>
                        <th class="text-white">Bobot Awal</th>
                        <th class="text-white">Tipe</th>
                        <th class="text-white">Normalisasi W</th>
                        <th class="text-white">Pangkat (W_j)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriterias as $kriteria)
                    <tr>
                        <td class="fw-bold">{{ $kriteria->nama_kriteria }} ({{ $kriteria->kode_kriteria }})</td>
                        <td>{{ $kriteria->bobot }}</td>
                        <td>
                            @if($kriteria->tipe == 'cost')
                                <span class="badge bg-danger">Cost</span>
                            @else
                                <span class="badge bg-success">Benefit</span>
                            @endif
                        </td>
                        <td>{{ number_format($bobotTernormalisasi[$kriteria->id], 4) }}</td>
                        <td class="text-primary fw-bold">{{ number_format($pangkat[$kriteria->id], 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tahap 2: Perhitungan Nilai Vektor S -->
<div class="card mb-4">
    <div class="card-header text-white" style="background-color: var(--dark);">
        <h5 class="mb-0">Tahap 2: Mencari nilai vektor S</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-primary text-white">
                    <tr style="background-color: var(--primary); color: white;">
                        <th class="text-white" width="100">Vektor</th>
                        @foreach($kriterias as $kriteria)
                        <th class="text-white">{{ $kriteria->kode_kriteria }}</th>
                        @endforeach
                        <th class="text-white" style="background-color: var(--success);">Hasil S_i</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alternatifs as $key => $alternatif)
                    <tr>
                        <th class="bg-light text-dark text-center">S{{ $key + 1 }}</th>
                        @foreach($kriterias as $kriteria)
                        <td>{{ number_format($nilaiPangkat[$alternatif->id][$kriteria->id] ?? 0, 4) }}</td>
                        @endforeach
                        <td class="fw-bold text-dark" style="background-color: rgba(76, 201, 240, 0.1);">{{ number_format($vektorS[$alternatif->id], 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="{{ $kriterias->count() + 1 }}" class="text-end fw-bold bg-white">Total Keseluruhan Vektor S:</th>
                        <th class="text-center fw-bold table-info">{{ number_format($totalS, 4) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Tahap 3: Hasil Akhir (Vektor V) & Ranking -->
<div class="card mb-4 border-primary">
    <div class="card-header text-white" style="background-color: var(--primary);">
        <h5 class="mb-0">Tahap 3: Hasil Akhir (Vektor V) & Ranking</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered text-center">
                <thead class="table-primary">
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Alternatif</th>
                        <th>Nilai Vektor V</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hasilAkhir as $hasil)
                    <tr class="{{ $hasil->ranking == 1 ? 'table-success fw-bold' : '' }}">
                        <td>
                            @if($hasil->ranking == 1)
                                <span class="badge bg-success fs-6">1 (Pemenang)</span>
                            @else
                                {{ $hasil->ranking }}
                            @endif
                        </td>
                        <td>[{{ $hasil->alternatif->kode_alternatif }}] {{ $hasil->alternatif->nama_alternatif }}</td>
                        <td>{{ number_format($hasil->nilai_v, 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        @if($hasilAkhir)
        <div class="alert alert-success mb-0">
            <strong>Rekomendasi:</strong> Berdasarkan perhitungan Weighted Product, laptop terbaik adalah 
            <strong>{{ $hasilAkhir[0]->alternatif->nama_alternatif }}</strong> dengan nilai preferensi sebesar 
            <strong>{{ number_format($hasilAkhir[0]->nilai_v, 4) }}</strong>.
        </div>
        @endif
    </div>
</div>
@endsection
