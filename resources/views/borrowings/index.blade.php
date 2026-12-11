
@extends('layouts.app')

@section('title', 'Borrowing Log')

@section('content')

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Book Circulation</h1>
            <p class="page-subtitle">
                Monitor borrowed books, due dates, and returned books.
            </p>
        </div>

        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
            + Borrow a Book
        </a>
    </div>

    <!-- FILTERS -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h2 class="content-card-title mb-1">Book Circulation Records</h2>
                <p class="text-secondary mb-0">
                    Complete borrowing and return history.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('borrowings.index', ['status' => 'all']) }}"
                   class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    All
                </a>

                <a href="{{ route('borrowings.index', ['status' => 'borrowed']) }}"
                   class="btn btn-sm {{ $status === 'borrowed' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Borrowed
                </a>

                <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}"
                   class="btn btn-sm {{ $status === 'overdue' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Overdue
                </a>

                <a href="{{ route('borrowings.index', ['status' => 'returned']) }}"
                   class="btn btn-sm {{ $status === 'returned' ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Returned
                </a>

            </div>

        </div>

        <!-- CIRCULATION TABLE -->
        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Borrower</th>
                        <th>Borrower ID</th>
                        <th>Book Title</th>
                        <th>Borrowed Date</th>
                        <th>Due Date</th>
                        <th>Returned Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($borrowings as $borrowing)

                        <tr>

                            <td>
                                {{ $borrowings->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $borrowing->borrower_name }}
                            </td>

                            <td>
                                {{ $borrowing->borrower_id_number }}
                            </td>

                            <td>
                                {{ $borrowing->book->title }}
                            </td>

                            <td>
                                {{ $borrowing->borrowed_at->format('M d, Y') }}
                            </td>

                            <td>
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </td>

                            <td>
                                {{ $borrowing->returned_at
                                    ? $borrowing->returned_at->format('M d, Y')
                                    : '—' }}
                            </td>

                            <!-- STATUS -->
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

                            <!-- ACTION -->
                            <td>

                                @if ($borrowing->returned_at)
                                    <span class="text-secondary fw-semibold">
                                        Completed
                                    </span>
                                @else

                                    <form action="{{ route('borrowing.return', $borrowing->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Confirm that this book has been returned?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-sm btn-success">
                                            Return Book
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center text-secondary py-4">
                                No borrowing records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $borrowings->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
