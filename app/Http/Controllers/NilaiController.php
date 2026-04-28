<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Nilai;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $alternatifs = Alternatif::all();
        $kriterias = Kriteria::all();
        $nilais = Nilai::all();

        // Menyusun nilai dalam bentuk array [alternatif_id][kriteria_id] untuk memudahkan di view
        $matrixNilai = [];
        foreach ($nilais as $n) {
            $matrixNilai[$n->alternatif_id][$n->kriteria_id] = $n->nilai;
        }

        return view('nilai.index', compact('alternatifs', 'kriterias', 'matrixNilai'));
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'nilai' => 'required|array',
            'nilai.*.*' => 'required|numeric'
        ]);

        $dataNilai = $request->nilai; // Format: $dataNilai[alternatif_id][kriteria_id] = nilai

        foreach ($dataNilai as $alternatif_id => $kriteriaData) {
            foreach ($kriteriaData as $kriteria_id => $nilai) {
                // Gunakan updateOrCreate agar bisa insert baru atau update yang sudah ada
                Nilai::updateOrCreate(
                    [
                        'alternatif_id' => $alternatif_id,
                        'kriteria_id' => $kriteria_id
                    ],
                    [
                        'nilai' => $nilai
                    ]
                );
            }
        }

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil disimpan.');
    }
}
