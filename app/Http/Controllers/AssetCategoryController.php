<?php

namespace App\Http\Controllers;

use App\Models\AssetCategory;
use Illuminate\Http\Request;

class AssetCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = AssetCategory::latest()->paginate(15);
        return view('asset-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('asset-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:asset_categories,code',
            'description' => 'nullable|string',
        ]);

        AssetCategory::create($request->all());

        return redirect()->route('asset-categories.index')->with('success', 'Kategori aset berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(AssetCategory $assetCategory)
    {
        $assetCategory->load('assets');
        return view('asset-categories.show', compact('assetCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AssetCategory $assetCategory)
    {
        return view('asset-categories.edit', compact('assetCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetCategory $assetCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:asset_categories,code,' . $assetCategory->id,
            'description' => 'nullable|string',
        ]);

        $assetCategory->update($request->all());

        return redirect()->route('asset-categories.index')->with('success', 'Kategori aset berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AssetCategory $assetCategory)
    {
        // Check if category has assets
        if ($assetCategory->assets()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus kategori yang memiliki aset');
        }

        $assetCategory->delete();
        return redirect()->route('asset-categories.index')->with('success', 'Kategori aset berhasil dihapus');
    }
}
