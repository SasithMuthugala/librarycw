@extends('layouts.ui')

@section('title','Borrow Book')
@section('heading','Borrow Book')

@section('content')

<form method="POST" action="{{ route('loans.store') }}">

@csrf

Book:

<select name="book_id" class="input">

@foreach($books as $book)

<option value="{{ $book->id }}">

{{ $book->title }}
(Available: {{ $book->copies_available }})

</option>

@endforeach

</select>

<br><br>

Member:

<select name="member_id" class="input">

@foreach($members as $member)

<option value="{{ $member->id }}">

{{ $member->name }}

</option>

@endforeach

</select>

<br><br>

Loan Date:

<input type="date" name="loan_date" class="input">

<br><br>

Due Date:

<input type="date" name="due_date" class="input">

<br><br>

<button class="btnx">Borrow</button>

</form>

@endsection
