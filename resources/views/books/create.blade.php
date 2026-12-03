
@extends('layouts.app')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Add New Book</h1>
            <p>Add a new title to your library collection.</p>
        </div>

        <a href="{{ route('books.index') }}" class="back-btn">
            ← Back to Books
        </a>
    </div>

    <!-- Book Form -->
    <div class="form-card">

        <div class="form-card-header">
            <div class="form-header-icon">+</div>

            <div>
                <h2>Book Information</h2>
                <p>Enter the details of the book below.</p>
            </div>
        </div>

        <form action="{{ route('books.store') }}" method="POST" class="modern-form">
            @csrf

            <div class="form-grid">

                <!-- Book Title -->
                <div class="form-group full-width">
                    <label for="title">Book Title</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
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
                        value="{{ old('author') }}"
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
                        value="{{ old('isbn') }}"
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
                        value="{{ old('category') }}"
                        placeholder="e.g. Science, Fiction, History"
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
                        value="{{ old('copies_available', 1) }}"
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
                    + Save Book
                </button>

            </div>

        </form>

    </div>

@endsection
