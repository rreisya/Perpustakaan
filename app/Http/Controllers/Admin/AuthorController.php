<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    /**
     * 📄 Menampilkan daftar Author dengan pagination
     */
    public function index()
    {
        $authors = Author::paginate(2);
        return view('pages.admin.author', ['authors' => $authors]);
    }

    /**
     * ➕ Menyimpan Author baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_description' => 'nullable|string',
        ]);

        Author::create($validated);

        return redirect()->route('admin.author')->with('success', 'Author created successfully!');
    }

    /**
     * ✏ Mengupdate Author menggunakan Custom Method dari Model
     */
    public function update(Request $request, $author_id)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_description' => 'nullable|string',
        ]);
        
        // 🔧 Panggil custom method di Model
        $author = Author::updateAuthor($validated, $author_id);

        if ($author) {
            return redirect()->route('admin.author')->with('success', 'Author updated successfully!');
        } else {
            return redirect()->route('admin.author')->with('error', 'Author not found!');
        }
    }

    /**
     * ❌ Menghapus Author menggunakan Custom Method dari Model
     */
    public function destroy($author_id)
    {
        $operation = Author::deleteAuthor($author_id);

        if ($operation) {
            return redirect()->route('admin.author')->with('success', 'Successfully deleted author data');
        } else {
            return redirect()->route('admin.author')->with('error', 'Author not found!');
        }
    }
}