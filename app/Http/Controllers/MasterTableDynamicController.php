<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterTableDynamic;
use App\Models\MasterTableDynamicDetail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class MasterTableDynamicController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = MasterTableDynamic::orderBy('created_at', 'desc')->get();
        return view('master-table-dynamic.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('master-table-dynamic.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_caption_table' => 'required|string',
            'details.nama_field_caption' => 'required|array',
            'details.tipe' => 'required|array',
        ]);

        $caption = $request->nama_caption_table;

        $snake = Str::slug($caption, '_');
        $date = now()->format('dmY');
        $random = rand(1000, 9999);

        $namaTable = "x_{$date}_{$random}_{$snake}";

        DB::beginTransaction();
        try {
            $master = MasterTableDynamic::create([
                'nama_caption_table' => $caption,
                'nama_table' => $namaTable,
                'sequense' => 'default_sequence',
            ]);

            $fields = $request->details;
            $count = count($fields['nama_field_caption']);
            $columns = [];
            $detailData = [];
            for ($i = 0; $i < $count; $i++) {
                // 1. Generate nama_field dari caption
                $caption_field = $fields['nama_field_caption'][$i];
                $field = Str::slug($caption_field, '_');
                $tipe = strtoupper($fields['tipe'][$i]);

                // 2. Mapping tipe
                $columnType = match ($tipe) {
                    'STRING' => 'VARCHAR(255)',
                    'NUMERIC' => 'NUMERIC',
                    'DATA' => 'BIGINT',
                    default => 'TEXT',
                };
                 $detailData[] = [
                        'master_table_dynamic_id' => $master->id,
                        'nama_field_caption' => $caption_field,
                        'nama_field' => $field,
                        'tipe' => $tipe,
                        'base_on_table_id' => $fields['base_on_table_id'][$i] ?? null,
                        'base_on_value_field_id' => $fields['base_on_value_field_id'][$i] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    // dd($detailData);
                    

                // 4. Simpan untuk create SQL
                $columns[] = "{$field} {$columnType}";
                
            }
            // dd($detailData);
            MasterTableDynamicDetail::insert($detailData);
               
// dd($columns);
            // 5. Buat dan eksekusi CREATE TABLE
            $columnSql = implode(",\n    ", $columns);
            
            $createSql = "
                CREATE TABLE {$namaTable} (
                    id BIGSERIAL PRIMARY KEY,
                    {$columnSql},
                    custom_id bigint,
                    header_id bigint null,
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL
                );
            ";

            DB::statement($createSql);
            DB::commit();

            return redirect()->route('master-table-dynamics.index')->with('success', 'Tabel berhasil dibuat dan data disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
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
         $master = MasterTableDynamic::findOrFail($id);
         $master->load('details');

        // Return view dengan data
        return view('master-table-dynamic.show', compact('master'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $master = MasterTableDynamic::findOrFail($id);
        $master->load('details');

        // Tampilkan form edit dengan data yang sudah ada
        return view('master-table-dynamic.edit', compact('master'));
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
        $validated = $request->validate([
            'nama_caption_table' => 'required|string',
            'details.nama_field_caption' => 'required|array',
            'details.tipe' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            
            $fields = $request->details;
            $count = count($fields['nama_field_caption']);
            $columns = [];
            $detailData = [];

            for ($i = 0; $i < $count; $i++) {
                $caption_field = $fields['nama_field_caption'][$i];
                $field = Str::slug($caption_field, '_');
                $tipe = strtoupper($fields['tipe'][$i]);

                $columnType = match ($tipe) {
                    'STRING' => 'VARCHAR(255)',
                    'NUMERIC' => 'NUMERIC',
                    'DATA' => 'BIGINT',
                    default => 'TEXT',
                };

                // Tambahkan ke detailData
                $detailData[] = [
                    'master_table_dynamic_id' => $id,
                    'nama_field_caption' => $caption_field,
                    'nama_field' => $field,
                    'tipe' => $tipe,
                    'base_on_table_id' => $fields['base_on_table_id'][$i] ?? null,
                    'base_on_value_field_id' => $fields['base_on_value_field_id'][$i] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Untuk ALTER TABLE
                $columns[] = "{$field} {$columnType}";
            }

            // Insert detail baru
            MasterTableDynamicDetail::insert($detailData);

            // Tambahkan kolom ke tabel
            foreach ($columns as $col) {
                $alterSql = "ALTER TABLE {$request->nama_table} ADD COLUMN {$col};";
                DB::statement($alterSql);
            }

            DB::commit();

            return redirect()->route('master-table-dynamics.index')
                ->with('success', 'Tabel berhasil diupdate dan kolom baru ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return back()->withErrors(['error' => 'Gagal update data: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $master = MasterTableDynamic::findOrFail($id);
        $relatedCount = DB::table('custom_forms')
            ->where('master_table_dynamic_id', $id)
            ->count();

        if ($relatedCount > 0) {
            return redirect()->route('master-table-dynamics.index')
                ->with('success', 'Tidak dapat menghapus data karena ada data terkait di Custom Form.');
            
        }

        DB::beginTransaction();
        try {

            $tableName = $master->nama_table;
            DB::statement("DROP TABLE IF EXISTS {$tableName}");
            DB::table('master_table_dynamic_details')->where('master_table_dynamic_id', $id)->delete();

            // Hapus master table dynamic
            $master->delete();

            DB::commit();

            return redirect()->route('master-table-dynamics.index')
                ->with('success', 'Data berhasil dihapus dan tabel di database juga dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('master-table-dynamics.index')
                ->withErrors(['error' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }
    
    public function getTables()
    {
        $tables = MasterTableDynamic::select('id', 'nama_caption_table')->get();
        return response()->json(['tables' => $tables]);
    }

    public function getFields($tableId)
    {
        $fields = MasterTableDynamicDetail::where('master_table_dynamic_id', $tableId)
            ->select('id', 'nama_field_caption')
            ->get();

        return response()->json(['fields' => $fields]);
    }
    public function getTablesData($id)
    {
        $tables = MasterTableDynamic::where('id', '!=', $id)
        ->select('id', 'nama_caption_table')
        ->get();
        return response()->json(['tables' => $tables]);
    }
}
