@extends('layouts.ui')

@section('title','Overdue Loans')
@section('heading','⏰ Overdue Loans')

@section('content')

<div class="panel">

<div class="panel-title">
Overdue Books
</div>

<table>

<thead>
<tr>
<th>ID</th>
<th>Book</th>
<th>Member</th>
<th>Due Date</th>
<th>Days Overdue</th>
<th>Action</th>
</tr>
</thead>

<tbody>

@forelse($loans as $loan)

@php
$days = now()->diffInDays($loan->due_date);
@endphp

<tr>

<td>{{ $loan->id }}</td>

<td>{{ $loan->book->title ?? '' }}</td>

<td>{{ $loan->member->name ?? '' }}</td>

<td>{{ $loan->due_date }}</td>

<td>
<span class="badge" style="background:red;color:white;">
{{ $days }} days
</span>
</td>

<td>

<form method="POST"
action="{{ route('loans.return',$loan) }}">

@csrf
@method('PUT')

<button class="btnx"
onclick="return confirm('Return book?')">

Return

</button>

</form>

</td>

</tr>

@empty

<tr>
<td colspan="6">
No overdue loans
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

@endsection
