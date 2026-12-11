
@extends('layouts.app')

@section('title', 'Add New Book')

@section('content')

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Add New Book</h1>
            <p class="page-subtitle">
                Add a new book to your library collection.
            </p>
        </div>

        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
            ← Back to Dashboard
        </a>
    </div>

    <!-- BOOK FORM -->
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="content-card">

                <div class="content-card-title">
                    Book Information
                </div>

                <p class="text-secondary mb-4">
                    Fill in the details below to register a new book.
                </p>

                <form action="{{ route('books.store') }}" method="POST">

                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Book Title</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Enter book title"
                            value="{{ old('title') }}"
                            required
                        >
                        @error('title')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Author</label>
                        <input
                            type="text"
                            name="author"
                            class="form-control"
                            placeholder="Enter author's name"
                            value="{{ old('author') }}"
                            required
                        >
                        @error('author')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">ISBN</label>
                        <input
                            type="text"
                            name="isbn"
                            class="form-control"
                            placeholder="Enter unique ISBN"
                            value="{{ old('isbn') }}"
                            required
                        >
                        @error('isbn')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Category</label>
                            <input
                                type="text"
                                name="category"
                                class="form-control"
                                placeholder="e.g. Science, Fiction"
                                value="{{ old('category') }}"
                                required
                            >
                            @error('category')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Available Copies</label>
                            <input
                                type="number"
                                name="copies_available"
                                class="form-control"
                                value="{{ old('copies_available', 1) }}"
                                min="0"
                                required
                            >
                            @error('copies_available')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('books.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            + Save Book
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection
