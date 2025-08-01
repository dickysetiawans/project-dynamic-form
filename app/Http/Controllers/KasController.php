<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class KasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kas = Kas::select('id', 'tanggal','jenis','kategori','jumlah','deskripsi', 'created_at')
                       ->orderBy('created_at', 'desc') // terbaru duluan
                       ->get();

        $totalSaldo = 0;
        foreach ($kas as $result) {
            if ($result->jenis === 'Masuk') {
                $totalSaldo += $result->jumlah;
            } elseif ($result->jenis === 'Keluar') {
                $totalSaldo -= $result->jumlah;
            }
        }

        return view('kas.index', compact('kas', 'totalSaldo'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function doSave($request, $id)
    {
        if ($id === null) {
            $validated = $request->validate([
                'tanggal' => 'required|date',
                'jenis' => 'required|string',
                'kategori' => 'required|string',
                'deskripsi' => 'required|string|max:512',
                'jumlah' => 'required|integer',
                'bukti_foto' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            ]);

            // foto
            if ($request->hasFile('bukti_foto')) {

                $file = $request->file('bukti_foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/kas', $filename, 'public');
                $validated['bukti_foto'] = $path;

            }
            DB::beginTransaction();
            try {
                Kas::create($validated);
                DB::commit();
                return redirect()->route('kas.index')->with('success', 'Data kas berhasil disimpan.');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
            }
         }else{
            $kas = Kas::findOrFail($id);
            $validated = $request->validate([
                'tanggal' => 'required|date',
                'jenis' => 'required|string',
                'kategori' => 'required|string',
                'deskripsi' => 'required|string|max:512',
                'jumlah' => 'required|integer',
                'bukti_foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            ]);

            if ($request->hasFile('bukti_foto')) {

                if ($kas->bukti_foto && Storage::disk('public')->exists($kas->bukti_foto)) {
                    Storage::disk('public')->delete($kas->bukti_foto);

                }
                $file = $request->file('bukti_foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/kas', $filename, 'public');
                $validated['bukti_foto'] = $path;

            } else {
                $validated['bukti_foto'] = $kas->bukti_foto;

            }

            DB::beginTransaction();
            
            try {

                $kas->update($validated);
                DB::commit();
                return redirect()->route('kas.index')->with('success', 'Data kas berhasil diperbarui.');
            } catch (\Exception $e) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
            }
            
        }
    }
    public function create()
    {
        return view('kas.create');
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
        $kas = Kas::findOrFail($id);
        return view('kas.show', compact('kas'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
       $kas = Kas::findOrFail($id);
        return view('kas.edit', compact('kas'));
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
        $kas = Kas::findOrFail($id);
        $kas->delete();

        return redirect()->route('master-data.index')->with('success', 'Kas berhasil dihapus.');
    }
}
