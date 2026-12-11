<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{

    public function index()
    {
        $books = Book::latest()->paginate(10);
        $totalBooks = Book::count();

        $availableCopies = Book::sum('copies_available');

        $currentlyBorrowedCopies = \App\Models\Borrowing::whereNull('returned_at')->count();

        $overdueBooks = \App\Models\Borrowing::whereNull('returned_at')->whereDate('due_date', '<', today())->count();

        return view('books.index', compact(
            'books',
            'totalBooks',
            'availableCopies',
            'currentlyBorrowedCopies',
            'overdueBooks'
        ));
    }

   
    public function create()
    {
        return view('books.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'category' => 'required|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'book added successfully!');
    }


    public function show(Book $book)
    {

        $book->load('borrowings');

        return view('books.show', compact('book'));
    }


    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }


    public function update(Request $request, Book $book)
    {
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'isbn' => 'required|string|unique:books,isbn,' . $book->id,
        'category' => 'required|string|max:255',
        'copies_available' => 'required|integer|min:0',
    ]);

    $book->update($validated);

    return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    
    }


    public function destroy(Book $book)
    {
        // Check if the book has unreturned borrowings
        if ($book->borrowings()->whereNull('returned_at')->exists()) {
            return redirect()->route('books.index')
                ->with('error', 'Cannot delete a book with unreturned borrowings.');
        }

        $book->borrowings()->delete();

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully!');
    }
    
}
