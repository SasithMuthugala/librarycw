@extends('layouts.ui')

@section('title','Add Member')
@section('heading','➕ Add Member')

@section('content')
<div class="panel" style="max-width:560px;">
    <div class="panel-title" style="display:flex; justify-content:space-between; align-items:center;">
        <span>Member Details</span>
        <a class="link" href="{{ route('members.index') }}">← Back</a>
    </div>

    <form method="POST" action="{{ route('members.store') }}">
        @csrf

        <div class="field">
            <label class="label">Name</label>
            <input class="input" type="text" name="name" value="{{ old('name') }}">
            @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Email (optional)</label>
            <input class="input" type="email" name="email" value="{{ old('email') }}">
            @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Phone (optional)</label>
            <input class="input" type="text" name="phone" value="{{ old('phone') }}">
            @error('phone') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Address (optional)</label>
            <input class="input" type="text" name="address" value="{{ old('address') }}">
            @error('address') <div class="err">{{ $message }}</div> @enderror
        </div>

        <button class="btnx" type="submit" style="width:100%;">SAVE ➜</button>
    </form>
</div>
@endsection
