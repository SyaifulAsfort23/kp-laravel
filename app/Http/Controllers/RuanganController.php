<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditRuanganRequest;
use App\Http\Requests\AddRuanganRequest;
use App\Models\Ruangan;
use Doctrine\DBAL\Schema\View;
use Illuminate\Http\Request;
use App\Http\Controllers\RedirectResponse;


class RuanganController extends Controller
{
    public function index()
    {
        $ruangan = Ruangan::all(); // Misalkan Ruangan adalah model yang sesuai dengan data ruangan Anda
        return view('ruangan.index', compact('ruangan'));
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return response(view('ruangan.create'));
    }

    public function edit($id)
{
    $ruangan = Ruangan::find($id); // Mengambil data ruangan berdasarkan ID
    return view('ruangan.edit', compact('ruangan'));
}

public function update(Request $request, $id)
{
    $ruangan = Ruangan::find($id); // Mengambil data ruangan berdasarkan ID

    // Perbarui data ruangan dengan data dari request
    $ruangan->update([
        'kode_ruangan' => $request->kode_ruangan,
        'nama_ruangan' => $request->nama_ruangan,
        'kapasitas_ruangan' => $request->kapasitas_ruangan,
        'type_ruangan' => $request->type_ruangan,
        // Tambahkan field lainnya sesuai kebutuhan
    ]);

    return redirect()->route('ruangan.index')->with('message', 'Ruangan berhasil diperbarui');
}


public function destroy($id)
{
    $ruangan = Ruangan::find($id); // Mengambil data ruangan berdasarkan ID

    // Hapus data ruangan
    $ruangan->delete();

    return redirect()->route('ruangan.index')->with('message', 'Ruangan berhasil dihapus');
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //validate form
        $this->validate($request, [
            'kode_ruangan'     => 'required',
            'nama_ruangan'     => 'required',
            'kapasitas_ruangan'  => 'required'
        ]);

        //create post
        Ruangan::create([
            'kode_ruangan'     => $request->kode_ruangan,
            'nama_ruangan'     => $request->nama_ruangan,
            'kapasitas_ruangan'  => $request->kapasitas_ruangan,
            'type_ruangan'  => $request->type_ruangan,
        ]);

        //redirect to index
        return redirect()->route('ruangan.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }
    /*
    * show
    *
    * @param  mixed $id
    * @return View
    */
   public function show(string $id)
   {
       //get post by ID
       $post = Ruangan::findOrFail($id);

       //render view with post
       return view('ruangans.show', compact('ruangan'));
   }
}

