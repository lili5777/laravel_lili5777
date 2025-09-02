<?php

namespace App\Http\Controllers;

use App\Models\rumah_sakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index()
    {
        $data = rumah_sakit::all();
        return view('rumah_sakit.index', compact('data'));
    }

    public function create()
    {
        return view('rumah_sakit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:rumah_sakits',
            'telepon' => 'required',
        ]);

        rumah_sakit::create($request->all());
        return redirect()->route('rumah-sakit.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $rs = rumah_sakit::findOrFail($id);
        return view('rumah_sakit.edit', compact('rs'));
    }

    public function update(Request $request, $id)
    {
        $rs = rumah_sakit::findOrFail($id);

        $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:rumah_sakits,email,' . $rs->id,
            'telepon' => 'required',
        ]);

        $rs->update($request->all());
        return redirect()->route('rumah-sakit.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroyAjax($id)
    {
        $rs = rumah_sakit::findOrFail($id);
        $rs->delete();

        return response()->json(['success' => true, 'message' => 'Data berhasil dihapus!']);
    }
}
