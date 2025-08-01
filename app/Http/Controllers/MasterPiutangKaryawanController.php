<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterPiutangKaryawan;

class MasterPiutangKaryawanController extends Controller
{
    public function index()
    {
        $data = MasterPiutangKaryawan::all();
        return view('master-piutang-karyawan.index', compact('data'));
    }

    public function create()
    {
        return view('master-piutang-karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        MasterPiutangKaryawan::create($request->only('nama'));

        return redirect()->route('master-piutang-karyawan.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = MasterPiutangKaryawan::findOrFail($id);
        return view('master-piutang-karyawan.show', compact('item'));
    }

    public function edit($id)
    {
        $item = MasterPiutangKaryawan::findOrFail($id);
        return view('master-piutang-karyawan.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $item = MasterPiutangKaryawan::findOrFail($id);
        $item->update($request->only('nama'));

        return redirect()->route('master-piutang-karyawan.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MasterPiutangKaryawan::findOrFail($id);
        $item->delete();

        return redirect()->route('master-piutang-karyawan.index')->with('success', 'Data berhasil dihapus.');
    }
}
