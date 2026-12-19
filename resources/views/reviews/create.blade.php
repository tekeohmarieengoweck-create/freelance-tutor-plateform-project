@extends('layouts.app')
@section('title', 'Rate Your Lesson')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: #f8fafc; }

    .review-page { max-width: 560px; margin: 60px auto; padding: 0 20px; }
    .review-card { background: white; border-radius: 20px; border: 1px solid #e2e8f0; padding: 36px; box-shadow: 0 4px 16px rgba(30,86,217,0.08); }
    .review-header { text-align: center; margin-bottom: 28px; }
    .review-icon { width: 60px; height: 60px; background: linear-gradient(135deg, #1e56d9, #3b82f6); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.6rem; margin: 0 auto 16px; }
    .review-title { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: #0a1628; margin-bottom: 6px; }
    .review-sub { font-size: 0.875rem; color: #94a3b8; }
    .review-sub strong { color: #1e293b; }

    .star-rating { display: flex; justify-content: center; gap: 8px; margin: 28px 0; }
    .star-rating input { display: none; }
    .star-rating label { font-size: 2.4rem; color: #e2e8f0; cursor: pointer; transition: all 0.15s; }
    .star-rating label:hover,
    .star-rating label:hover ~ label { color: #e2e8f0; }
    .star-rating input:checked ~ label { color: #f59e0b; }

    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 0.8rem; font-weight: 600; color: #475569; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.04em; }
    .form-textarea { width: 100%; padding: 12px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 0.9rem; font-family: 'DM Sans', sans-serif; resize: vertical; min-height: 100px; outline: none; }
    .form-textarea:focus { border-color: #60a5fa; background: white; }

    .btn-submit { width: 100%; padding: 13px; background: linear-gradient(135deg, #1e56d9, #3b82f6); color: white; border: none; border-radius: 10px; font-size: 0.95rem; font-weight: 700; cursor: pointer; transition: all 0.2s; }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(30,86,217,0.3); }

    .alert-error { background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 12px 16px; font-size: 0.85rem; color: #dc2626; margin-bottom: 20px; }
</style>

<div class="review-page">
    <div class="review-card">

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="review-header">
            <div class="review-icon"><i class="bi bi-star-fill"></i></div>
            <div class="review-title">Rate Your Lesson</div>
            <div class="review-sub">
                How was your <strong>{{ $lesson->subject }}</strong> session with
                <strong>{{ $lesson->tutor->name }}</strong>?
            </div>
        </div>

        <form method="POST" action="{{ route('reviews.store', $lesson->id) }}">
            @csrf

            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5"><label for="star5"><i class="bi bi-star-fill"></i></label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4"><i class="bi bi-star-fill"></i></label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3"><i class="bi bi-star-fill"></i></label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2"><i class="bi bi-star-fill"></i></label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1"><i class="bi bi-star-fill"></i></label>
            </div>

            <div class="form-group">
                <label class="form-label">Your Feedback (Optional)</label>
                <textarea name="comment" class="form-textarea" placeholder="Tell other students what made this lesson great (or what could improve)..."></textarea>
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-send-fill"></i> Submit Review
            </button>
        </form>

    </div>
</div>

<style>
    .star-rating { flex-direction: row-reverse; }
</style>
@endsection