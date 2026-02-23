@extends('layouts.ui')

@section('title','Loans')
@section('heading','🔁 Loans')

@section('content')

<div class="panel" style="background: linear-gradient(135deg, rgba(50,240,230,.20), rgba(10,163,255,.14)); border:1px solid rgba(10,163,255,.14);">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
        <div>
            <div style="font-size:22px; font-weight:900;">Borrow & Return</div>
            <div class="muted" style="margin-top:6px;">Track all borrowed books and return status</div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btnx" href="{{ route('loans.create') }}">➕ New Loan</a>
            <a class="btnx btn-soft" href="{{ route('loans.overdue') }}">⏰ Overdue</a>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title">
        <span>Loans List</span>
        <span class="muted">Total: <b>{{ $loans->count() }}</b></span>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Book</th>
            <th>Member</th>
            <th>Loan Date</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Return Date</th>
            <th style="width:300px;">Action</th>
        </tr>
        </thead>

        <tbody>
        @forelse($loans as $loan)
            <tr>
                <td>{{ $loan->id }}</td>
                <td style="font-weight:900;">{{ $loan->book->title ?? 'N/A' }}</td>
                <td>{{ $loan->member->name ?? 'N/A' }}</td>
                <td class="muted">{{ $loan->loan_date?->format('Y-m-d') }}</td>
                <td class="muted">{{ $loan->due_date?->format('Y-m-d') }}</td>
                <td>
                    @if($loan->status === 'Returned')
                        <span class="badge">Returned</span>
                    @else
                        <span class="badge badge-warn">Borrowed</span>
                    @endif
                </td>
                <td class="muted">{{ $loan->return_date?->format('Y-m-d') ?? '-' }}</td>

                <td>
                    {{-- Return --}}
                    @if($loan->status === 'Borrowed')
                        <form action="{{ route('loans.return', $loan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button class="btnx btn-soft" type="submit"
                                    onclick="return confirm('Mark as returned?')">
                                ✅ Return
                            </button>
                        </form>
                    @else
                        <span class="muted">—</span>
                    @endif

                    {{-- Delete --}}
                    <form action="{{ route('loans.destroy', $loan) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btnx" type="submit"
                                onclick="return confirm('Delete this loan record?')"
                                style="margin-left:8px;">
                            🗑 Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted">No loans found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

@endsection
