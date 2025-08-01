<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectMaterialDetail;
use App\Models\ProjectPembayaranDetail;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $mode = "notGenral";
    public function index()
    {
         $projects = Project::select('id', 'project_name', 'created_at')
                       ->orderBy('created_at', 'desc') // terbaru duluan
                       ->get();
        return view('project.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('project.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   public function doSave($request, $id)
    {
       
        $request->validate([
            'project_name' => 'required|string',
            'total_nilai_kontrak' => 'required|numeric|min:1',
            'percent_retensi' => 'nullable|numeric|min:0|max:100',
            'harga_retensi' => 'nullable|numeric|min:0',
            'percent_material' => 'nullable|numeric|min:0|max:100',
            'harga_material' => 'nullable|numeric|min:0',
            'percent_jasa' => 'nullable|numeric|min:0|max:100',
            'harga_jasa' => 'nullable|numeric|min:0',
            'percent_dp' => 'nullable|numeric|min:0|max:100',
            'harga_dp' => 'nullable|numeric|min:0',

            'detail_pembayaran.*.nama_pembayaran' => 'nullable|string',
            'detail_pembayaran.*.percent_pembayaran' => 'nullable|numeric|min:0|max:100',
            'detail_pembayaran.*.harga_pembayaran' => 'nullable|numeric|min:0',
            'detail_pembayaran.*.pot_dp' => 'nullable|numeric|min:0',
            'detail_pembayaran.*.dpp' => 'nullable|numeric|min:0',
            'detail_pembayaran.*.percent_ppn' => 'nullable|numeric|min:0|max:100',
            'detail_pembayaran.*.ppn_k' => 'nullable|numeric|min:0',

            'detail_material.*.nama_material' => 'nullable|string',
            'detail_material.*.harga_material' => 'nullable|numeric|min:0',
        ]);

        // Parsing detail pembayaran
        $detailPembayaran = [];
        if ($request->detail_pembayaran) {
            foreach ($request->detail_pembayaran as $row) {
                if (!empty($row['nama_pembayaran'])) {
                    $detailPembayaran[] = [
                        'nama_pembayaran' => $row['nama_pembayaran'],
                        'percent_pembayaran' => $row['percent_pembayaran'] ?? 0,
                        'harga_pembayaran' => $row['harga_pembayaran'] ?? 0,
                        'pot_dp' => $row['pot_dp'] ?? 0,
                        'dpp' => $row['dpp'] ?? 0,
                        'percent_ppn' => $row['percent_ppn'] ?? 0,
                        'ppn_k' => $row['ppn_k'] ?? 0,
                    ];
                }
            }
        }

            // Parse data material
            $detailMaterial = [];
            if ($request->detail_material) {
                foreach ($request->detail_material as $row) {
                    if (!empty($row['nama_material'])) {
                        $detailMaterial[] = [
                            'nama_material' => $row['nama_material'],
                            'harga_material' => $row['harga_material'] ?? 0,
                        ];
                    }
                }
            }

            if ($id === null) {
                DB::beginTransaction();
                try {
                    // Simpan project utama
                    $project = Project::create([
                        'project_name' => $request->project_name,
                        'total_nilai_kontrak' => $request->total_nilai_kontrak,
                        'percent_retensi' => $request->percent_retensi,
                        'harga_retensi' => $request->harga_retensi,
                        'percent_material' => $request->percent_material,
                        'harga_material' => $request->harga_material,
                        'percent_jasa' => $request->percent_jasa,
                        'harga_jasa' => $request->harga_jasa,
                        'percent_dp' => $request->percent_dp,
                        'harga_dp' => $request->harga_dp,
                    ]);

                    // Simpan detail pembayaran
                    foreach ($detailPembayaran as $item) {
                        ProjectPembayaranDetail::create([
                            'project_id' => $project->id,
                            'keterangan' => $item['nama_pembayaran'],
                            'percent_pembayaran' => $item['percent_pembayaran'],
                            'harga_pembayaran' => $item['harga_pembayaran'],
                            'pot_dp' => $item['pot_dp'],
                            'dpp' => $item['dpp'],
                            'percent_ppn' => $item['percent_ppn'],
                            'ppn_k' => $item['ppn_k'],
                        ]);
                    }

                    // Simpan detail material
                    foreach ($detailMaterial as $item) {
                        ProjectMaterialDetail::create([
                            'project_id' => $project->id,
                            'nama_material' => $item['nama_material'],
                            'harga_pembayaran' => $item['harga_material'], // field-nya `harga_pembayaran` sesuai model
                        ]);
                    }

                    DB::commit();
                    return redirect()->route('projects.index')->with('success', 'Project berhasil di tambahkan.');
                } catch (\Exception $e) {
                    DB::rollBack();
                    return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
                }
            }else{
                // UPDATE:
                $project = Project::findOrFail($id);
                $project->update([
                    'project_name' => $request->project_name,
                    'total_nilai_kontrak' => $request->total_nilai_kontrak,
                    'percent_retensi' => $request->percent_retensi,
                    'harga_retensi' => $request->harga_retensi,
                    'percent_material' => $request->percent_material,
                    'harga_material' => $request->harga_material,
                    'percent_jasa' => $request->percent_jasa,
                    'harga_jasa' => $request->harga_jasa,
                    'percent_dp' => $request->percent_dp,
                    'harga_dp' => $request->harga_dp,

                ]);

                // Hapus detail lama
                ProjectPembayaranDetail::where('project_id', $project->id)->delete();
                ProjectMaterialDetail::where('project_id', $project->id)->delete();

                // Tambah ulang detail
                foreach ($detailPembayaran as $item) {
                    ProjectPembayaranDetail::create([
                        'project_id' => $project->id,
                        'keterangan' => $item['nama_pembayaran'],
                        'percent_pembayaran' => $item['percent_pembayaran'],
                        'harga_pembayaran' => $item['harga_pembayaran'],
                        'pot_dp' => $row['pot_dp'] ?? 0,
                        'dpp' => $row['dpp'] ?? 0,
                        'percent_ppn' => $row['percent_ppn'] ?? 0,
                        'ppn_k' => $row['ppn_k'] ?? 0,
                    ]);
                }

                foreach ($detailMaterial as $item) {
                    ProjectMaterialDetail::create([
                        'project_id' => $project->id,
                        'nama_material' => $item['nama_material'],
                        'harga_pembayaran' => $item['harga_material'],
                    ]);
                }

                return redirect()->route('projects.index')->with('success', 'Project berhasil diperbarui.');
            }
    }

    public function store(Request $request)
    {
        //
         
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
        $project = Project::with(['detail_pembayaran', 'detail_material'])->findOrFail($id);
        return view('project.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $project = Project::with(['detail_pembayaran', 'detail_material'])->findOrFail($id);
        return view('project.edit', compact('project'));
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
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project berhasil dihapus.');
    }

    
}
