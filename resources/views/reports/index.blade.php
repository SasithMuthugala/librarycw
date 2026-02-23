@extends('layouts.ui')

@section('title','Reports')
@section('heading','📊 Reports')

@section('content')

@php
    // Safety (in case controller variables not passed)
    $totalBooks = $totalBooks ?? \App\Models\Book::count();
    $totalMembers = $totalMembers ?? \App\Models\Member::count();
    $totalLoans = $totalLoans ?? \App\Models\Loan::count();
    $borrowedLoans = $borrowedLoans ?? \App\Models\Loan::where('status','Borrowed')->count();
    $returnedLoans = $returnedLoans ?? \App\Models\Loan::where('status','Returned')->count();

    $availableSum = $availableSum ?? (int) \App\Models\Book::sum('copies_available');
    $totalSum = $totalSum ?? (int) \App\Models\Book::sum('copies_total');

    $overdueCount = \App\Models\Loan::where('status','Borrowed')->whereDate('due_date','<', now())->count();

    $topBooks = $topBooks ?? \App\Models\Book::orderBy('copies_total','desc')->take(5)->get();
    $recentLoans = $recentLoans ?? \App\Models\Loan::with(['book','member'])->latest()->take(8)->get();

    $notAvailable = max(0, $totalSum - $availableSum);
    $availPercent = $totalSum > 0 ? round(($availableSum / $totalSum) * 100) : 0;

    $loanTotalForBar = max(1, ($borrowedLoans + $returnedLoans));
    $borrowPct = round(($borrowedLoans / $loanTotalForBar) * 100);
    $returnPct = 100 - $borrowPct;
@endphp

{{-- HERO / SUMMARY --}}
<div class="panel" style="
    background: linear-gradient(135deg, rgba(50,240,230,.20), rgba(10,163,255,.14));
    border: 1px solid rgba(10,163,255,.14);
">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:14px; flex-wrap:wrap;">
        <div>
            <div style="font-weight:900; font-size:24px;">Library Reports</div>
            <div class="muted" style="margin-top:6px;">
                System summary • Borrow/Return performance • Stock insights
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
                <a class="btnx" href="{{ route('books.index') }}">📚 Books</a>
                <a class="btnx" href="{{ route('members.index') }}">👤 Members</a>
                <a class="btnx" href="{{ route('loans.index') }}">🔁 Loans</a>
                <a class="btnx btn-soft" href="{{ route('loans.overdue') }}">⏰ Overdue</a>
            </div>
        </div>

        <div style="
            min-width:260px;
            padding:14px;
            border-radius:18px;
            background: rgba(255,255,255,.70);
            border: 1px solid rgba(8, 40, 76, .08);
        ">
            <div style="font-weight:900;">Generated</div>
            <div class="muted" style="margin-top:6px; font-size:22px; font-weight:900;">
                {{ now()->format('Y-m-d') }}
            </div>
            <div class="muted" style="margin-top:8px;">
                Overdue loans: <b style="color:#b80000;">{{ $overdueCount }}</b>
            </div>
        </div>
    </div>
</div>

{{-- STATS GRID --}}
<div class="panel" style="padding:0; overflow:hidden;">
    <div style="display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:1px; background: rgba(8,40,76,.06);">
        <div style="padding:16px; background: rgba(255,255,255,.92);">
            <div class="muted" style="font-weight:800;">📚 Total Books</div>
            <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $totalBooks }}</div>
        </div>

        <div style="padding:16px; background: rgba(255,255,255,.92);">
            <div class="muted" style="font-weight:800;">👤 Total Members</div>
            <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $totalMembers }}</div>
        </div>

        <div style="padding:16px; background: rgba(255,255,255,.92);">
            <div class="muted" style="font-weight:800;">🔁 Total Loans</div>
            <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $totalLoans }}</div>
        </div>

        <div style="padding:16px; background: rgba(255,255,255,.92);">
            <div class="muted" style="font-weight:800;">⏰ Overdue</div>
            <div style="font-size:32px; font-weight:900; margin-top:6px;">{{ $overdueCount }}</div>
        </div>
    </div>
</div>

<style>
@media (max-width: 1100px){
    .rep-grid4{ grid-template-columns:repeat(2,minmax(0,1fr)) !important; }
}
@media (max-width: 650px){
    .rep-grid4{ grid-template-columns:1fr !important; }
}
</style>

{{-- LOANS STATUS BAR --}}
<div class="panel">
    <div class="panel-title">
        <span>Loans Status</span>
        <span class="muted">Borrowed: <b>{{ $borrowedLoans }}</b> • Returned: <b>{{ $returnedLoans }}</b></span>
    </div>

    <div style="height:12px; border-radius:999px; background: rgba(8,40,76,.07); overflow:hidden;">
        <div style="height:100%; width: {{ $borrowPct }}%;
            background: linear-gradient(135deg, rgba(255,165,0,.95), rgba(255,120,0,.95));
            border-radius:999px;">
        </div>
    </div>

    <div style="display:flex; justify-content:space-between; margin-top:10px;">
        <div class="muted">Borrowed {{ $borrowPct }}%</div>
        <div class="muted">Returned {{ $returnPct }}%</div>
    </div>
</div>

{{-- STOCK AVAILABILITY BAR --}}
<div class="panel">
    <div class="panel-title">
        <span>Stock Availability</span>
        <span class="muted">Available <b>{{ $availableSum }}</b> / {{ $totalSum }} ({{ $availPercent }}%)</span>
    </div>

    <div style="height:12px; border-radius:999px; background: rgba(8,40,76,.07); overflow:hidden;">
        <div style="height:100%; width: {{ $availPercent }}%;
            background: linear-gradient(135deg, rgba(50,240,230,.95), rgba(10,163,255,.95));
            border-radius:999px;">
        </div>
    </div>

    <div class="muted" style="margin-top:10px;">
        Not available now: <b>{{ $notAvailable }}</b>
    </div>
</div>

{{-- 2 COL: TOP BOOKS + RECENT LOANS --}}
<div style="display:grid; grid-template-columns: 1fr 1.3fr; gap:14px;" class="rep-2col">

    {{-- Top books --}}
    <div class="panel">
        <div class="panel-title">
            <span>⭐ Top Books (by total copies)</span>
            <a class="link" href="{{ route('books.index') }}">Open</a>
        </div>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Total</th>
                <th>Avail</th>
            </tr>
            </thead>
            <tbody>
            @forelse($topBooks as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td style="font-weight:900;">{{ $b->title }}</td>
                    <td>{{ $b->copies_total }}</td>
                    <td>
                        @if($b->copies_available <= 2)
                            <span class="badge badge-warn">{{ $b->copies_available }}</span>
                        @else
                            <span class="badge">{{ $b->copies_available }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No books found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Recent loans --}}
    <div class="panel">
        <div class="panel-title">
            <span>🧾 Recent Loans</span>
            <a class="link" href="{{ route('loans.index') }}">Open</a>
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
                    <td style="font-weight:900;">{{ $l->book->title ?? 'N/A' }}</td>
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
                <tr><td colspan="5" class="muted">No loans found.</td></tr>
            @endforelse
            </tbody>
        </table>

        <div style="height:10px;"></div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btnx btn-soft" href="{{ route('loans.overdue') }}">⏰ Overdue</a>
            <a class="btnx" href="{{ route('loans.create') }}">➕ New Loan</a>
        </div>
    </div>

</div>

<style>
@media (max-width: 1100px){
    .rep-2col{ grid-template-columns: 1fr !important; }
}
</style>

@endsection
