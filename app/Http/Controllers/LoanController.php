<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;

class LoanController extends Controller
{

    public function index()
    {
        $loans = Loan::with(['book','member'])->latest()->get();
        return view('loans.index', compact('loans'));
    }


    public function create()
    {
        $books = Book::orderBy('title')->get();
        $members = Member::orderBy('name')->get();

        return view('loans.create', compact('books','members'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'book_id'=>'required|exists:books,id',
            'member_id'=>'required|exists:members,id',
            'loan_date'=>'required|date',
            'due_date'=>'required|date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if($book->copies_available <= 0){
            return back()->withErrors([
                'book_id'=>'No copies available'
            ]);
        }

        Loan::create([
            'book_id'=>$request->book_id,
            'member_id'=>$request->member_id,
            'loan_date'=>$request->loan_date,
            'due_date'=>$request->due_date,
            'status'=>'Borrowed',
        ]);

        $book->decrement('copies_available');

        return redirect()->route('loans.index')
            ->with('success','Book borrowed successfully');
    }


  
    public function return(Loan $loan)
    {
        if($loan->status=='Returned'){
            return back()->with('success','Already returned');
        }

        $loan->update([
            'status'=>'Returned',
            'return_date'=>now()
        ]);

        $book = Book::find($loan->book_id);

        if($book){
            $book->increment('copies_available');
        }

        return back()->with('success','Book returned');
    }



    public function destroy(Loan $loan)
    {
        if($loan->status=='Borrowed'){
            $book = Book::find($loan->book_id);
            if($book){
                $book->increment('copies_available');
            }
        }

        $loan->delete();

        return back()->with('success','Loan deleted');
    }


  
    public function overdue()
    {
        $today = now();

        $loans = Loan::with(['book','member'])
            ->where('status','Borrowed')
            ->whereDate('due_date','<',$today)
            ->orderBy('due_date')
            ->get();

        return view('loans.overdue', compact('loans','today'));
    }

}
