<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::with('category')->get();
        return view('admin.tools.index', compact('tools'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.tools.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'stock' => 'required|integer|min:0'
        ]);

        Tool::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'stock' => $request->stock
        ]);

        return redirect('/admin/tools')->with('success', 'Alat berhasil ditambahkan');
    }

    public function edit(Tool $tool)
    {
        $categories = Category::all();
        return view('admin.tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, Tool $tool)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'stock' => 'required|integer|min:0'
        ]);

        $tool->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'stock' => $request->stock
        ]);

        return redirect('/admin/tools')->with('success', 'Alat berhasil diupdate');
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();
        return redirect('/admin/tools')->with('success', 'Alat berhasil dihapus');
    }
}
