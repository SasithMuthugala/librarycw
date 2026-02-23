@extends('layouts.ui')

@section('title','Add Book')
@section('heading','➕ Add Book')

@section('content')
<div class="panel" style="max-width:560px;">
    <div class="panel-title" style="display:flex; justify-content:space-between; align-items:center;">
        <span>Book Details</span>
        <a class="link" href="{{ route('books.index') }}">← Back</a>
    </div>

    <form method="POST" action="{{ route('books.store') }}">
        @csrf

        <div class="field">
            <label class="label">Title</label>
            <input class="input" type="text" name="title" value="{{ old('title') }}">
            @error('title') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Author</label>
            <input class="input" type="text" name="author" value="{{ old('author') }}">
            @error('author') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">ISBN (optional)</label>
            <input class="input" type="text" name="isbn" value="{{ old('isbn') }}">
            @error('isbn') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Total Copies</label>
            <input class="input" type="number" name="copies_total" min="1" value="{{ old('copies_total', 1) }}">
            @error('copies_total') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Available Copies (optional)</label>
            <input class="input" type="number" name="copies_available" min="0" value="{{ old('copies_available') }}">
            @error('copies_available') <div class="err">{{ $message }}</div> @enderror
        </div>

        <button class="btnx" type="submit" style="width:100%;">SAVE ➜</button>
    </form>
</div>
@endsection
