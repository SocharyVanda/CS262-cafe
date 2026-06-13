<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    <style>
        :root{
            --black:#0a0a0a;
            --white:#f7f7f7;
            --mid:#888;
            --border:#d4d4d4;
        }

        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
        }

        body{
            background:var(--white);
            color:var(--black);
            font-family:'Georgia', serif;
            font-size:16px;
            line-height:1.75;
        }

        .site-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:18px 48px;
            border-bottom:1px solid var(--border);
        }

        .site-logo{
            font-size:28px;
            font-weight:700;
            letter-spacing:.14em;
            text-transform:uppercase;
            text-decoration:none;
            color:var(--black);
        }

        .header-right{
            display:flex;
            gap:10px;
        }

        .btn-border{
            border:1px solid var(--black);
            background:transparent;
            color:var(--black);
            padding:7px 20px;
            font-size:12px;
            letter-spacing:.07em;
            text-transform:uppercase;
            text-decoration:none;
        }

        .btn-border:hover{
            background:var(--black);
            color:var(--white);
        }

        .site-nav{
            border-bottom:1px solid var(--border);
            padding:0 48px;
            overflow-x:auto;
            white-space:nowrap;
        }

        .site-nav nav{
            display:flex;
        }

        .site-nav a{
            display:inline-block;
            padding:13px 15px;
            font-size:11px;
            letter-spacing:.09em;
            text-transform:uppercase;
            text-decoration:none;
            color:var(--mid);
            border-bottom:2px solid transparent;
        }

        .site-nav a:hover{
            color:var(--black);
            border-bottom-color:var(--black);
        }

        .hero-block{
            background:var(--black);
            color:var(--white);
            padding:120px 48px;
            text-align:center;
            position:relative;
        }

        .hero-overlay{
            position:absolute;
            inset:0;
            background:rgba(0,0,0,.55);
        }

        .hero-content{
            position:relative;
            z-index:2;
        }

        .hero-title{
            font-size:clamp(40px,6vw,72px);
            line-height:1.05;
            font-weight:700;
        }

        .hero-text{
            color:#aaa;
            max-width:500px;
            margin:20px auto 35px;
        }

        .btn-black{
            display:inline-block;
            background:var(--black);
            color:var(--white);
            padding:13px 36px;
            font-size:12px;
            letter-spacing:.1em;
            text-transform:uppercase;
            text-decoration:none;
        }

        .btn-white{
            display:inline-block;
            background:transparent;
            color:var(--white);
            border:1px solid #666;
            padding:13px 36px;
            font-size:12px;
            letter-spacing:.1em;
            text-transform:uppercase;
            text-decoration:none;
        }

        .page-wrap{
            max-width:1100px;
            margin:0 auto;
            padding:60px 24px 100px;
        }

        .eyebrow{
            font-size:11px;
            letter-spacing:.15em;
            text-transform:uppercase;
            color:var(--mid);
            margin-bottom:8px;
        }

        .sec-title{
            font-size:32px;
            margin-bottom:24px;
        }

        .grid{
            display:grid;
            gap:28px;
        }

        .g3{
            grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
        }

        .card-item{
            border:1px solid var(--border);
            background:white;
        }

        .card-img{
            width:100%;
            height:220px;
            object-fit:cover;
            display:block;
            filter:grayscale(100%);
        }

        .card-body{
            padding:20px;
        }

        .card-title{
            font-size:20px;
            margin-bottom:8px;
        }

        .card-text{
            color:#666;
            margin-bottom:16px;
        }

        .site-footer{
            border-top:1px solid var(--border);
            padding:30px;
            text-align:center;
            color:var(--mid);
            font-size:13px;
        }
    </style>
</head>

<body>

<header class="site-header">

    <a href="{{ url('/') }}" class="site-logo">
        Soulager
    </a>

    <div class="header-right">
        <a href="{{ url('/login') }}" class="btn-border">
            Login
        </a>

        <a href="{{ url('/signup') }}" class="btn-border">
            Sign Up
        </a>
    </div>

</header>

<div class="site-nav">

    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/shop') }}">Explore Shop</a>
        <a href="{{ url('/drink-bakery') }}">Drink & Bakery</a>
        <a href="{{ url('/login') }}">Profile</a>
    </nav>

</div>

@yield('content')

<footer class="site-footer">
    © 2026 Soulager Coffee
</footer>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
