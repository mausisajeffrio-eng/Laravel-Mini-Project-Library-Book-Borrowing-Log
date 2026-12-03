<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        // We will add validation and saving logic here.
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'isbn' => 'required|string|unique:books,isbn',
        'category' => 'required|string|max:255',
        'copies_available' => 'required|integer|min:0',
    ]);

    Book::create($validated);

    return redirect()->route('books.index')
        ->with('success', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        // We will add update logic here.
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'isbn' => 'required|string|unique:books,isbn,' . $book->id,
        'category' => 'required|string|max:255',
        'copies_available' => 'required|integer|min:0',
    ]);

    $book->update($validated);

    return redirect()->route('books.index')
        ->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        // We will add delete logic here.
         if ($book->borrowings()->exists()) {
        return redirect()->route('books.index')
            ->with('error', 'Cannot delete this book because it has borrowing records.');
    }

    $book->delete();

    return redirect()->route('books.index')
        ->with('success', 'Book deleted successfully!');
    }
}