<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterBank;

class MasterBankController extends Controller
{
    public function index()
    {
        $masterBanks = MasterBank::all();
        return view('master-bank.index', compact('masterBanks'));
    }

    public function create()
    {
        return view('master-bank.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:50',
        ]);

        MasterBank::create([
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
        ]);

        return redirect()->route('master-bank.index')->with('success', 'Data Master Bank berhasil ditambahkan.');
    }

    public function show($id)
    {
        $masterBank = MasterBank::findOrFail($id);
        return view('master-bank.show', compact('masterBank'));
    }

    public function edit($id)
    {
        $masterBank = MasterBank::findOrFail($id);
        return view('master-bank.edit', compact('masterBank'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:50',
        ]);

        $masterBank = MasterBank::findOrFail($id);
        $masterBank->update([
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
        ]);

        return redirect()->route('master-bank.index')->with('success', 'Data Master Bank berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $masterBank = MasterBank::findOrFail($id);
        $masterBank->delete();

        return redirect()->route('master-bank.index')->with('success', 'Data Master Bank berhasil dihapus.');
    }
}
