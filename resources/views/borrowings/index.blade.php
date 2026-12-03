
@extends('layouts.app')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Borrowing Records</h1>
            <p>Manage and monitor all book borrowing transactions.</p>
        </div>

        <a href="{{ route('borrowings.create') }}" class="btn">
            + Add New Borrowing
        </a>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="alert-message success-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if (session('error'))
        <div class="alert-message error-alert">
            ! {{ session('error') }}
        </div>
    @endif

    <!-- Summary Card -->
    <div class="books-summary">
        <div>
            <span class="summary-icon">⇄</span>
            <div>
                <p>Total Borrowing Records</p>
                <h2>{{ $borrowings->count() }}</h2>
            </div>
        </div>

        <span class="summary-description">Transaction History</span>
    </div>

    <!-- Borrowing Records Table -->
    <div class="dashboard-section">

        <div class="section-heading">
            <div>
                <h2>Borrowing Transactions</h2>
                <p>Complete list of book borrowing activities</p>
            </div>
        </div>

        <div class="table-container">

            <table class="books-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Book Title</th>
                        <th>Borrower</th>
                        <th>Borrower ID</th>
                        <th>Borrowed Date</th>
                        <th>Due Date</th>
                        <th>Returned Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($borrowings as $borrowing)

                        <tr>

                            <!-- Record ID -->
                            <td class="book-id">
                                #{{ $borrowing->id }}
                            </td>

                            <!-- Book Title -->
                            <td class="book-title">
                                {{ $borrowing->book->title }}
                            </td>

                            <!-- Borrower Name -->
                            <td>
                                {{ $borrowing->borrower_name }}
                            </td>

                            <!-- Borrower ID -->
                            <td>
                                {{ $borrowing->borrower_id_number }}
                            </td>

                            <!-- Borrowed Date -->
                            <td>
                                {{ $borrowing->borrowed_at->format('M d, Y') }}
                            </td>

                            <!-- Due Date -->
                            <td>
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </td>

                            <!-- Returned Date -->
                            <td>
                                @if ($borrowing->returned_at)
                                    {{ $borrowing->returned_at->format('M d, Y') }}
                                @else
                                    <span class="text-muted">
                                        Not yet returned
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td>
                                @if ($borrowing->returned_at)
                                    <span class="status-badge returned">
                                        Returned
                                    </span>
                                @elseif ($borrowing->due_date->isPast())
                                    <span class="status-badge overdue">
                                        Overdue
                                    </span>
                                @else
                                    <span class="status-badge borrowed">
                                        Borrowed
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td>
                                @if (!$borrowing->returned_at)

                                    <form
                                        action="{{ route('borrowings.update', $borrowing->id) }}"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Confirm that this book has been returned?')"
                                    >

                                        @csrf
                                        @method('PUT')

                                        <button type="submit" class="edit-btn">
                                            Return Book
                                        </button>

                                    </form>

                                @else

                                    <span class="status-badge returned">
                                        Completed
                                    </span>

                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-state">
                                No borrowing records found.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

@endsection
