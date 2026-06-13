@extends('layouts.app')
@section('title', 'Signup')
@section('content')

<div class="page-wrap" style="max-width:500px;">

    <h1 class="hero-title" style="font-size:42px;margin-bottom:30px;">
        Create Account
    </h1>

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('signup.post') }}">
        @csrf

        <div class="mb-3">
            <label>Username</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password"
                   name="password"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password"
                   name="password_confirmation"
                   class="form-control">
        </div>

        <button type="submit" class="btn btn-dark w-100">
            Sign Up
        </button>

    </form>
</div>

@endsection
