@extends('layouts.app')
@section('title', 'Video Lesson')

@section('content')

<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    .call-page {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: #0f0a1e;
        display: flex; flex-direction: column;
        z-index: 500;
    }

    .call-topbar {
        height: 60px; background: #1a1330;
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 24px; border-bottom: 1px solid rgba(255,255,255,0.08);
        flex-shrink: 0;
    }

    .call-topbar-left { display: flex; align-items: center; gap: 12px; color: white; }
    .call-topbar-left i { color: #a78bfa; }
    .call-lesson-subject { font-weight: 600; font-size: 0.95rem; }
    .call-lesson-meta { font-size: 0.78rem; color: #a1a1aa; }

    .call-exit-btn {
        display: flex; align-items: center; gap: 8px;
        background: #ef4444; color: white; border: none;
        padding: 9px 18px; border-radius: 8px;
        font-size: 0.85rem; font-weight: 600;
        cursor: pointer; text-decoration: none;
        transition: all 0.2s;
        font-family: 'DM Sans', sans-serif;
    }

    .call-exit-btn:hover { background: #dc2626; color: white; }

    .call-frame-wrapper { flex: 1; position: relative; background: #000; }
    .call-frame-wrapper iframe { width: 100%; height: 100%; border: none; }

    .call-loading {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        color: white; gap: 16px;
    }

    .call-loading .spinner {
        width: 44px; height: 44px; border: 3px solid rgba(167,139,250,0.2);
        border-top-color: #a78bfa; border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    .call-loading p { font-size: 0.9rem; color: #a1a1aa; }
</style>

<div class="call-page">

    <div class="call-topbar">
        <div class="call-topbar-left">
            <i class="bi bi-camera-video-fill"></i>
            <div>
                <div class="call-lesson-subject">{{ $lesson->subject }}</div>
                <div class="call-lesson-meta">
                    {{ Auth::id() === $lesson->student_id ? 'with ' . $lesson->tutor->name : 'with ' . $lesson->student->name }}
                    &middot; {{ \Carbon\Carbon::parse($lesson->scheduled_at)->format('M j, g:i A') }}
                </div>
            </div>
        </div>
        <a href="{{ Auth::user()->role === 'tutor' ? route('tutor.lessons') : route('student.lessons') }}" class="call-exit-btn">
            <i class="bi bi-telephone-x-fill"></i> Leave Call
        </a>
    </div>

    <div class="call-frame-wrapper">
        <div class="call-loading" id="callLoading">
            <div class="spinner"></div>
            <p>Connecting to your video lesson...</p>
        </div>
        <iframe
            id="jitsiFrame"
            src="{{ $lesson->meeting_link }}#config.prejoinPageEnabled=false&userInfo.displayName=%22{{ urlencode(Auth::user()->name) }}%22"
            allow="camera; microphone; fullscreen; display-capture; autoplay"
            onload="document.getElementById('callLoading').style.display='none';"
        ></iframe>
    </div>

</div>

@endsection