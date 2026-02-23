@extends('layouts.ui')

@section('title','Books')
@section('heading','📚 Books')

@section('content')

<div class="panel" style="background: linear-gradient(135deg, rgba(50,240,230,.20), rgba(10,163,255,.14)); border:1px solid rgba(10,163,255,.14);">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
        <div>
            <div style="font-size:22px; font-weight:900;">Manage Books</div>
            <div class="muted" style="margin-top:6px;">Search, add, update and delete books</div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btnx" href="{{ route('books.create') }}">➕ Add Book</a>
            <a class="btnx btn-soft" href="{{ route('reports.index') }}">📊 Reports</a>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title">
        <span>Books List</span>
        <span class="muted">Total: <b>{{ $books->count() }}</b></span>
    </div>

    <form method="GET" action="{{ route('books.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
        <input class="input" type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search by title / author / ISBN..." style="max-width:420px;">
        <button class="btnx" type="submit">Search</button>
        <a class="btnx btn-soft" href="{{ route('books.index') }}">Clear</a>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Total</th>
            <th>Available</th>
            <th style="width:220px;">Action</th>
        </tr>
        </thead>

        <tbody>
        @forelse($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td style="font-weight:900;">{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td class="muted">{{ $book->isbn ?? '-' }}</td>
                <td>{{ $book->copies_total }}</td>
                <td>
                    @if($book->copies_available <= 2)
                        <span class="badge badge-warn">{{ $book->copies_available }}</span>
                    @else
                        <span class="badge">{{ $book->copies_available }}</span>
                    @endif
                </td>
                <td>
                    <a class="btnx btn-soft" href="{{ route('books.edit', $book) }}">✏️ Edit</a>

                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btnx" type="submit"
                                onclick="return confirm('Delete this book?')"
                                style="margin-left:8px;">
                            🗑 Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">No books found.</td></tr>
        @endforelse
        </tbody>
    </table>

</div>

@endsection
