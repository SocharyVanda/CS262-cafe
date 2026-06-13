@extends('layouts.app')

@section('title', 'Drink & Bakery')

@section('content')

<div class="page-wrap">

    <p class="eyebrow">Menu</p>

    <h1 class="hero-title"
    style="font-size:50px;margin-bottom:50px;">
        Drink & Bakery
    </h1>

    <div class="card-item">

        <div class="card-body">

            <h3 class="card-title">
                Espresso — $3.50
            </h3>

            <p class="card-text">
                Strong and concentrated coffee.
            </p>

        </div>

    </div>

    <br>

    <div class="card-item">

        <div class="card-body">

            <h3 class="card-title">
                Almond Croissant — $4.50
            </h3>

            <p class="card-text">
                Fresh buttery pastry every morning.
            </p>

        </div>

    </div>

</div>

@endsection
