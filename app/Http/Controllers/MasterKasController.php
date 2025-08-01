<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MasterKas;
class MasterKasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $masterKas = MasterKas::all();
        return view('master-kas.index', compact('masterKas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('master-kas.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        MasterKas::create($request->only('nama'));

        return redirect()->route('master-kas.index')->with('success', 'Data Master Kas berhasil dibuat.');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        $masterKas = MasterKas::findOrFail($id);
        return view('master-kas.show', compact('masterKas'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
         $masterKas = MasterKas::findOrFail($id);
        return view('master-kas.edit', compact('masterKas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
         $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $masterKas = MasterKas::findOrFail($id);
        $masterKas->update($request->only('nama'));

        return redirect()->route('master-kas.index')->with('success', 'Data Master Kas berhasil diupdate.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $masterKas = MasterKas::findOrFail($id);
        $masterKas->delete();

        return redirect()->route('master-kas.index')->with('success', 'Data Master Kas berhasil dihapus.');

    }
}
