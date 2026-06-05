<?php

namespace App\Livewire;

use App\Models\Book;
use Livewire\Component;
use Livewire\WithPagination;

class BookFilter extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $selectedTypes = [];
    public $sort = '';

    protected $queryString = [
        'search' => ['as' => 'q'],
        'category',
        'selectedTypes' => ['as' => 'type'],
        'sort',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function updatingSelectedTypes()
    {
        $this->resetPage();
    }

    public function updatingSort()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'category', 'selectedTypes', 'sort']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Book::query();

        if (!empty($this->search)) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('designation', 'like', "%{$search}%")
                  ->orWhere('auteur', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($this->category)) {
            $query->where('categorie', $this->category);
        }

        if (!empty($this->selectedTypes)) {
            $query->whereIn('type', $this->selectedTypes);
        }

        if (!empty($this->sort)) {
            if ($this->sort === 'Titre') {
                $query->orderBy('designation', 'asc');
            } elseif ($this->sort === 'Prix') {
                $query->orderBy('prix', 'asc');
            } elseif ($this->sort === 'Date') {
                $query->orderBy('created_at', 'desc');
            } elseif ($this->sort === 'Auteur') {
                $query->orderBy('auteur', 'asc');
            }
        }

        $books = $query->paginate(3);
        $categories = Book::select('categorie')->distinct()->pluck('categorie');
        $types = ['Image', 'Video', 'Text', 'Audio'];

        return view('livewire.book-filter', compact('books', 'categories', 'types'));
    }
}
