@extends('layouts.ui')

@section('title','Edit Book')
@section('heading','✏️ Edit Book')

@section('content')
<div class="panel" style="max-width:560px;">
    <div class="panel-title" style="display:flex; justify-content:space-between; align-items:center;">
        <span>Update Book</span>
        <a class="link" href="{{ route('books.index') }}">← Back</a>
    </div>

    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label class="label">Title</label>
            <input class="input" type="text" name="title" value="{{ old('title', $book->title) }}">
            @error('title') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Author</label>
            <input class="input" type="text" name="author" value="{{ old('author', $book->author) }}">
            @error('author') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">ISBN</label>
            <input class="input" type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}">
            @error('isbn') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Total Copies</label>
            <input class="input" type="number" name="copies_total" min="1" value="{{ old('copies_total', $book->copies_total) }}">
            @error('copies_total') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Available Copies</label>
            <input class="input" type="number" name="copies_available" min="0" value="{{ old('copies_available', $book->copies_available) }}">
            @error('copies_available') <div class="err">{{ $message }}</div> @enderror
        </div>

        <button class="btnx" type="submit" style="width:100%;">UPDATE ➜</button>
    </form>
</div>
@endsection
