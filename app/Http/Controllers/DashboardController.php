<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\BorrowRecord;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $activeLoan = BorrowRecord::whereNull('return_date')->count();
        $overdueLoans = BorrowRecord::whereNull('return_date')
            ->where('due_date', '<', now())
            ->count();
        
        $recentBorrows = BorrowRecord::with(['book', 'member'])
            ->latest('borrow_date')
            ->limit(5)
            ->get();
        
        $topCategories = Category::withCount('books')
            ->orderByDesc('books_count')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'activeLoan',
            'overdueLoans',
            'recentBorrows',
            'topCategories'
        ));
    }
}
