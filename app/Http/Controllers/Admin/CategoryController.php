<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * 📄 Menampilkan daftar Category dengan pagination
     */
    public function index()
    {
        $categories = Category::paginate(2);
        return view('pages.admin.category', ['categories' => $categories]);
    }

    /**
     * ➕ Menyimpan Category baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'category_description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->route('admin.category')->with('success', 'Category created successfully!');
    }

    /**
     * ✏ Mengupdate Category menggunakan Custom Method dari Model
     */
    public function update(Request $request, $category_id)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'category_description' => 'nullable|string',
        ]);
        
        // 🔧 Panggil custom method di Model
        $category = Category::updateCategory($validated, $category_id);

        if ($category) {
            return redirect()->route('admin.category')->with('success', 'Category updated successfully!');
        } else {
            return redirect()->route('admin.category')->with('error', 'Category not found!');
        }
    }

    /**
     * ❌ Menghapus Category menggunakan Custom Method dari Model
     */
    public function destroy($category_id)
    {
        $operation = Category::deleteCategory($category_id);

        if ($operation) {
            return redirect()->route('admin.category')->with('success', 'Successfully deleted category data');
        } else {
            return redirect()->route('admin.category')->with('error', 'Category not found!');
        }
    }
}
