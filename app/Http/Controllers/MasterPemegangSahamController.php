<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterPemegangSaham;

class MasterPemegangSahamController extends Controller
{
    public function index()
    {
        $data = MasterPemegangSaham::all();
        return view('master-pemegang-saham.index', compact('data'));
    }

    public function create()
    {
        return view('master-pemegang-saham.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        MasterPemegangSaham::create([
            'nama' => $request->nama,
        ]);

        return redirect()->route('master-pemegang-saham.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = MasterPemegangSaham::findOrFail($id);
        return view('master-pemegang-saham.show', compact('item'));
    }

    public function edit($id)
    {
        $item = MasterPemegangSaham::findOrFail($id);
        return view('master-pemegang-saham.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $item = MasterPemegangSaham::findOrFail($id);
        $item->update([
            'nama' => $request->nama,
        ]);

        return redirect()->route('master-pemegang-saham.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MasterPemegangSaham::findOrFail($id);
        $item->delete();

        return redirect()->route('master-pemegang-saham.index')->with('success', 'Data berhasil dihapus.');
    }
}
