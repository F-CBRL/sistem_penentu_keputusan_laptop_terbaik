<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Nilai;
use App\Models\Hasil;
use Illuminate\Http\Request;

class PerhitunganController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::all();
        $alternatifs = Alternatif::all();
        $nilais = Nilai::all();

        if ($kriterias->isEmpty() || $alternatifs->isEmpty() || $nilais->isEmpty()) {
            return redirect()->back()->with('error', 'Data Kriteria, Alternatif, atau Nilai masih kosong.');
        }

        // 1. Perbaikan Bobot (Normalisasi W sehingga total W = 1)
        $totalBobot = $kriterias->sum('bobot');
        $bobotTernormalisasi = [];
        $pangkat = [];

        foreach ($kriterias as $kriteria) {
            $w = $kriteria->bobot / $totalBobot;
            $bobotTernormalisasi[$kriteria->id] = $w;
            
            // Jika cost maka pangkat negatif, jika benefit pangkat positif
            if ($kriteria->tipe == 'cost') {
                $pangkat[$kriteria->id] = -$w;
            } else {
                $pangkat[$kriteria->id] = $w;
            }
        }

        // Menyusun matriks nilai
        $matrixNilai = [];
        foreach ($nilais as $n) {
            $matrixNilai[$n->alternatif_id][$n->kriteria_id] = $n->nilai;
        }

        // 2. Menghitung Vektor S
        $vektorS = [];
        $nilaiPangkat = []; // Matriks untuk menyimpan hasil (x_ij ^ w_j)
        $totalS = 0;
        foreach ($alternatifs as $alternatif) {
            $s = 1; // Nilai awal perkalian
            foreach ($kriterias as $kriteria) {
                $nilai_x = $matrixNilai[$alternatif->id][$kriteria->id] ?? 0;
                $res = pow($nilai_x, $pangkat[$kriteria->id]);
                $nilaiPangkat[$alternatif->id][$kriteria->id] = $res;
                
                // S_i = Product( x_ij ^ w_j )
                $s *= $res;
            }
            $vektorS[$alternatif->id] = $s;
            $totalS += $s;
        }

        // 3. Menghitung Vektor V
        $vektorV = [];
        foreach ($alternatifs as $alternatif) {
            $v = $vektorS[$alternatif->id] / $totalS;
            $vektorV[$alternatif->id] = $v;
        }

        // 4. Perankingan dan Simpan ke Database
        arsort($vektorV); // Urutkan Vektor V dari yang terbesar ke terkecil

        // Kosongkan tabel hasil sebelumnya
        Hasil::truncate();

        $ranking = 1;
        $hasilAkhir = [];
        foreach ($vektorV as $alternatif_id => $v) {
            $hasil = Hasil::create([
                'alternatif_id' => $alternatif_id,
                'nilai_s' => $vektorS[$alternatif_id],
                'nilai_v' => $v,
                'ranking' => $ranking
            ]);
            $hasilAkhir[] = $hasil;
            $ranking++;
        }

        // Mengambil data untuk ditampilkan di view
        return view('perhitungan.index', compact(
            'kriterias', 
            'alternatifs', 
            'matrixNilai', 
            'nilaiPangkat',
            'bobotTernormalisasi', 
            'pangkat', 
            'vektorS', 
            'totalS', 
            'vektorV', 
            'hasilAkhir'
        ));
    }
}
