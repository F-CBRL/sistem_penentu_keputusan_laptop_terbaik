<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index()
    {
        $alternatifs = Alternatif::orderBy('id', 'asc')->get();
        return view('alternatif.index', compact('alternatifs'));
    }

    public function create()
    {
        return view('alternatif.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alternatif' => 'required'
        ]);

        $lastAlternatif = Alternatif::orderBy('id', 'desc')->first();
        if ($lastAlternatif && preg_match('/K(\d+)/', $lastAlternatif->kode_alternatif, $matches)) {
            $lastNumber = (int)$matches[1];
            $newKode = 'K' . ($lastNumber + 1);
        } else {
            $count = Alternatif::count();
            $newKode = 'K' . ($count + 1);
        }

        $data = $request->all();
        $data['kode_alternatif'] = $newKode;

        Alternatif::create($data);

        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil ditambahkan dengan kode ' . $newKode);
    }

    public function edit(Alternatif $alternatif)
    {
        return view('alternatif.edit', compact('alternatif'));
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $request->validate([
            'nama_alternatif' => 'required'
        ]);

        $alternatif->update($request->all());

        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif)
    {
        $alternatif->delete();
        return redirect()->route('alternatif.index')->with('success', 'Alternatif berhasil dihapus.');
    }
}
