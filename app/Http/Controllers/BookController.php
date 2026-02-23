<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
{
    $q = $request->query('q');

    $books = \App\Models\Book::query()
        ->when($q, function ($query) use ($q) {
            $query->where('title', 'like', "%{$q}%")
                  ->orWhere('author', 'like', "%{$q}%")
                  ->orWhere('isbn', 'like', "%{$q}%");
        })
        ->latest()
        ->get();

    return view('books.index', compact('books', 'q'));
}



    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn'   => ['nullable', 'string', 'max:100', 'unique:books,isbn'],
            'copies_total' => ['required', 'integer', 'min:1'],
            'copies_available' => ['nullable', 'integer', 'min:0'],
        ]);

       
        if (!isset($validated['copies_available'])) {
            $validated['copies_available'] = (int) $validated['copies_total'];
        }

        
        if ((int)$validated['copies_available'] > (int)$validated['copies_total']) {
            return back()
                ->withInput()
                ->withErrors(['copies_available' => 'Available copies cannot be greater than Total copies.']);
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'  => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn'   => ['nullable', 'string', 'max:100', Rule::unique('books', 'isbn')->ignore($book->id)],
            'copies_total' => ['required', 'integer', 'min:1'],
            'copies_available' => ['required', 'integer', 'min:0'],
        ]);

        if ((int)$validated['copies_available'] > (int)$validated['copies_total']) {
            return back()
                ->withInput()
                ->withErrors(['copies_available' => 'Available copies cannot be greater than Total copies.']);
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}
