<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Matakuliah;
use App\Models\Dosen;
use App\Models\Periode;

class JadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwals = Jadwal::with(['matakuliah', 'dosen', 'periode'])->paginate(10);

        return view('jadwal.index', [
            'title' => 'Jadwal',
            'jadwals' => $jadwals
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matakuliahs = Matakuliah::all();
        $dosens = Dosen::all();
        $periodes = Periode::all();

        return view('jadwal.create', compact('matakuliahs', 'dosens', 'periodes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'matakuliah_id' => 'required|exists:matakuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'periode_id' => 'required|exists:periodes,id',
            'jumlah_mhs' => 'required|integer|min:1',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')->with('message', 'Jadwal berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jadwal $jadwal)
    {
        $matakuliahs = Matakuliah::all();
        $dosens = Dosen::all();
        $periodes = Periode::all();

        return view('jadwal.edit', compact('jadwal', 'matakuliahs', 'dosens', 'periodes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'matakuliah_id' => 'required|exists:matakuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'periode_id' => 'required|exists:periodes,id',
            'jumlah_mhs' => 'required|integer|min:1',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')->with('message', 'Jadwal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('message', 'Jadwal berhasil dihapus!');
    }
}
