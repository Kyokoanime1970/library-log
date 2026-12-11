<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
 
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $borrowings = Borrowing::with('book')
            ->when($status === 'borrowed', function ($query) {
                $query->whereNull('returned_at')
                    ->whereDate('due_date', '>=', today());
            })
            ->when($status === 'overdue', function ($query) {
                $query->whereNull('returned_at')
                    ->whereDate('due_date', '<', today());
            })
            ->when($status === 'returned', function ($query) {
                $query->whereNotNull('returned_at');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings', 'status'));
    }


    public function create()
    {
         $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }


    public function store(Request $request)
    {
         $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:255',
            'due_date' => 'required|date|after:today',
        ]);

        DB::transaction(function () use ($validated) {

            $book = Book::where('id', $validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available <= 0) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book has no available copies.',
                ]);
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'],
                'borrowed_at' => today(),
                'due_date' => $validated['due_date'],
                'returned_at' => null,
            ]);

            $book->decrement('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

  public function returnBook(Borrowing $borrowing)
    {
        $returned = DB::transaction(function () use ($borrowing) {

            $borrowing = Borrowing::where('id', $borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent returning the same book twice
            if ($borrowing->returned_at !== null) {
                return false;
            }

            $book = Book::where('id', $borrowing->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $borrowing->update([
                'returned_at' => today(),
            ]);

            $book->increment('copies_available');

            return true;
        });

        if (!$returned) {
            return redirect()->route('borrowings.index')
                ->with('error', 'This book has already been returned.');
        }

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}
