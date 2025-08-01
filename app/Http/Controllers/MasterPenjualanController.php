<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterPenjualan;

class MasterPenjualanController extends Controller
{
    public function index()
    {
        $data = MasterPenjualan::all();
        return view('master-penjualan.index', compact('data'));
    }

    public function create()
    {
        return view('master-penjualan.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        MasterPenjualan::create($request->only('nama'));

        return redirect()->route('master-penjualan.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = MasterPenjualan::findOrFail($id);
        return view('master-penjualan.show', compact('item'));
    }

    public function edit($id)
    {
        $item = MasterPenjualan::findOrFail($id);
        return view('master-penjualan.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $item = MasterPenjualan::findOrFail($id);
        $item->update($request->only('nama'));

        return redirect()->route('master-penjualan.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MasterPenjualan::findOrFail($id);
        $item->delete();

        return redirect()->route('master-penjualan.index')->with('success', 'Data berhasil dihapus.');
    }
}
