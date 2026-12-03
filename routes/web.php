
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Models\Borrowing;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {

    $totalBooks = Book::count();

    $availableCopies = Book::sum('copies_available');

    $borrowedBooks = Borrowing::whereNull('returned_at')->count();

    $overdueBooks = Borrowing::whereNull('returned_at')
        ->whereDate('due_date', '<', today())
        ->count();

    $recentBorrowings = Borrowing::with('book')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalBooks',
        'availableCopies',
        'borrowedBooks',
        'overdueBooks',
        'recentBorrowings'
    ));

})->name('dashboard');

Route::resource('books', BookController::class);

Route::resource('borrowings', BorrowingController::class);
