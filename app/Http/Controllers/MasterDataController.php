<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterData;
use Illuminate\Support\Facades\DB;
class MasterDataController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $masterData = MasterData::select('id', 'kas','bank', 'created_at')
                       ->orderBy('created_at', 'desc') // terbaru duluan
                       ->get();
        return view('master-data.index', compact('masterData'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function doSave($request, $id)
    {
        $validated = $request->validate([
            'kas' => 'required|string',
            'bank' => 'required|string',
            'piutang_usaha' => 'nullable|string',
            'piutang_pemegang_saham' => 'nullable|string',
            'progress_penjualan' => 'nullable|string',
            'piutang_self_loader' => 'nullable|string',
            'piutang_karyawan' => 'nullable|string',
            'piutang_lain_lain' => 'nullable|string',
            'pengambilan_sementara' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            if ($id === null) {
                MasterData::create($validated);
            } else {
                $data = MasterData::findOrFail($id);
                $data->update($validated);
            }
            DB::commit();
            return redirect()->route('master-data.index')->with('success', 'Data berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }
    public function create()
    {
         return view('master-data.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return $this->doSave($request, null);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $masterData = MasterData::findOrFail($id);
        return view('master-data.show', compact('masterData'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $masterData = MasterData::findOrFail($id);

        return view('master-data.edit', compact('masterData'));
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
        return $this->doSave($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $masterData = MasterData::findOrFail($id);
        $masterData->delete();

        return redirect()->route('master-data.index')->with('success', 'Master data berhasil dihapus.');
    }
}
