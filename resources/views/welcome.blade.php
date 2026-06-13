@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="hero-block"
style="
background-image:url('{{ asset('img/hero.gif') }}');
background-size:cover;
background-position:center;
">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <p class="eyebrow" style="color:#aaa">
            Est. 2019 · Phnom Penh
        </p>

        <h1 class="hero-title">
            Coffee, Crafted<br>
            for the Curious.
        </h1>

        <p class="hero-text">
            A minimalist café rooted in quality,
            simplicity, and the ritual of a perfect cup.
        </p>

        <a href="{{ url('/shop') }}" class="btn-black">
            Explore Shop
        </a>

        <a href="{{ url('/drink-bakery') }}"
           class="btn-white">
            See Menu
        </a>

    </div>

</div>

<div class="page-wrap">

    <p class="eyebrow">Featured</p>

    <h2 class="sec-title">
        Our Signatures
    </h2>

    <div class="grid g3">

        <div class="card-item">

            <img src="{{ asset('img/coffee1.jpeg') }}"
                 class="card-img">

            <div class="card-body">

                <h3 class="card-title">
                    The Origin Blend
                </h3>

                <p class="card-text">
                    Single-origin beans from Ethiopia.
                </p>

            </div>

        </div>

        <div class="card-item">

            <img src="{{ asset('img/coffee2.jpeg') }}"
                 class="card-img">

            <div class="card-body">

                <h3 class="card-title">
                    Oat Flat White
                </h3>

                <p class="card-text">
                    Smooth oat milk signature coffee.
                </p>

            </div>

        </div>

        <div class="card-item">

            <img src="{{ asset('img/coffee3.jpeg') }}"
                 class="card-img">

            <div class="card-body">

                <h3 class="card-title">
                    Dark Roast Filter
                </h3>

                <p class="card-text">
                    Bold full-bodied pour-over coffee.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
