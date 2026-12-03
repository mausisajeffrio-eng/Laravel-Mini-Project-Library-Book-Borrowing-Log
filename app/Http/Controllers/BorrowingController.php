<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with('book')->latest()->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::where('copies_available', '>', 0)->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        // We will add borrowing logic here.
        $validated = $request->validate([
        'book_id' => 'required|exists:books,id',
        'borrower_name' => 'required|string|max:255',
        'borrower_id_number' => 'required|string|max:255',
        'due_date' => 'required|date|after:today',
    ]);

    $book = Book::findOrFail($validated['book_id']);

    if ($book->copies_available <= 0) {
        return redirect()->back()
            ->with('error', 'This book has no available copies.')
            ->withInput();
    }

    \Illuminate\Support\Facades\DB::transaction(function () use ($book, $validated) {

        $book->decrement('copies_available');

        Borrowing::create([
            'book_id' => $book->id,
            'borrower_name' => $validated['borrower_name'],
            'borrower_id_number' => $validated['borrower_id_number'],
            'borrowed_at' => now()->toDateString(),
            'due_date' => $validated['due_date'],
            'returned_at' => null,
        ]);

    });

    return redirect()->route('borrowings.index')
        ->with('success', 'Book borrowing recorded successfully!');
    }

    public function show(Borrowing $borrowing)
    {
        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        // We will add return/update logic here.
        if ($borrowing->returned_at !== null) {
        return redirect()->route('borrowings.index')
            ->with('error', 'This book has already been returned.');
    }

    \Illuminate\Support\Facades\DB::transaction(function () use ($borrowing) {

        $borrowing->update([
            'returned_at' => now()->toDateString(),
        ]);

        $borrowing->book()->increment('copies_available');

    });

    return redirect()->route('borrowings.index')
        ->with('success', 'Book returned successfully!');
    }

    public function destroy(Borrowing $borrowing)
    {
        // We will add delete logic here.
    }
}