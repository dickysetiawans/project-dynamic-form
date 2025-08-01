<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterModuleCategory;
use Illuminate\Support\Facades\DB;

class MasterModuleCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = MasterModuleCategory::latest()->get();
        return view('master-module-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master-module-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_category' => 'required|string|max:255',
        ]);

        MasterModuleCategory::create($validated);

        return redirect()->route('master-module-categorys.index')
                         ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = MasterModuleCategory::findOrFail($id);
        return view('master-module-categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = MasterModuleCategory::findOrFail($id);
        return view('master-module-categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_category' => 'required|string|max:255',
        ]);

        $category = MasterModuleCategory::findOrFail($id);
        $category->update($validated);

        return redirect()->route('master-module-categorys.index')
                         ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $category = MasterModuleCategory::findOrFail($id);
        $relatedCount = DB::table('custom_forms')
            ->where('master_module_category_id', $id)
            ->count();

        if ($relatedCount > 0) {
            return redirect()->route('master-module-categorys.index')
                ->with('success', 'Tidak dapat menghapus data karena ada data terkait di Custom Form.');
            
        }
        $category->delete();

        return redirect()->route('master-module-categorys.index')
                         ->with('success', 'Kategori berhasil dihapus.');
    }
}
