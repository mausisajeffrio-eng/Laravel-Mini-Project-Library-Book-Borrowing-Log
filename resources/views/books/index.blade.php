
@extends('layouts.app')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Books Management</h1>
            <p>Manage and organize your library book collection.</p>
        </div>

        <a href="{{ route('books.create') }}" class="btn">
            + Add New Book
        </a>
    </div>

    <!-- Notifications -->
    @if (session('success'))
        <div class="alert-message success-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-message error-alert">
            ! {{ session('error') }}
        </div>
    @endif

    <!-- Books Summary -->
    <div class="books-summary">
        <div>
            <span class="summary-icon">▤</span>
            <div>
                <p>Total Books Listed</p>
                <h2>{{ $books->count() }}</h2>
            </div>
        </div>

        <span class="summary-description">Library Collection</span>
    </div>

    <!-- Books Table -->
    <div class="dashboard-section">

        <div class="section-heading">
            <div>
                <h2>Library Collection</h2>
                <p>Complete list of registered books</p>
            </div>
        </div>

        <div class="table-container">

            <table class="books-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Book Details</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Available Copies</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($books as $book)
                        <tr>

                            <td class="book-id">
                                #{{ $book->id }}
                            </td>

                            <td>
                                <div class="book-details">
                                    <div class="book-avatar">
                                        {{ strtoupper(substr($book->title, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $book->title }}</strong>
                                        <span>{{ $book->author }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $book->isbn }}</td>

                            <td>
                                <span class="category-badge">
                                    {{ $book->category }}
                                </span>
                            </td>

                            <td>
                                @if ($book->copies_available > 0)
                                    <span class="copies-badge available">
                                        {{ $book->copies_available }} Available
                                    </span>
                                @else
                                    <span class="copies-badge unavailable">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="table-actions">

                                    <a href="{{ route('books.edit', $book->id) }}"
                                       class="edit-btn">
                                        Edit
                                    </a>

                                    <form action="{{ route('books.destroy', $book->id) }}"
                                          method="POST"
                                          class="delete-form"
                                          onsubmit="return confirm('Are you sure you want to delete this book?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                No books found in the library.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

@endsection
