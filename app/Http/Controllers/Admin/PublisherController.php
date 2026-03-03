<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Publisher;

class PublisherController extends Controller
{
    /**
     * 📄 Menampilkan daftar Publisher dengan pagination
     */
    public function index()
    {
        $publishers = Publisher::paginate(2);
        return view('pages.admin.publisher', ['publishers' => $publishers]);
    }

    /**
     * ➕ Menyimpan Publisher baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'publisher_name' => 'required|string|max:255',
            'publisher_description' => 'nullable|string',
        ]);

        Publisher::create($validated);

        return redirect()->route('admin.publisher')->with('success', 'Publisher created successfully!');
    }

    /**
     * ✏ Mengupdate Publisher menggunakan Custom Method dari Model
     */
    public function update(Request $request, $publisher_id)
    {
        $validated = $request->validate([
            'publisher_name' => 'required|string|max:255',
            'publisher_description' => 'nullable|string',
        ]);
        
        // 🔧 Panggil custom method di Model
        $publisher = Publisher::updatePublisher($validated, $publisher_id);

        if ($publisher) {
            return redirect()->route('admin.publisher')->with('success', 'Publisher updated successfully!');
        } else {
            return redirect()->route('admin.publisher')->with('error', 'Publisher not found!');
        }
    }

    /**
     * ❌ Menghapus Publisher menggunakan Custom Method dari Model
     */
    public function destroy($publisher_id)
    {
        $operation = Publisher::deletePublisher($publisher_id);

        if ($operation) {
            return redirect()->route('admin.publisher')->with('success', 'Successfully deleted publisher data');
        } else {
            return redirect()->route('admin.publisher')->with('error', 'Publisher not found!');
        }
    }
}
