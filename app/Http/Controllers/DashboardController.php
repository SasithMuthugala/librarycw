<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalMembers = Member::count();

        $totalCopies = (int) Book::sum('copies_total');
        $availableCopies = (int) Book::sum('copies_available');
        $borrowedCopies = max(0, $totalCopies - $availableCopies);

        $borrowedLoans = Loan::where('status', 'Borrowed')->count();
        $returnedLoans = Loan::where('status', 'Returned')->count();

        $overdueCount = Loan::where('status', 'Borrowed')
            ->whereDate('due_date', '<', now())
            ->count();

        $recentLoans = Loan::with(['book', 'member'])
            ->latest()
            ->take(8)
            ->get();

        $lowStockBooks = Book::where('copies_available', '<=', 2)
            ->orderBy('copies_available', 'asc')
            ->take(6)
            ->get();

        $percent = $totalCopies > 0 ? round(($availableCopies / $totalCopies) * 100) : 0;

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'totalCopies',
            'availableCopies',
            'borrowedCopies',
            'borrowedLoans',
            'returnedLoans',
            'overdueCount',
            'recentLoans',
            'lowStockBooks',
            'percent'
        ));
    }
}
