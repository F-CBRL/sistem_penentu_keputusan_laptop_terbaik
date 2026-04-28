@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2>Data Kriteria</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('kriteria.create') }}" class="btn btn-primary">Tambah Kriteria</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Tipe</th>
                        <th>Bobot</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriterias as $key => $kriteria)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="fw-bold">{{ $kriteria->kode_kriteria }}</td>
                        <td>{{ $kriteria->nama_kriteria }}</td>
                        <td>
                            @if($kriteria->tipe == 'cost')
                                <span class="badge bg-danger">Cost</span>
                            @else
                                <span class="badge bg-success">Benefit</span>
                            @endif
                        </td>
                        <td>{{ $kriteria->bobot }}</td>
                        <td>
                            <a href="{{ route('kriteria.edit', $kriteria->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('kriteria.destroy', $kriteria->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data kriteria.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($kriterias->count() > 0)
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="4" class="text-end">Total Bobot:</td>
                        <td class="{{ $kriterias->sum('bobot') > 1 ? 'text-danger' : 'text-primary' }}">
                            {{ $kriterias->sum('bobot') }}
                        </td>
                        <td>
                            @if($kriterias->sum('bobot') != 1)
                                <small class="text-warning d-block">Idealnya total adalah 1</small>
                            @endif
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
