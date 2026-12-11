
@extends('layouts.app')

@section('title', 'Library Dashboard')

@section('content')

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Library Dashboard</h1>
            <p class="page-subtitle">Overview of your library collection and activities.</p>
        </div>

        <a href="{{ route('books.create') }}" class="btn btn-primary">
            + Add New Book
        </a>
    </div>

    <!-- STATISTICS -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-label">Total Books</div>
            <div class="stat-value">{{ $totalBooks }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Available Copies</div>
            <div class="stat-value">{{ $availableCopies }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Currently Borrowed</div>
            <div class="stat-value">{{ $currentlyBorrowedCopies }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Overdue Books</div>
            <div class="stat-value">{{ $overdueBooks }}</div>
        </div>

    </div>

    <!-- BOOK INVENTORY TABLE -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h2 class="content-card-title mb-1">Book Inventory</h2>
                <p class="text-secondary mb-0">
                    Manage and monitor your library collection.
                </p>
            </div>



        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Available Copies</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($books as $book)

                        <tr>
                            <td>{{ $books->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">
                                {{ $book->title }}
                            </td>

                            <td>{{ $book->author }}</td>

                            <td>{{ $book->isbn }}</td>

                            <td>{{ $book->category }}</td>

                            <td>
                                @if ($book->copies_available > 0)
                                    <span class="status-badge status-returned">
                                        {{ $book->copies_available }} Available
                                    </span>
                                @else
                                    <span class="status-badge status-overdue">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('books.show', $book->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>

                                    <a href="{{ route('books.edit', $book->id) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        Edit
                                    </a>

                                    <form action="{{ route('books.destroy', $book->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this book?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                No books found in the library.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="mt-4">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
