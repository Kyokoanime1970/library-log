
@extends('layouts.app')

@section('title', 'Borrow a Book')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Borrow a Book</h1>
        <p class="page-subtitle">
            Register a new book borrowing transaction.
        </p>
    </div>

    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">
        ← Back to Borrowing Log
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">

        @if ($books->isEmpty())

            <div class="content-card text-center py-5">
                <div class="fs-1 mb-3">📚</div>

                <h4 class="fw-semibold">No Available Books</h4>

                <p class="text-secondary mb-4">
                    There are currently no books available for borrowing.
                    Please check the inventory.
                </p>

                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    View Book Inventory
                </a>
            </div>

        @else

            <div class="content-card">

                <div class="content-card-title">Borrowing Information</div>

                <p class="text-secondary mb-4">
                    Complete the form below to record a book borrowing.
                </p>

                <form action="{{ route('borrowings.store') }}" method="POST">

                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Select Book</label>

                        <select name="book_id" class="form-select" required>
                            <option value="">Choose a book</option>

                            @foreach ($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} ({{ $book->copies_available }} available)
                                </option>
                            @endforeach

                        </select>

                        @error('book_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-semibold mb-3">Borrower Information</h5>

                    <div class="mb-4">
                        <label class="form-label">Borrower Name</label>

                        <input
                            type="text"
                            name="borrower_name"
                            class="form-control"
                            placeholder="Enter borrower's full name"
                            value="{{ old('borrower_name') }}"
                            required
                        >

                        @error('borrower_name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Borrower ID Number</label>

                        <input
                            type="text"
                            name="borrower_id_number"
                            class="form-control"
                            placeholder="Enter borrower's ID number"
                            value="{{ old('borrower_id_number') }}"
                            required
                        >

                        @error('borrower_id_number')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-semibold mb-3">Borrowing Schedule</h5>

                    <div class="mb-4">
                        <label class="form-label">Due Date</label>

                        <input
                            type="date"
                            name="due_date"
                            class="form-control"
                            min="{{ now()->addDay()->format('Y-m-d') }}"
                            value="{{ old('due_date') }}"
                            required
                        >

                        <div class="form-text">
                            The due date must be at least tomorrow.
                        </div>

                        @error('due_date')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('borrowings.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Confirm Borrowing
                        </button>

                    </div>

                </form>

            </div>

        @endif

    </div>
</div>

@endsection
