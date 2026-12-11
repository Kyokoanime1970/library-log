
@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Book</h1>
        <p class="page-subtitle">
            Update the information of this book in your library.
        </p>
    </div>

    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
        ← Back to Dashboard
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="content-card">

            <div class="content-card-title">Book Information</div>

            <p class="text-secondary mb-4">
                Modify the book details below and save your changes.
            </p>

            <form action="{{ route('books.update', $book->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label">Book Title</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        placeholder="Enter book title"
                        value="{{ old('title', $book->title) }}"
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
                        value="{{ old('author', $book->author) }}"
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
                        value="{{ old('isbn', $book->isbn) }}"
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
                            value="{{ old('category', $book->category) }}"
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
                            value="{{ old('copies_available', $book->copies_available) }}"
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
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

@endsection
