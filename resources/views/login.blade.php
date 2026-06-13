@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="page-wrap" style="max-width:500px;">

    <h1 class="hero-title" style="font-size:42px;margin-bottom:30px;">
        Login
    </h1>

    {{-- Success message from signup --}}
    @if (session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Login error messages --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">❌ {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror">
        </div>

        <button type="submit" class="btn btn-dark w-100">Login</button>

        <p class="mt-3 text-center">
            No account yet? <a href="{{ route('signup') }}">Sign Up</a>
        </p>

    </form>
</div>

@endsection
