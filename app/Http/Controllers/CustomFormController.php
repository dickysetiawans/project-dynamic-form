<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomForm;
use App\Models\FieldCustomForm;
use App\Models\MasterModuleCategory;
use App\Models\MasterTableDynamic;
use App\Models\MasterTableDynamicDetail;
use Illuminate\Support\Facades\DB;
class CustomFormController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data = CustomForm::with('category')->latest()->get();
        return view('custom-form.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $data = MasterModuleCategory::all(); 
        $table = MasterTableDynamic::all(); 
        return view('custom-form.create', compact('data', 'table'));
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
        // dd($request);
         $request->validate([
            'form_name' => 'required|string',
            'template_mode' => 'required|string',
            'master_module_category_id' => 'required',
            'master_table_dynamic_id' => 'required',
           
            'detail' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $formId = DB::table('custom_forms')->insertGetId([
                'form_name' => $request->form_name,
                'template_mode' => $request->template_mode,
                'master_module_category_id' => $request->master_module_category_id,
                'master_table_dynamic_id' => $request->master_table_dynamic_id,
                'f_active' => $request->f_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);


                
                foreach ($request->detail as $item) {
                    FieldCustomForm::create([
                        'custom_id' => $formId,
                        'field_caption' => $item['field_caption'] ?? '',
                        'field_name' => $item['field_name'] ?? '',
                        'type' => $item['type'] ,
                        'f_readonly' => $item['f_readonly'] ?? 'N',
                        'f_hidden' => $item['f_hidden'] ?? 'N',
                        'f_show_in_list' => $item['f_show_in_list'] ?? 'N',
                    ]);
                }
                DB::commit();
            return redirect()->route('custom-form.index')->with('success', 'Data berhasil di simpan');
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollBack();
             dd($e->getMessage());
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
        $data = CustomForm::with([
            'fieldCustomForms',
            'category',
            'masterTable',
        ])->findOrFail($id);
        return view('custom-form.show', compact('data'));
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
         $data = CustomForm::with([
            'fieldCustomForms',
            'category',
            'masterTable',
        ])->findOrFail($id);
        return view('custom-form.edit', compact('data'));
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
            'f_active' => 'in:Y,N',
            'detail' => 'required|array',
            'detail.*.field_caption' => 'required|string',
            'detail.*.f_readonly' => 'in:Y,N',
            'detail.*.f_show_in_list' => 'in:Y,N',
        ]);

        DB::beginTransaction();

        try {
            // Update field "active" dan table
            $form = CustomForm::findOrFail($id);
            $form->update([
                'f_active' => $request->f_active,
                
            ]);

            // Update detail field
            foreach ($request->detail as $index => $item) {
                $field = FieldCustomForm::where('custom_id', $form->id)
                                        ->where('field_name', $item['field_name'])
                                        ->first();

                if ($field) {
                    $field->update([
                        'field_caption' => $item['field_caption'],
                        'f_readonly' => $item['f_readonly'] ?? 'N',
                        'f_show_in_list' => $item['f_show_in_list'] ?? 'N',
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('custom-form.index')->with('success', 'Berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal update: ' . $e->getMessage()]);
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
        //
    }

    public function getDynamicFields($id)
    {
        $fields = MasterTableDynamicDetail::where('master_table_dynamic_id', $id)->get();

        return response()->json($fields);
    }
}
