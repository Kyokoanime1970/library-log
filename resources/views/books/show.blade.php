
@extends('layouts.app')

@section('title', 'Book Details')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Book Details</h1>
        <p class="page-subtitle">
            View book information and its complete borrowing history.
        </p>
    </div>

    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
        ← Back to Dashboard
    </a>
</div>

<!-- BOOK INFORMATION -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <h2 class="content-card-title mb-2">{{ $book->title }}</h2>
            <p class="text-secondary mb-0">
                Book information and availability details.
            </p>
        </div>

        <a href="{{ route('books.edit', $book->id) }}"
           class="btn btn-primary">
            Edit Book
        </a>
    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="stat-card h-100">
                <div class="stat-label">Author</div>
                <div class="fw-semibold">{{ $book->author }}</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card h-100">
                <div class="stat-label">ISBN</div>
                <div class="fw-semibold">{{ $book->isbn }}</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card h-100">
                <div class="stat-label">Category</div>
                <div class="fw-semibold">{{ $book->category }}</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card h-100">
                <div class="stat-label">Available Copies</div>

                @if ($book->copies_available > 0)
                    <span class="status-badge status-returned">
                        {{ $book->copies_available }} Available
                    </span>
                @else
                    <span class="status-badge status-overdue">
                        Out of Stock
                    </span>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- BORROWING HISTORY -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="content-card-title mb-1">Borrowing History</h2>
            <p class="text-secondary mb-0">
                Records of borrowers who have borrowed this book.
            </p>
        </div>

        <span class="status-badge status-borrowed">
            {{ $book->borrowings->count() }} Records
        </span>
    </div>

    @if ($book->borrowings->count() > 0)

        <div class="table-responsive">
            <table class="table">

                <thead>
                    <tr>
                        <th>Borrower</th>
                        <th>Borrower ID</th>
                        <th>Borrowed Date</th>
                        <th>Due Date</th>
                        <th>Returned Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($book->borrowings as $borrowing)

                        <tr>
                            <td class="fw-semibold">
                                {{ $borrowing->borrower_name }}
                            </td>

                            <td>{{ $borrowing->borrower_id_number }}</td>

                            <td>
                                {{ $borrowing->borrowed_at->format('M d, Y') }}
                            </td>

                            <td>
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </td>

                            <td>
                                {{ $borrowing->returned_at
                                    ? $borrowing->returned_at->format('M d, Y')
                                    : 'Not yet returned' }}
                            </td>

                            <td>
                                @if ($borrowing->returned_at)
                                    <span class="status-badge status-returned">
                                        Returned
                                    </span>
                                @elseif ($borrowing->due_date->lt(today()))
                                    <span class="status-badge status-overdue">
                                        Overdue
                                    </span>
                                @else
                                    <span class="status-badge status-borrowed">
                                        Borrowed
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

    @else

        <div class="text-center py-5">
            <div class="fs-1 mb-2">📚</div>
            <h5 class="fw-semibold">No Borrowing History</h5>
            <p class="text-secondary mb-0">
                This book has not been borrowed yet.
            </p>
        </div>

    @endif

</div>

@endsection
