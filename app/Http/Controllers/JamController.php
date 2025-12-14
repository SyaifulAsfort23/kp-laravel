<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jam;

class JamController extends Controller
{
    public function index()
    {
        $jams = Jam::all();
        return view('jam.index', compact('jams'));
    }

    public function create()
    {
        return view('jam.create'); // Tampilkan halaman untuk membuat data dosen baru
    }

    public function store(Request $request)
    {
        // Validasi data dari $request
        $validatedData = $request->validate([
            'kode_jam' => 'required',
            'jamnya' => 'required',
            // Sesuaikan dengan aturan validasi yang Anda butuhkan
        ]);

        // Simpan data ke database
        Jam::create($validatedData);

        // Redirect dengan pesan sukses
        return redirect()->route('jam.index')->with('success', 'Jam berhasil dibuat!');
    }

    public function show($id)
    {
        // Tampilkan detail jam dengan ID tertentu
        $jam = Jam::findOrFail($id);
        return view('jam.show', compact('jam'));
    }

    public function edit($id)
    {
        // Tampilkan form untuk mengedit jam dengan ID tertentu
        $jam = Jam::findOrFail($id);
        return view('jam.edit', compact('jam'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input dan update jam dengan ID tertentu
        $jam = Jam::findOrFail($id);
        $jam->update($request->all());

        return redirect()->route('jam.index')
            ->with('success', 'Jam berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Hapus jam dengan ID tertentu
        $jam = Jam::findOrFail($id);
        $jam->delete();

        return redirect()->route('jam.index')
            ->with('success', 'Jam berhasil dihapus!');
    }
}
