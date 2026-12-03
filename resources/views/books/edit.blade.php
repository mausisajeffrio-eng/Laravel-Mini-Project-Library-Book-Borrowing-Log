
@extends('layouts.app')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Edit Book</h1>
            <p>Update the information of your selected book.</p>
        </div>

        <a href="{{ route('books.index') }}" class="back-btn">
            ← Back to Books
        </a>
    </div>

    <!-- Edit Book Form -->
    <div class="form-card">

        <div class="form-card-header">
            <div class="form-header-icon">✎</div>

            <div>
                <h2>Update Book Information</h2>
                <p>Modify the book details below.</p>
            </div>
        </div>

        <form action="{{ route('books.update', $book->id) }}"
              method="POST"
              class="modern-form">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <!-- Book Title -->
                <div class="form-group full-width">
                    <label for="title">Book Title</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $book->title) }}"
                        placeholder="Enter book title"
                        required
                    >

                    @error('title')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Author -->
                <div class="form-group">
                    <label for="author">Author</label>

                    <input
                        type="text"
                        id="author"
                        name="author"
                        value="{{ old('author', $book->author) }}"
                        placeholder="Enter author name"
                        required
                    >

                    @error('author')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- ISBN -->
                <div class="form-group">
                    <label for="isbn">ISBN</label>

                    <input
                        type="text"
                        id="isbn"
                        name="isbn"
                        value="{{ old('isbn', $book->isbn) }}"
                        placeholder="Enter ISBN number"
                        required
                    >

                    @error('isbn')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category">Category</label>

                    <input
                        type="text"
                        id="category"
                        name="category"
                        value="{{ old('category', $book->category) }}"
                        placeholder="Enter book category"
                        required
                    >

                    @error('category')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Available Copies -->
                <div class="form-group">
                    <label for="copies_available">Available Copies</label>

                    <input
                        type="number"
                        id="copies_available"
                        name="copies_available"
                        min="0"
                        value="{{ old('copies_available', $book->copies_available) }}"
                        required
                    >

                    @error('copies_available')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <!-- Form Actions -->
            <div class="form-actions">

                <a href="{{ route('books.index') }}" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="btn">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

@endsection
