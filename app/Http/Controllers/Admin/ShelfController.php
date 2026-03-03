<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shelf;

class ShelfController extends Controller
{
    /**
     * 📄 Menampilkan daftar Shelf dengan pagination
     */
    public function index()
    {
        $shelfs = Shelf::paginate(2);
        return view('pages.admin.shelf', ['shelfs' => $shelfs]);
    }

    /**
     * ➕ Menyimpan Shelf baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shelf_name' => 'required|string|max:255',
            'shelf_position' => 'string',
        ]);

        Shelf::create($validated);

        return redirect()->route('admin.shelf')->with('success', 'Shelf created successfully!');
    }

    /**
     * ✏ Mengupdate Shelf menggunakan Custom Method dari Model
     */
    public function update(Request $request, $shelf_id)
    {
        $validated = $request->validate([
            'shelf_name' => 'required|string|max:255',
            'shelf_position' => 'nullable|string',
        ]);
        
        // 🔧 Panggil custom method di Model
        $shelf = Shelf::updateShelf($validated, $shelf_id);

        if ($shelf) {
            return redirect()->route('admin.shelf')->with('success', 'Shelf updated successfully!');
        } else {
            return redirect()->route('admin.shelf')->with('error', 'Shelf not found!');
        }
    }

    /**
     * ❌ Menghapus Shelf menggunakan Custom Method dari Model
     */
    public function destroy($shelf_id)
    {
        $operation = Shelf::deleteShelf($shelf_id);

        if ($operation) {
            return redirect()->route('admin.shelf')->with('success', 'Successfully deleted shelf data');
        } else {
            return redirect()->route('admin.shelf')->with('error', 'Shelf not found!');
        }
    }
}
