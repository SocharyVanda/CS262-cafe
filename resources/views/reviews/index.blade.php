@extends('layouts.app')
@section('title', 'Reviews')
@section('content')

    {{-- Hero --}}
    <div class="hero-block">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="eyebrow" style="color:#aaa;margin-bottom:12px;">Community</p>
            <h1 class="hero-title">What Our Guests Say</h1>
            <p class="hero-text">Honest reviews from the people who matter most — our customers.</p>

            @auth
                <a href="{{ route('reviews.create') }}" class="btn-white" style="margin-top:8px;">
                    + Write a Review
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-white" style="margin-top:8px;">
                    Log in to Write a Review
                </a>
            @endauth
        </div>
    </div>

    <div class="page-wrap">

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if ($reviews->isEmpty())
            <p style="color:var(--mid);text-align:center;padding:60px 0;">
                No reviews yet — be the first to share your experience.
            </p>
        @else
            <div class="grid g3">
                @foreach ($reviews as $review)
                    <div class="card-item">
                        <div class="card-body">

                            {{-- Star rating --}}
                            <div style="margin-bottom:10px;font-size:18px;letter-spacing:2px;color:#0a0a0a;">
                                @for ($i = 1; $i <= 5; $i++)
                                    {{ $i <= $review->rating ? '★' : '☆' }}
                                @endfor
                            </div>

                            {{-- Item badge --}}
                            <p class="eyebrow" style="margin-bottom:6px;">
                                {{ $review->item_name }}
                            </p>

                            <h3 class="card-title">{{ $review->title }}</h3>

                            <p class="card-text" style="font-size:14px;line-height:1.65;">
                                {{ Str::limit($review->body, 160) }}
                            </p>

                            {{-- Author & date --}}
                            <div
                                style="display:flex;justify-content:space-between;align-items:center;
                                    border-top:1px solid var(--border);padding-top:12px;margin-top:12px;
                                    font-size:12px;color:var(--mid);letter-spacing:.05em;">
                                <span>{{ $review->user->name }}</span>
                                <span>{{ $review->created_at->format('M j, Y') }}</span>
                            </div>

                            {{-- Delete button (own reviews only) --}}
                            @auth
                                @if (Auth::id() === $review->user_id)
                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                                        style="margin-top:12px;" onsubmit="return confirm('Delete this review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background:none;border:none;color:#c0392b;
                                                   font-size:12px;letter-spacing:.05em;cursor:pointer;padding:0;">
                                            Delete Review
                                        </button>
                                    </form>
                                @endif
                            @endauth

                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div style="margin-top:48px;display:flex;justify-content:center;">
                {{ $reviews->links() }}
            </div>
        @endif

    </div>

@endsection
