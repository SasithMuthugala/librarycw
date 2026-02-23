@extends('layouts.ui')

@section('title','Members')
@section('heading','👤 Members')

@section('content')

<div class="panel" style="background: linear-gradient(135deg, rgba(50,240,230,.20), rgba(10,163,255,.14)); border:1px solid rgba(10,163,255,.14);">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
        <div>
            <div style="font-size:22px; font-weight:900;">Manage Members</div>
            <div class="muted" style="margin-top:6px;">Register members and maintain details</div>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="btnx" href="{{ route('members.create') }}">➕ Add Member</a>
            <a class="btnx btn-soft" href="{{ route('reports.index') }}">📊 Reports</a>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title">
        <span>Members List</span>
        <span class="muted">Total: <b>{{ $members->count() }}</b></span>
    </div>

    <form method="GET" action="{{ route('members.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
        <input class="input" type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search by name / email / phone..." style="max-width:420px;">
        <button class="btnx" type="submit">Search</button>
        <a class="btnx btn-soft" href="{{ route('members.index') }}">Clear</a>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th style="width:220px;">Action</th>
        </tr>
        </thead>

        <tbody>
        @forelse($members as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td style="font-weight:900;">{{ $m->name }}</td>
                <td class="muted">{{ $m->email ?? '-' }}</td>
                <td class="muted">{{ $m->phone ?? '-' }}</td>
                <td class="muted">{{ $m->address ?? '-' }}</td>
                <td>
                    <a class="btnx btn-soft" href="{{ route('members.edit', $m) }}">✏️ Edit</a>

                    <form action="{{ route('members.destroy', $m) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btnx" type="submit"
                                onclick="return confirm('Delete this member?')"
                                style="margin-left:8px;">
                            🗑 Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">No members found.</td></tr>
        @endforelse
        </tbody>
    </table>

</div>

@endsection
