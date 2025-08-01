<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterPengambilanSementara;

class MasterPengambilanSementaraController extends Controller
{
    public function index()
    {
        $data = MasterPengambilanSementara::all();
        return view('master-pengambilan-sementara.index', compact('data'));
    }

    public function create()
    {
        return view('master-pengambilan-sementara.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        MasterPengambilanSementara::create($request->only('nama'));

        return redirect()->route('master-pengambilan-sementara.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = MasterPengambilanSementara::findOrFail($id);
        return view('master-pengambilan-sementara.show', compact('item'));
    }

    public function edit($id)
    {
        $item = MasterPengambilanSementara::findOrFail($id);
        return view('master-pengambilan-sementara.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $item = MasterPengambilanSementara::findOrFail($id);
        $item->update($request->only('nama'));

        return redirect()->route('master-pengambilan-sementara.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MasterPengambilanSementara::findOrFail($id);
        $item->delete();

        return redirect()->route('master-pengambilan-sementara.index')->with('success', 'Data berhasil dihapus.');
    }
}
