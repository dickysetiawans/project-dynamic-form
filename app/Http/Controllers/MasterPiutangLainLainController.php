<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterPiutangLainLain;

class MasterPiutangLainLainController extends Controller
{
    public function index()
    {
        $data = MasterPiutangLainLain::all();
        return view('master-piutang-lain-lain.index', compact('data'));
    }

    public function create()
    {
        return view('master-piutang-lain-lain.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        MasterPiutangLainLain::create($request->only('nama'));

        return redirect()->route('master-piutang-lain-lain.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = MasterPiutangLainLain::findOrFail($id);
        return view('master-piutang-lain-lain.show', compact('item'));
    }

    public function edit($id)
    {
        $item = MasterPiutangLainLain::findOrFail($id);
        return view('master-piutang-lain-lain.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $item = MasterPiutangLainLain::findOrFail($id);
        $item->update($request->only('nama'));

        return redirect()->route('master-piutang-lain-lain.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MasterPiutangLainLain::findOrFail($id);
        $item->delete();

        return redirect()->route('master-piutang-lain-lain.index')->with('success', 'Data berhasil dihapus.');
    }
}
