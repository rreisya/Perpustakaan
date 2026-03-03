<?php

namespace App\Livewire\Admin\Author;

use App\Models\Book as ModelsBook;
use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Shelf;
use Livewire\Component;
use Livewire\WithPagination;

class Book extends Component
{
    use WithPagination;

    public $bookName = '';

    // property buat form
    public $book_id, $title, $author_id, $category_id, $publisher_id, $shelf_id;

    // modal state
    public $isModalOpen = false;

    protected $paginationTheme = 'tailwind';

    public function updatingBookName()
    {
        $this->resetPage();
    }

    // open modal (tambah / edit)
    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    // reset form
    private function resetForm()
    {
        $this->book_id = null;
        $this->title = '';
        $this->author_id = '';
        $this->category_id = '';
        $this->publisher_id = '';
        $this->shelf_id = '';
    }

    // tambah buku
    public function store()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id',
            'publisher_id' => 'required|exists:publishers,id',
            'shelf_id' => 'required|exists:shelves,id',
        ]);

        ModelsBook::updateOrCreate(['id' => $this->book_id], [
            'book_name'   => $this->title,
            'author_id'   => $this->author_id,
            'category_id' => $this->category_id,
            'publisher_id'=> $this->publisher_id,
            'shelf_id'    => $this->shelf_id,
        ]);

        session()->flash('success', $this->book_id ? 'Buku berhasil diupdate' : 'Buku berhasil ditambahkan');

        $this->closeModal();
        $this->resetForm();
    }

    // edit buku
    public function edit($id)
    {
        $book = ModelsBook::findOrFail($id);
        $this->book_id = $book->id;
        $this->title = $book->book_name;
        $this->author_id = $book->author_id;
        $this->category_id = $book->category_id;
        $this->publisher_id = $book->publisher_id;
        $this->shelf_id = $book->shelf_id;

        $this->openModal();
    }

    // hapus buku
    public function delete($id)
    {
        ModelsBook::findOrFail($id)->delete();
        session()->flash('success', 'Buku berhasil dihapus');
    }

    public function render()
    {
        $books = ModelsBook::with(['author', 'category', 'publisher', 'shelf'])
            ->when($this->bookName !== '', function ($query) {
                $query->where('book_name', 'like', '%' . $this->bookName . '%');
            })
            ->paginate(5);

        $authors = Author::all();
        $categories = Category::all();
        $publishers = Publisher::all();
        $shelves = Shelf::all();

        return view('livewire.admin.author.book', compact('books', 'authors', 'categories', 'publishers', 'shelves'));
    }
}
