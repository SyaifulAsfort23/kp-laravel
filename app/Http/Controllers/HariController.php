<?php

namespace App\Http\Controllers;

use App\Models\Hari;
use Illuminate\Http\Request;

class HariController extends Controller
{
    public function index()
    {
        $hari = Hari::all(); // Ambil semua data hari
        return view('hari.index', compact('hari'));
    }

    public function create()
    {
        return view('hari.create'); // Tampilkan form untuk membuat hari baru
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_hari' => 'required|unique:haris,kode_hari|max:10',
            'hari' => 'required|max:50',
        ]);

        Hari::create([
            'kode_hari' => $request->kode_hari,
            'hari' => $request->hari,
        ]);

        return redirect()->route('hari.index')->with('success', 'Hari berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $hari = Hari::findOrFail($id); // Cari data hari berdasarkan ID
        return view('hari.edit', compact('hari'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_hari' => 'required|max:10|unique:haris,kode_hari,' . $id,
            'hari' => 'required|max:50',
        ]);

        $hari = Hari::findOrFail($id);
        $hari->update([
            'kode_hari' => $request->kode_hari,
            'hari' => $request->hari,
        ]);

        return redirect()->route('hari.index')->with('success', 'Hari berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $hari = Hari::findOrFail($id);
        $hari->delete();

        return redirect()->route('hari.index')->with('success', 'Hari berhasil dihapus.');
    }
}
