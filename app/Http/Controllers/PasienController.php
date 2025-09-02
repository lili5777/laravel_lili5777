<?php

namespace App\Http\Controllers;

use App\Models\pasien;
use App\Models\rumah_sakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = pasien::with('rumahSakit')->get();
        $rumahSakits = rumah_sakit::all();
        return view('pasien.index', compact('pasiens', 'rumahSakits'));
    }

    public function create()
    {
        $rumahSakits = rumah_sakit::all();
        return view('pasien.create', compact('rumahSakits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);

        pasien::create($request->all());
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pasien = pasien::findOrFail($id);
        $rumahSakits = rumah_sakit::all();
        return view('pasien.edit', compact('pasien', 'rumahSakits'));
    }

    public function update(Request $request, $id)
    {
        $pasien = pasien::findOrFail($id);

        $request->validate([
            'nama_pasien' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);

        $pasien->update($request->all());
        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil diperbarui');
    }
    public function destroyAjax($id)
    {
        pasien::destroy($id);
        return response()->json(['message' => 'Data pasien berhasil dihapus']);
    }

    public function filterByRumahSakit($rumahSakitId)
    {
        $pasiens = pasien::where('rumah_sakit_id', $rumahSakitId)->with('rumahSakit')->get();

        $html = '';
        foreach ($pasiens as $p) {
            $html .= '<tr>
                        <td>' . $p->id . '</td>
                        <td>' . $p->nama_pasien . '</td>
                        <td>' . $p->alamat . '</td>
                        <td>' . $p->no_telp . '</td>
                        <td>' . $p->rumahSakit->nama_rumah_sakit . '</td>
                        <td>
                            <a href="' . route('pasien.edit', $p->id) . '" class="btn btn-warning btn-sm">Edit</a>
                            <button class="btn btn-danger btn-sm" onclick="deletePasien(' . $p->id . ')">Hapus</button>
                        </td>
                      </tr>';
        }

        return $html;
    }
}
