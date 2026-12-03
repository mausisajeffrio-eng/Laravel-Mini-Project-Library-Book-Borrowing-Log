
@extends('layouts.app')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Record New Borrowing</h1>
            <p>Create a new book borrowing transaction.</p>
        </div>

        <a href="{{ route('borrowings.index') }}" class="back-btn">
            ← Back to Records
        </a>
    </div>

    <!-- Borrowing Form -->
    <div class="form-card">

        <div class="form-card-header">
            <div class="form-header-icon">⇄</div>

            <div>
                <h2>Borrowing Information</h2>
                <p>Enter the book and borrower details below.</p>
            </div>
        </div>

        <form action="{{ route('borrowings.store') }}"
              method="POST"
              class="modern-form">

            @csrf

            <div class="form-grid">

                <!-- Select Book -->
                <div class="form-group full-width">
                    <label for="book_id">Select Book</label>

                    <select id="book_id" name="book_id" required>
                        <option value="">-- Select a Book --</option>

                        @foreach ($books as $book)
                            <option
                                value="{{ $book->id }}"
                                {{ old('book_id') == $book->id ? 'selected' : '' }}
                            >
                                {{ $book->title }}
                                ({{ $book->copies_available }} available)
                            </option>
                        @endforeach

                    </select>

                    @error('book_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Borrower Name -->
                <div class="form-group">
                    <label for="borrower_name">Borrower Name</label>

                    <input
                        type="text"
                        id="borrower_name"
                        name="borrower_name"
                        value="{{ old('borrower_name') }}"
                        placeholder="Enter borrower's full name"
                        required
                    >

                    @error('borrower_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Borrower ID -->
                <div class="form-group">
                    <label for="borrower_id_number">Borrower ID Number</label>

                    <input
                        type="text"
                        id="borrower_id_number"
                        name="borrower_id_number"
                        value="{{ old('borrower_id_number') }}"
                        placeholder="Enter student or borrower ID"
                        required
                    >

                    @error('borrower_id_number')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Due Date -->
                <div class="form-group">
                    <label for="due_date">Due Date</label>

                    <input
                        type="date"
                        id="due_date"
                        name="due_date"
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        value="{{ old('due_date') }}"
                        required
                    >

                    @error('due_date')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <!-- Form Actions -->
            <div class="form-actions">

                <a href="{{ route('borrowings.index') }}" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="btn">
                    + Save Borrowing
                </button>

            </div>

        </form>

    </div>

@endsection
