<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::orderBy('id', 'asc')->get();
        return view('kriteria.index', compact('kriterias'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'tipe' => 'required|in:cost,benefit',
            'bobot' => 'required|numeric|min:0|max:1'
        ]);

        // Validasi total bobot tidak boleh lebih dari 1
        $currentTotal = Kriteria::sum('bobot');
        if (($currentTotal + $request->bobot) > 1.000001) { // Toleransi floating point
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal! Total bobot kriteria tidak boleh melebihi 1. Total saat ini: ' . $currentTotal);
        }

        $lastKriteria = Kriteria::orderBy('id', 'desc')->first();
        if ($lastKriteria && preg_match('/C(\d+)/', $lastKriteria->kode_kriteria, $matches)) {
            $lastNumber = (int)$matches[1];
            $newKode = 'C' . ($lastNumber + 1);
        } else {
            $count = Kriteria::count();
            $newKode = 'C' . ($count + 1);
        }

        $data = $request->all();
        $data['kode_kriteria'] = $newKode;

        Kriteria::create($data);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan dengan kode ' . $newKode);
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'nama_kriteria' => 'required',
            'tipe' => 'required|in:cost,benefit',
            'bobot' => 'required|numeric|min:0|max:1'
        ]);

        // Validasi total bobot tidak boleh lebih dari 1 (exclude current kriteria)
        $currentTotal = Kriteria::where('id', '!=', $kriteria->id)->sum('bobot');
        if (($currentTotal + $request->bobot) > 1.000001) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal! Total bobot kriteria tidak boleh melebihi 1. Sisa kuota bobot: ' . (1 - $currentTotal));
        }

        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        $kriteria->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }
}
