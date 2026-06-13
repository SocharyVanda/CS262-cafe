@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-wrap">

    {{-- Success message after login --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h1 class="hero-title">
        Welcome, {{ Auth::user()->name }}! 👋
    </h1>

    <p class="text-muted">
        You are logged in as <strong>{{ Auth::user()->email }}</strong>
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-dark">Logout</button>
    </form>

</div>

@endsection
