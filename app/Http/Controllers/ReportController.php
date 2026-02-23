<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;

class ReportController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalMembers = Member::count();

        $totalLoans = Loan::count();
        $borrowedLoans = Loan::where('status', 'Borrowed')->count();
        $returnedLoans = Loan::where('status', 'Returned')->count();

        $availableSum = Book::sum('copies_available');
        $totalSum = Book::sum('copies_total');

        $topBooks = Book::orderBy('copies_total', 'desc')->take(5)->get();

        $recentLoans = Loan::with(['book','member'])->latest()->take(8)->get();

        return view('reports.index', compact(
            'totalBooks',
            'totalMembers',
            'totalLoans',
            'borrowedLoans',
            'returnedLoans',
            'availableSum',
            'totalSum',
            'topBooks',
            'recentLoans'
        ));
    }
}
