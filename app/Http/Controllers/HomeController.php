<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $total_books = Book::sum('stock');
        
        $total_books_out = BorrowingDetail::whereHas('borrowing', function($query) {
            $query->where('status', 'borrowed');
        })->sum('quantity');

        $total_borrowings = Borrowing::where('status', 'borrowed')->count();

        $total_members = Member::count();

        $recent_borrowings = Borrowing::with(['member', 'details.book'])
                            ->latest()
                            ->take(5)
                            ->get();

        return view('home', compact(
            'total_books', 
            'total_books_out', 
            'total_borrowings', 
            'total_members',
            'recent_borrowings'
        ));
    }
}