<?php

namespace App\Http\Controllers;

use App\Models\BorrowRecord;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;

class BorrowRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = BorrowRecord::with(['book', 'member']);

        // Search by member name or email
        if ($request->filled('member')) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->member . '%')
                  ->orWhere('email', 'like', '%' . $request->member . '%');
            });
        }

        // Search by book title or author
        if ($request->filled('book')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->book . '%')
                  ->orWhere('author', 'like', '%' . $request->book . '%');
            });
        }

        // Filter by borrow date from
        if ($request->filled('borrow_date_from')) {
            $query->whereDate('borrow_date', '>=', $request->borrow_date_from);
        }

        // Filter by borrow date to
        if ($request->filled('borrow_date_to')) {
            $query->whereDate('borrow_date', '<=', $request->borrow_date_to);
        }

        $borrowRecords = $query->orderBy('borrow_date', 'desc')
            ->paginate(15)
            ->appends($request->query());

        return view('borrow-records.index', compact('borrowRecords'));
    }

    public function create()
    {
        $books = Book::where('quantity', '>', 0)->get();
        $members = Member::where('status', 'active')->get();
        return view('borrow-records.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after:borrow_date',
        ]);

        $book = Book::find($validated['book_id']);
        
        if ($book->quantity <= 0) {
            return back()->with('error', 'This book is not available!');
        }

        $book->decrement('quantity');
        BorrowRecord::create($validated);

        return redirect()->route('borrow-records.index')->with('success', 'Book borrowed successfully!');
    }

    public function show(BorrowRecord $borrowRecord)
    {
        $borrowRecord->load(['book', 'member']);
        return view('borrow-records.show', compact('borrowRecord'));
    }

    public function return(BorrowRecord $borrowRecord)
    {
        return view('borrow-records.return', compact('borrowRecord'));
    }

    public function processReturn(Request $request, BorrowRecord $borrowRecord)
    {
        $validated = $request->validate([
            'return_date' => 'required|date|after_or_equal:' . $borrowRecord->borrow_date,
            'notes' => 'nullable|string',
        ]);

        $borrowRecord->update([
            'return_date' => $validated['return_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $borrowRecord->book->increment('quantity');

        return redirect()->route('borrow-records.index')->with('success', 'Book returned successfully!');
    }

    public function activeLoans()
    {
        $borrowRecords = BorrowRecord::whereNull('return_date')
            ->with(['book', 'member'])
            ->paginate(15);
        return view('borrow-records.active-loans', compact('borrowRecords'));
    }

    public function overdue()
    {
        $borrowRecords = BorrowRecord::whereNull('return_date')
            ->where('due_date', '<', now())
            ->with(['book', 'member'])
            ->paginate(15);
        return view('borrow-records.overdue', compact('borrowRecords'));
    }

    public function destroy(BorrowRecord $borrowRecord)
    {
        // Only allow deletion of returned records
        if (!$borrowRecord->return_date) {
            return redirect()->route('borrow-records.index')
                ->with('error', 'Cannot delete an active borrow record. Please return the book first.');
        }

        $borrowRecord->delete();

        return redirect()->route('borrow-records.index')
            ->with('success', 'Borrow record deleted successfully!');
    }
}
