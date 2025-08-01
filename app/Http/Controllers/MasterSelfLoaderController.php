<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterSelfLoader;

class MasterSelfLoaderController extends Controller
{
    public function index()
    {
        $data = MasterSelfLoader::all();
        return view('master-self-loader.index', compact('data'));
    }

    public function create()
    {
        return view('master-self-loader.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        MasterSelfLoader::create($request->only('nama'));

        return redirect()->route('master-self-loader.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = MasterSelfLoader::findOrFail($id);
        return view('master-self-loader.show', compact('item'));
    }

    public function edit($id)
    {
        $item = MasterSelfLoader::findOrFail($id);
        return view('master-self-loader.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $item = MasterSelfLoader::findOrFail($id);
        $item->update($request->only('nama'));

        return redirect()->route('master-self-loader.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MasterSelfLoader::findOrFail($id);
        $item->delete();

        return redirect()->route('master-self-loader.index')->with('success', 'Data berhasil dihapus.');
    }
}
