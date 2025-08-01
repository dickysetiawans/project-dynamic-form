<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterPiutangUsaha;

class MasterPiutangUsahaController extends Controller
{
    public function index()
    {
        $data = MasterPiutangUsaha::all();
        return view('master-piutang-usaha.index', compact('data'));
    }

    public function create()
    {
        return view('master-piutang-usaha.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        MasterPiutangUsaha::create($request->only('nama'));

        return redirect()->route('master-piutang-usaha.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = MasterPiutangUsaha::findOrFail($id);
        return view('master-piutang-usaha.show', compact('item'));
    }

    public function edit($id)
    {
        $item = MasterPiutangUsaha::findOrFail($id);
        return view('master-piutang-usaha.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $item = MasterPiutangUsaha::findOrFail($id);
        $item->update($request->only('nama'));

        return redirect()->route('master-piutang-usaha.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MasterPiutangUsaha::findOrFail($id);
        $item->delete();

        return redirect()->route('master-piutang-usaha.index')->with('success', 'Data berhasil dihapus.');
    }
}
