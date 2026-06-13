@extends('layouts.app')
@section('title', 'Write a Review')
@section('content')

    <div class="page-wrap" style="max-width:600px;">

        <p class="eyebrow">Share Your Experience</p>
        <h1 class="hero-title" style="font-size:42px;margin-bottom:8px;">
            Write a Review
        </h1>
        <p style="color:var(--mid);margin-bottom:36px;font-size:14px;">
            Logged in as <strong>{{ Auth::user()->name }}</strong>
        </p>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom:24px;">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('reviews.store') }}">
            @csrf

            {{-- Item name --}}
            <div class="mb-3">
                <label style="font-size:11px;letter-spacing:.1em;text-transform:uppercase;">
                    Item Name
                </label>
                <input type="text" name="item_name" class="form-control" placeholder="e.g. Iced Latte, Croissant…"
                    value="{{ old('item_name') }}">
            </div>

            {{-- Review title --}}
            <div class="mb-3">
                <label style="font-size:11px;letter-spacing:.1em;text-transform:uppercase;">
                    Review Title
                </label>
                <input type="text" name="title" class="form-control" placeholder="Sum it up in a few words"
                    value="{{ old('title') }}">
            </div>

            {{-- Star rating --}}
            <div class="mb-3">
                <label style="font-size:11px;letter-spacing:.1em;text-transform:uppercase;display:block;margin-bottom:8px;">
                    Rating
                </label>

                <div style="display:flex;gap:6px;">
                    @for ($i = 1; $i <= 5; $i++)
                        <label style="cursor:pointer;font-size:28px;line-height:1;"
                            title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                            <input type="radio" name="rating" value="{{ $i }}" style="display:none;"
                                {{ old('rating') == $i ? 'checked' : '' }}>
                            <span class="star-label" data-val="{{ $i }}"
                                style="color:{{ old('rating') >= $i ? '#0a0a0a' : '#ccc' }};">★</span>
                        </label>
                    @endfor
                </div>
            </div>

            {{-- Review body --}}
            <div class="mb-4">
                <label style="font-size:11px;letter-spacing:.1em;text-transform:uppercase;">
                    Your Review
                </label>
                <textarea name="body" class="form-control" rows="6" placeholder="Tell us about your experience…">{{ old('body') }}</textarea>
            </div>

            <div style="display:flex;gap:12px;align-items:center;">
                <button type="submit" class="btn btn-dark" style="padding:11px 32px;letter-spacing:.07em;font-size:13px;">
                    Post Review
                </button>
                <a href="{{ route('reviews.index') }}"
                    style="font-size:12px;color:var(--mid);text-decoration:none;letter-spacing:.05em;">
                    Cancel
                </a>
            </div>

        </form>
    </div>

    {{-- Interactive star highlight --}}
    <script>
        const stars = document.querySelectorAll('.star-label');

        stars.forEach(star => {
            star.addEventListener('mouseenter', () => {
                const val = +star.dataset.val;
                stars.forEach(s => {
                    s.style.color = +s.dataset.val <= val ? '#0a0a0a' : '#ccc';
                });
            });

            star.addEventListener('mouseleave', () => {
                const checked = document.querySelector('input[name="rating"]:checked');
                const selected = checked ? +checked.value : 0;
                stars.forEach(s => {
                    s.style.color = +s.dataset.val <= selected ? '#0a0a0a' : '#ccc';
                });
            });

            star.addEventListener('click', () => {
                const val = +star.dataset.val;
                const radio = document.querySelector(`input[name="rating"][value="${val}"]`);
                radio.checked = true;
                stars.forEach(s => {
                    s.style.color = +s.dataset.val <= val ? '#0a0a0a' : '#ccc';
                });
            });
        });
    </script>

@endsection
