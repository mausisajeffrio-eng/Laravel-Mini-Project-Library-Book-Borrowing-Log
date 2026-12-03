
@extends('layouts.app')

@section('content')

    <!-- Dashboard Heading -->
    <div class="page-header">
        <div>
            <h1>Dashboard Overview</h1>
            <p>Welcome back! Here's what's happening in your library today.</p>
        </div>

        <div class="dashboard-date">
            {{ now()->format('F d, Y') }}
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">

        <div class="stat-card blue">
            <div class="stat-icon">▤</div>
            <div class="stat-info">
                <p>Total Books</p>
                <h2>{{ $totalBooks }}</h2>
                <span>Books in the collection</span>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-icon">✓</div>
            <div class="stat-info">
                <p>Available Copies</p>
                <h2>{{ $availableCopies }}</h2>
                <span>Ready for borrowing</span>
            </div>
        </div>

        <div class="stat-card orange">
            <div class="stat-icon">⇄</div>
            <div class="stat-info">
                <p>Currently Borrowed</p>
                <h2>{{ $borrowedBooks }}</h2>
                <span>Active transactions</span>
            </div>
        </div>

        <div class="stat-card red">
            <div class="stat-icon">!</div>
            <div class="stat-info">
                <p>Overdue Books</p>
                <h2>{{ $overdueBooks }}</h2>
                <span>Past their due date</span>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="dashboard-section">

        <div class="section-heading">
            <div>
                <h2>Quick Actions</h2>
                <p>Manage your library operations</p>
            </div>
        </div>

        <div class="quick-actions">

            <a href="{{ route('books.create') }}" class="action-card">
                <div class="action-icon blue-bg">+</div>
                <div>
                    <h3>Add New Book</h3>
                    <p>Add a new title to your library collection</p>
                </div>
                <span class="action-arrow">→</span>
            </a>

            <a href="{{ route('borrowings.create') }}" class="action-card">
                <div class="action-icon green-bg">⇄</div>
                <div>
                    <h3>Record Borrowing</h3>
                    <p>Create a new book borrowing transaction</p>
                </div>
                <span class="action-arrow">→</span>
            </a>

        </div>

    </div>

    <!-- Recent Borrowing Records -->
    <div class="dashboard-section">

        <div class="section-heading">
            <div>
                <h2>Recent Borrowing Records</h2>
                <p>Latest library borrowing transactions</p>
            </div>

            <a href="{{ route('borrowings.index') }}" class="view-all-link">
                View All Records →
            </a>
        </div>

        <div class="table-container">

            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
                        <th>Borrowed Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentBorrowings as $borrowing)
                        <tr>
                            <td class="book-title">
                                {{ $borrowing->book->title }}
                            </td>

                            <td>{{ $borrowing->borrower_name }}</td>

                            <td>
                                {{ $borrowing->borrowed_at->format('M d, Y') }}
                            </td>

                            <td>
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </td>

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
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                No borrowing records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

@endsection
