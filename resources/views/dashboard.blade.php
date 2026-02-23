@extends('layouts.ui')

@section('title','Dashboard')
@section('heading','Dashboard')

@section('content')

@php
    $totalBooks = \App\Models\Book::count();
    $totalMembers = \App\Models\Member::count();

    $totalCopies = (int) \App\Models\Book::sum('copies_total');
    $availableCopies = (int) \App\Models\Book::sum('copies_available');
    $borrowedCopies = max(0, $totalCopies - $availableCopies);

    $borrowedLoans = \App\Models\Loan::where('status','Borrowed')->count();
    $returnedLoans = \App\Models\Loan::where('status','Returned')->count();

    $overdueCount = \App\Models\Loan::where('status','Borrowed')
        ->whereDate('due_date','<', now())
        ->count();

    $recentLoans = \App\Models\Loan::with(['book','member'])->latest()->take(8)->get();

    $lowStockBooks = \App\Models\Book::where('copies_available','<=',2)
        ->orderBy('copies_available','asc')
        ->take(6)
        ->get();

    $percent = $totalCopies > 0 ? round(($availableCopies / $totalCopies) * 100) : 0;
@endphp

{{-- Hero banner (matches blue/cyan theme) --}}
<div class="panel" style="
    background: linear-gradient(135deg, rgba(50,240,230,.20), rgba(10,163,255,.14));
    border: 1px solid rgba(10,163,255,.14);
">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:14px; flex-wrap:wrap;">
        <div>
            <div style="font-weight:900; font-size:26px; letter-spacing:.2px;">ONLINE LIBRARY</div>
            <div class="muted" style="margin-top:6px;">
                Welcome <b>{{ Auth::user()->name ?? 'User' }}</b> • Manage Books, Members & Loans easily
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
                <a class="btnx" href="{{ route('books.create') }}">➕ Add Book</a>
                <a class="btnx" href="{{ route('members.create') }}">➕ Add Member</a>
                <a class="btnx" href="{{ route('loans.create') }}">➕ New Loan</a>
                <a class="btnx btn-soft" href="{{ route('reports.index') }}">📊 Reports</a>
            </div>
        </div>

        <div style="
            min-width:260px;
            padding:14px;
            border-radius:18px;
            background: rgba(255,255,255,.70);
            border: 1px solid rgba(8, 40, 76, .08);
        ">
            <div style="font-weight:900;">Today</div>
            <div class="muted" style="margin-top:6px; font-size:22px; font-weight:900;">
                {{ now()->format('Y-m-d') }}
            </div>
            <div class="muted" style="margin-top:8px;">
                Overdue loans: <b style="color:#b80000;">{{ $overdueCount }}</b>
                • <a class="link" href="{{ route('loans.overdue') }}">Open overdue</a>
            </div>
        </div>
    </div>
</div>

{{-- Stats cards --}}
<div style="display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:12px; margin-bottom:14px;"
     class="dash-stats">

    <div class="panel" style="margin-bottom:0; background:rgba(255,255,255,.86);">
        <div class="muted" style="font-weight:800;">📚 Total Books</div>
        <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $totalBooks }}</div>
        <div class="muted" style="margin-top:6px;">All registered books</div>
    </div>

    <div class="panel" style="margin-bottom:0; background:rgba(255,255,255,.86);">
        <div class="muted" style="font-weight:800;">👤 Total Members</div>
        <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $totalMembers }}</div>
        <div class="muted" style="margin-top:6px;">Registered members</div>
    </div>

    <div class="panel" style="margin-bottom:0; background:rgba(255,255,255,.86);">
        <div class="muted" style="font-weight:800;">🔁 Borrowed Copies</div>
        <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $borrowedCopies }}</div>
        <div class="muted" style="margin-top:6px;">Out of {{ $totalCopies }} total</div>
    </div>

    <div class="panel" style="margin-bottom:0; background:rgba(255,255,255,.86);">
        <div class="muted" style="font-weight:800;">⏰ Overdue Loans</div>
        <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $overdueCount }}</div>
        <div class="muted" style="margin-top:6px;">
            <a class="link" href="{{ route('loans.overdue') }}">View list</a>
        </div>
    </div>

</div>

{{-- Make stats responsive --}}
<style>
@media (max-width: 1100px){
    .dash-stats{ grid-template-columns: repeat(2, minmax(0,1fr)) !important; }
}
@media (max-width: 650px){
    .dash-stats{ grid-template-columns: 1fr !important; }
}
</style>

{{-- Availability progress --}}
<div class="panel">
    <div class="panel-title">
        <span>📦 Stock Availability</span>
        <span class="muted">Available <b>{{ $availableCopies }}</b> / {{ $totalCopies }} ({{ $percent }}%)</span>
    </div>

    <div style="height:12px; border-radius:999px; background: rgba(8,40,76,.07); overflow:hidden;">
        <div style="height:100%; width: {{ $percent }}%;
                    background: linear-gradient(135deg, rgba(50,240,230,.95), rgba(10,163,255,.95));
                    border-radius:999px;">
        </div>
    </div>

    <div class="muted" style="margin-top:10px;">
        Borrowed loans: <b>{{ $borrowedLoans }}</b> • Returned: <b>{{ $returnedLoans }}</b>
    </div>
</div>

{{-- Two columns: Recent + Low stock --}}
<div style="display:grid; grid-template-columns: 1.5fr 1fr; gap:14px;" class="dash-2col">

    <div class="panel">
        <div class="panel-title">
            <span>🧾 Recent Loans</span>
            <a class="link" href="{{ route('loans.index') }}">View all</a>
        </div>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Book</th>
                <th>Member</th>
                <th>Status</th>
                <th>Due</th>
            </tr>
            </thead>
            <tbody>
            @forelse($recentLoans as $l)
                <tr>
                    <td>{{ $l->id }}</td>
                    <td>{{ $l->book->title ?? 'N/A' }}</td>
                    <td>{{ $l->member->name ?? 'N/A' }}</td>
                    <td>
                        @if($l->status === 'Returned')
                            <span class="badge">Returned</span>
                        @else
                            <span class="badge badge-warn">Borrowed</span>
                        @endif
                    </td>
                    <td>{{ $l->due_date?->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">No loans yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-title">
            <span>⚠️ Low Stock Books</span>
            <a class="link" href="{{ route('books.index') }}">Books</a>
        </div>

        <div style="display:grid; gap:10px;">
            @forelse($lowStockBooks as $b)
                <div style="
                    padding:12px;
                    border-radius:16px;
                    background: rgba(10,163,255,.06);
                    border: 1px solid rgba(8,40,76,.06);
                ">
                    <div style="font-weight:900;">{{ $b->title }}</div>
                    <div class="muted" style="margin-top:4px;">{{ $b->author }}</div>
                    <div style="
                        margin-top:8px;
                        display:inline-block;
                        padding:6px 10px;
                        border-radius:999px;
                        background: rgba(255,255,255,.75);
                        border: 1px solid rgba(8,40,76,.06);
                        font-weight:800;
                    ">
                        Available: {{ $b->copies_available }} / {{ $b->copies_total }}
                    </div>
                </div>
            @empty
                <div class="muted">No low stock books 🎉</div>
            @endforelse
        </div>

        <div style="height:10px;"></div>
        <a class="btnx" href="{{ route('books.create') }}" style="width:100%; text-align:center;">➕ Add New Book</a>
    </div>

</div>

<style>
@media (max-width: 1100px){
    .dash-2col{ grid-template-columns: 1fr !important; }
}
</style>

@endsection
