@extends('layouts.ui')

@section('title','Edit Member')
@section('heading','✏️ Edit Member')

@section('content')
<div class="panel" style="max-width:560px;">
    <div class="panel-title" style="display:flex; justify-content:space-between; align-items:center;">
        <span>Update Member</span>
        <a class="link" href="{{ route('members.index') }}">← Back</a>
    </div>

    <form method="POST" action="{{ route('members.update', $member) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label class="label">Name</label>
            <input class="input" type="text" name="name" value="{{ old('name', $member->name) }}">
            @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Email</label>
            <input class="input" type="email" name="email" value="{{ old('email', $member->email) }}">
            @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Phone</label>
            <input class="input" type="text" name="phone" value="{{ old('phone', $member->phone) }}">
            @error('phone') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">Address</label>
            <input class="input" type="text" name="address" value="{{ old('address', $member->address) }}">
            @error('address') <div class="err">{{ $message }}</div> @enderror
        </div>

        <button class="btnx" type="submit" style="width:100%;">UPDATE ➜</button>
    </form>
</div>
@endsection
