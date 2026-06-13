@extends('layouts.app')

@section('title', 'Shop')

@section('content')

<div class="page-wrap">

    <p class="eyebrow">Explore</p>

    <h1 class="hero-title"
    style="font-size:50px;margin-bottom:50px;">
        Shop
    </h1>

    <div class="grid g3">

        <div class="card-item">

            <img src="{{ asset('img/gear.jpeg') }}"
                 class="card-img">

            <div class="card-body">

                <h3 class="card-title">
                    Brewing Gear
                </h3>

                <p class="card-text">
                    Professional brewing equipment.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
