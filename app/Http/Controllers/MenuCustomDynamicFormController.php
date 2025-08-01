<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MasterModuleCategory; // <-- ini penting
use App\Models\CustomForm;
use App\Models\FieldCustomForm; // <-- ini penting
use App\Models\MasterTableDynamic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class MenuCustomDynamicFormController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexDynamicMenu(Request $request)
    {
        $groupModuleId = $request->query('groupmodule');
        $menuId = $request->query('menu');

        $category = MasterModuleCategory::findOrFail($groupModuleId);
        $form = CustomForm::with(['fieldCustomForms', 'category', 'masterTable'])
        ->where('id', $menuId)
        ->where('master_module_category_id', $groupModuleId)
        ->firstOrFail();

        $tableName = $form->masterTable->nama_table; 
 
        if (!Schema::hasTable($tableName)) {
            abort(404, 'Table tidak ditemukan');
           
        }

        $results = DB::table($tableName)
        ->where('custom_id', $menuId)
        ->get(); 

        
        $objects = $results->map(function ($item) {
            return (array) $item; 
        })->toArray();
        // dd( $objects);

        return view('menu-custom-dynamic-form.index', compact('category', 'form', 'objects'));
    }
    public function createDynamicMenu(Request $request){
        $groupModuleId = $request->query('groupmodule');
        $menuId = $request->query('menu');

        $category = MasterModuleCategory::findOrFail($groupModuleId);
        $form = CustomForm::with(['fieldCustomForms', 'category', 'masterTable'])
        ->where('id', $menuId)
        ->where('master_module_category_id', $groupModuleId)
        ->firstOrFail();

        return view('menu-custom-dynamic-form.create', compact('category', 'form'));
    }
    public function storeDynamicMenu(Request $request)
    {
        $groupModuleId = $request->query('groupmodule');
        $menuId = $request->query('menu');

        // Ambil data form dan tabel terkait
        $form = CustomForm::with(['fieldCustomForms', 'masterTable'])
            ->where('id', $menuId)
            ->where('master_module_category_id', $groupModuleId)
            ->firstOrFail();

        $tableName = $form->masterTable->nama_table;

        if (!Schema::hasTable($tableName)) {
            abort(404, 'Tabel tidak ditemukan');
        }
        $dataToInsert = [];

        foreach ($form->fieldCustomForms as $field) {
            if ($field->f_hidden == 'Y') {
                continue;
            }

            $fieldName = $field->field_name;
            $value = $request->input($fieldName);

            $dataToInsert[$fieldName] = $value;
        }

        $dataToInsert['custom_id'] = $menuId;
        $dataToInsert['created_at'] = now();

        DB::table($tableName)->insert($dataToInsert);

        return redirect()->route('menucustomdynamic.indexDynamicMenu', [
            'groupmodule' => $groupModuleId,
            'menu' => $menuId
        ])->with('success', 'Data berhasil disimpan.');
    }

    public function editDynamicMenu(Request $request, $id)
    {
        $groupModuleId = $request->query('groupmodule');
        $menuId = $request->query('menu');

        $form = CustomForm::with(['fieldCustomForms', 'category', 'masterTable'])
            ->where('id', $menuId)
            ->where('master_module_category_id', $groupModuleId)
            ->firstOrFail();

        $tableName = $form->masterTable->nama_table;

        if (!Schema::hasTable($tableName)) {
            abort(404, 'Tabel tidak ditemukan');
        }

        $data = DB::table($tableName)->where('id', $id)->first();
        if (!$data) {
            abort(404, 'Data tidak ditemukan');
        }

        return view('menu-custom-dynamic-form.edit', [
            'form' => $form,
            'data' => (array) $data,
            'category' => $form->category,
            'id' => $id,
        ]);
    }
    public function updateDynamicMenu(Request $request)
    {
        $groupModuleId = $request->query('groupmodule');
        $menuId = $request->query('menu');
        $id = $request->input('id');

        // Ambil form dan field terkait
        $form = CustomForm::with(['fieldCustomForms', 'masterTable'])
            ->where('id', $menuId)
            ->where('master_module_category_id', $groupModuleId)
            ->firstOrFail();

        $tableName = $form->masterTable->nama_table;

        if (!Schema::hasTable($tableName)) {
            abort(404, 'Tabel tidak ditemukan');
        }

        // Siapkan array data yang akan di-update
        $dataToUpdate = [];

        foreach ($form->fieldCustomForms as $field) {
            if ($field->f_hidden == 'Y' || $field->f_readonly == 'Y') {
                continue; // Lewati field hidden atau readonly
            }

            $fieldName = $field->field_name;
            $value = $request->input($fieldName);

            $dataToUpdate[$fieldName] = $value;
        }

        $dataToUpdate['updated_at'] = now();

        DB::table($tableName)
            ->where('id', $id)
            ->update($dataToUpdate);

        return redirect()->route('menucustomdynamic.indexDynamicMenu', [
            'groupmodule' => $groupModuleId,
            'menu' => $menuId
        ])->with('success', 'Data berhasil diperbarui.');
    }
    public function showDynamicMenu(Request $request, $id)
    {
        $groupModuleId = $request->query('groupmodule');
        $menuId = $request->query('menu');

        $form = CustomForm::with(['fieldCustomForms', 'category', 'masterTable'])
            ->where('id', $menuId)
            ->where('master_module_category_id', $groupModuleId)
            ->firstOrFail();

        $tableName = $form->masterTable->nama_table;

        if (!Schema::hasTable($tableName)) {
            abort(404, 'Tabel tidak ditemukan');
        }

        $data = DB::table($tableName)->where('id', $id)->first();
        if (!$data) {
            abort(404, 'Data tidak ditemukan');
        }

        return view('menu-custom-dynamic-form.show', [
            'form' => $form,
            'data' => (array) $data,
            'category' => $form->category,
            'id' => $id,
        ]);
    }
    public function deleteDynamicMenu(Request $request, $id)
    {
        $groupModuleId = $request->query('groupmodule');
        $menuId = $request->query('menu');

        // Ambil form dan field customnya
        $form = CustomForm::with(['fieldCustomForms', 'masterTable'])
            ->where('id', $menuId)
            ->where('master_module_category_id', $groupModuleId)
            ->firstOrFail();

        // Cek apakah ada field dengan type 'DATA'
        $hasDataType = $form->fieldCustomForms->contains(function($field) {
            return strtoupper($field->type) === 'DATA';
        });

        if ($hasDataType) {
            // Jika ada, lakukan sesuatu sebelum delete
            // Contoh: abort atau validasi custom
            return redirect()->back()->with('error', 'Tidak bisa menghapus data karena ada field bertipe DATA.');
        }

        $tableName = $form->masterTable->nama_table;

        if (!Schema::hasTable($tableName)) {
            abort(404, 'Tabel tidak ditemukan');
        }

        // Hapus data berdasarkan id
        DB::table($tableName)->where('id', $id)->delete();

        return redirect()->route('menucustomdynamic.indexDynamicMenu', [
            'groupmodule' => $groupModuleId,
            'menu' => $menuId
        ])->with('success', 'Data berhasil dihapus.');
    }

}
