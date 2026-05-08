@extends('layouts.app')
@section('title', 'Tutor Dashboard')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --purple-deep: #0f0a1e;
        --purple-mid: #2d1b69;
        --purple-primary: #7c3aed;
        --purple-light: #a78bfa;
        --purple-pale: #f5f3ff;
        --purple-accent: #c4b5fd;
        --gold: #f59e0b;
        --gold-light: #fcd34d;
        --white: #ffffff;
        --gray-50: #fafafa;
        --gray-100: #f4f4f5;
        --gray-200: #e4e4e7;
        --gray-400: #a1a1aa;
        --gray-600: #52525b;
        --gray-800: #18181b;
        --sidebar-w: 260px;
        --topnav-h: 68px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
        --shadow-md: 0 4px 16px rgba(124,58,237,0.12);
        --shadow-lg: 0 12px 40px rgba(124,58,237,0.18);
        --radius: 16px;
        --radius-sm: 10px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--gray-50);
        color: var(--gray-800);
        min-height: 100vh;
    }

    /* -- SIDEBAR -- */
    .sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--purple-deep);
        display: flex;
        flex-direction: column;
        z-index: 200;
        overflow: hidden;
    }

    .sidebar::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(124,58,237,0.35) 0%, transparent 70%);
        pointer-events: none;
    }

    .sidebar::after {
        content: '';
        position: absolute;
        bottom: 60px; left: -40px;
        width: 160px; height: 160px;
        background: radial-gradient(circle, rgba(167,139,250,0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    .sidebar-logo {
        padding: 24px 24px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }

    .logo-icon {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .logo-text {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: white;
        letter-spacing: 0.01em;
    }

    .logo-sub {
        font-size: 0.65rem;
        color: var(--purple-accent);
        font-weight: 500;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        display: block;
        margin-top: -2px;
    }

    .sidebar-nav {
        flex: 1;
        padding: 20px 14px;
        overflow-y: auto;
    }

    .nav-section-label {
        font-size: 0.65rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.3);
        padding: 0 10px;
        margin-bottom: 6px;
        margin-top: 18px;
    }

    .nav-section-label:first-child { margin-top: 0; }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border-radius: var(--radius-sm);
        color: rgba(255,255,255,0.6);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s;
        margin-bottom: 2px;
    }

    .nav-item:hover {
        background: rgba(255,255,255,0.07);
        color: white;
    }

    .nav-item.active {
        background: linear-gradient(135deg, var(--purple-primary), #6d28d9);
        color: white;
        box-shadow: 0 4px 14px rgba(124,58,237,0.4);
    }

    .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }

    .nav-badge {
        margin-left: auto;
        background: var(--gold);
        color: var(--purple-deep);
        font-size: 0.65rem;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 20px;
    }

    .sidebar-footer {
        padding: 16px 14px;
        border-top: 1px solid rgba(255,255,255,0.07);
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: var(--radius-sm);
        background: rgba(255,255,255,0.05);
    }

    .sidebar-user-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 0.8rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    .sidebar-user-name {
        font-size: 0.8rem;
        font-weight: 600;
        color: white;
        line-height: 1.2;
    }

    .sidebar-user-role {
        font-size: 0.68rem;
        color: var(--purple-accent);
    }

    /* -- TOP NAV -- */
    .top-nav {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: var(--topnav-h);
        background: var(--white);
        border-bottom: 1px solid var(--gray-200);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px 0 calc(var(--sidebar-w) + 28px);
        z-index: 100;
        box-shadow: var(--shadow-sm);
    }

    .top-nav-greeting {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--purple-deep);
    }

    .top-nav-date {
        font-size: 0.75rem;
        color: var(--gray-400);
        margin-top: 1px;
    }

    .top-nav-right {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .nav-icon-btn {
        width: 38px; height: 38px;
        border-radius: 50%;
        border: none;
        background: var(--gray-100);
        color: var(--gray-600);
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
        transition: all 0.2s;
        position: relative;
    }

    .nav-icon-btn:hover { background: var(--purple-pale); color: var(--purple-primary); }

    .notif-dot {
        position: absolute;
        top: 6px; right: 6px;
        width: 8px; height: 8px;
        background: var(--gold);
        border-radius: 50%;
        border: 2px solid white;
    }

    .nav-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        color: white;
        display: flex; align-items: center; justify-content: center;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        border: 2px solid var(--purple-pale);
        transition: box-shadow 0.2s;
    }

    .nav-avatar:hover { box-shadow: 0 0 0 3px var(--purple-accent); }

    /* -- MAIN -- */
    .main-content {
        margin-left: var(--sidebar-w);
        margin-top: var(--topnav-h);
        padding: 32px 32px 48px;
    }

    /* -- HERO -- */
    .hero-banner {
        background: linear-gradient(135deg, var(--purple-deep) 0%, var(--purple-mid) 55%, var(--purple-primary) 100%);
        border-radius: var(--radius);
        padding: 36px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--shadow-lg);
    }

    .hero-banner::before {
        content: '';
        position: absolute;
        top: -80px; right: 120px;
        width: 300px; height: 300px;
        background: radial-gradient(circle, rgba(196,181,253,0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-banner::after {
        content: '';
        position: absolute;
        bottom: -50px; right: -50px;
        width: 220px; height: 220px;
        background: radial-gradient(circle, rgba(124,58,237,0.4) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-text h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        font-weight: 700;
        color: white;
        line-height: 1.2;
        margin-bottom: 8px;
    }

    .hero-text p {
        font-size: 0.9rem;
        color: rgba(255,255,255,0.65);
        max-width: 380px;
    }

    .hero-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .hero-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: white;
        color: var(--purple-primary);
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 4px 14px rgba(0,0,0,0.15);
    }

    .hero-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        color: var(--purple-mid);
    }

    .hero-cta-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.1);
        color: white;
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        border: 1px solid rgba(255,255,255,0.2);
        transition: all 0.2s;
        backdrop-filter: blur(10px);
    }

    .hero-cta-outline:hover {
        background: rgba(255,255,255,0.18);
        color: white;
        transform: translateY(-2px);
    }

    .hero-illustration {
        width: 160px; height: 120px;
        background: rgba(255,255,255,0.08);
        border-radius: var(--radius);
        display: flex; align-items: center; justify-content: center;
        font-size: 4rem;
        border: 1px solid rgba(255,255,255,0.12);
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    /* -- STATS -- */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: white;
        border-radius: var(--radius);
        padding: 22px 24px;
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
        transition: all 0.25s;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--purple-accent);
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--purple-primary), var(--purple-light));
        opacity: 0;
        transition: opacity 0.25s;
    }

    .stat-card:hover::after { opacity: 1; }

    .stat-icon {
        width: 44px; height: 44px;
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
        margin-bottom: 14px;
    }

    .stat-icon.purple { background: var(--purple-pale); color: var(--purple-primary); }
    .stat-icon.gold { background: #fffbeb; color: var(--gold); }
    .stat-icon.green { background: #f0fdf4; color: #16a34a; }
    .stat-icon.rose { background: #fff1f2; color: #e11d48; }

    .stat-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--purple-deep);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 0.78rem;
        color: var(--gray-400);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* -- BOTTOM GRID -- */
    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 360px;
        gap: 22px;
    }

    .card {
        background: white;
        border-radius: var(--radius);
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .card-header {
        padding: 20px 24px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--gray-100);
    }

    .card-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--purple-deep);
    }

    .card-link {
        font-size: 0.78rem;
        color: var(--purple-primary);
        font-weight: 600;
        text-decoration: none;
        display: flex; align-items: center; gap: 4px;
        transition: gap 0.2s;
    }

    .card-link:hover { gap: 8px; }

    .card-body { padding: 8px 0; }

    /* -- LESSON ITEMS -- */
    .lesson-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 24px;
        transition: background 0.15s;
        cursor: pointer;
    }

    .lesson-item:hover { background: var(--gray-50); }

    .lesson-avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--purple-primary), var(--purple-light));
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 0.85rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    .lesson-info { flex: 1; min-width: 0; }

    .lesson-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-800);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .lesson-meta {
        font-size: 0.75rem;
        color: var(--gray-400);
        margin-top: 2px;
    }

    .lesson-badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        flex-shrink: 0;
    }

    .badge-upcoming { background: var(--purple-pale); color: var(--purple-primary); }
    .badge-pending { background: #fffbeb; color: var(--gold); }
    .badge-completed { background: #f0fdf4; color: #16a34a; }

    .empty-state {
        padding: 40px 24px;
        text-align: center;
        color: var(--gray-400);
    }

    .empty-state i { font-size: 2.5rem; margin-bottom: 10px; opacity: 0.4; display: block; }
    .empty-state p { font-size: 0.875rem; }

    /* -- PENDING REQUESTS -- */
    .request-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        transition: background 0.15s;
        border-bottom: 1px solid var(--gray-100);
    }

    .request-item:last-child { border-bottom: none; }
    .request-item:hover { background: var(--gray-50); }

    .request-avatar {
        width: 40px; height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0f0a1e, #2d1b69);
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 0.8rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    .request-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gray-800);
    }

    .request-time {
        font-size: 0.72rem;
        color: var(--gray-400);
        margin-top: 1px;
    }

    .request-actions {
        margin-left: auto;
        display: flex;
        gap: 6px;
        flex-shrink: 0;
    }

    .btn-accept {
        background: var(--purple-primary);
        color: white;
        border: none;
        padding: 5px 12px;
        border-radius: 7px;
        font-size: 0.72rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-accept:hover { background: var(--purple-mid); transform: translateY(-1px); }

    .btn-decline {
        background: var(--gray-100);
        color: var(--gray-600);
        border: none;
        padding: 5px 12px;
        border-radius: 7px;
        font-size: 0.72rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-decline:hover { background: #fee2e2; color: #e11d48; }

    /* -- EARNINGS MINI CHART -- */
    .earnings-bar {
        display: flex;
        align-items: flex-end;
        gap: 6px;
        height: 60px;
        padding: 0 24px 16px;
    }

    .bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; }

    .bar-fill {
        width: 100%;
        border-radius: 4px 4px 0 0;
        background: linear-gradient(180deg, var(--purple-light), var(--purple-primary));
        transition: height 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        min-height: 4px;
    }

    .bar-label { font-size: 0.6rem; color: var(--gray-400); font-weight: 500; }

    /* -- ANIMATIONS -- */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-banner { animation: fadeUp 0.5s ease both; }
    .stats-grid .stat-card:nth-child(1) { animation: fadeUp 0.5s 0.1s ease both; }
    .stats-grid .stat-card:nth-child(2) { animation: fadeUp 0.5s 0.15s ease both; }
    .stats-grid .stat-card:nth-child(3) { animation: fadeUp 0.5s 0.2s ease both; }
    .stats-grid .stat-card:nth-child(4) { animation: fadeUp 0.5s 0.25s ease both; }
    .bottom-grid .card:nth-child(1) { animation: fadeUp 0.5s 0.3s ease both; }
    .bottom-grid .card:nth-child(2) { animation: fadeUp 0.5s 0.35s ease both; }
</style>

<!-- SIDEBAR -->

<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="logo-text">LearnHub</div>
            <span class="logo-sub">Tutor Portal</span>
        </div>
    </div>


<nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="#" class="nav-item active">
        <i class="bi bi-grid-fill"></i> Dashboard
    </a>
    <a href="#" class="nav-item">
        <i class="bi bi-calendar3"></i> My Lessons
        @if(isset($upcomingLessons) && count($upcomingLessons) > 0)
            <span class="nav-badge">{{ count($upcomingLessons) }}</span>
        @endif
    </a>
    <a href="#" class="nav-item">
        <i class="bi bi-people-fill"></i> My Students
    </a>
    <a href="#" class="nav-item">
        <i class="bi bi-chat-dots-fill"></i> Messages
        @if(isset($unreadMessages) && $unreadMessages > 0)
            <span class="nav-badge">{{ $unreadMessages }}</span>
        @endif
    </a>
    <a href="#" class="nav-item">
        <i class="bi bi-hourglass-split"></i> Requests
        @if(isset($pendingRequests) && $pendingRequests > 0)
            <span class="nav-badge">{{ $pendingRequests }}</span>
        @endif
    </a>

    <div class="nav-section-label">Finance</div>
    <a href="#" class="nav-item">
        <i class="bi bi-wallet2"></i> Earnings
    </a>

    <div class="nav-section-label">Account</div>
    <a href="{{ route('profile.edit') }}" class="nav-item">
        <i class="bi bi-person-fill"></i> Profile
    </a>
    <a href="#" class="nav-item">
        <i class="bi bi-gear-fill"></i> Settings
    </a>
</nav>

<div class="sidebar-footer">
    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div>
            <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
            <div class="sidebar-user-role">Tutor</div>
        </div>
    </div>
</div>


</div>

<!-- TOP NAV -->

<div class="top-nav">
    <div>
        <div class="top-nav-greeting">Good {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }}, {{ explode(' ', auth()->user()->name)[0] }} ✨</div>
        <div class="top-nav-date">{{ now()->format('l, F j, Y') }}</div>
    </div>
    <div class="top-nav-right">
        <button class="nav-icon-btn">
            <i class="bi bi-bell-fill"></i>
            @if(isset($unreadMessages) && $unreadMessages > 0)
                <span class="notif-dot"></span>
            @endif
        </button>
        <button class="nav-icon-btn">
            <i class="bi bi-search"></i>
        </button>
        <div class="nav-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
    </div>
</div>

<!-- MAIN CONTENT -->

<div class="main-content">


<!-- Hero Banner -->
<div class="hero-banner">
    <div class="hero-text">
        <h1>Welcome back,<br>{{ explode(' ', auth()->user()->name)[0] }}!</h1>
        <p>You have {{ $pendingRequests ?? 0 }} pending requests and {{ isset($upcomingLessons) ? count($upcomingLessons) : 0 }} upcoming lessons today.</p>
        <div class="hero-actions">
            <a href="#" class="hero-cta">
                <i class="bi bi-calendar-plus"></i> Manage Schedule
            </a>
            <a href="#" class="hero-cta-outline">
                <i class="bi bi-people"></i> View Students
            </a>
        </div>
    </div>
    <div class="hero-illustration">🎓</div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="bi bi-book-fill"></i></div>
        <div class="stat-value">{{ $totalLessons ?? 0 }}</div>
        <div class="stat-label">Total Lessons</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
        <div class="stat-value">{{ $completedLessons ?? 0 }}</div>
        <div class="stat-label">Completed</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="bi bi-currency-dollar"></i></div>
        <div class="stat-value">${{ number_format($totalEarnings ?? 0) }}</div>
        <div class="stat-label">Total Earnings</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon rose"><i class="bi bi-hourglass-split"></i></div>
        <div class="stat-value">{{ $pendingRequests ?? 0 }}</div>
        <div class="stat-label">Pending Requests</div>
    </div>
</div>

<!-- Bottom Grid -->
<div class="bottom-grid">

    <!-- Upcoming Lessons -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Upcoming Lessons</span>
            <a href="#" class="card-link">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="card-body">
            @forelse($upcomingLessons ?? [] as $lesson)
                <div class="lesson-item">
                    <div class="lesson-avatar">
                        {{ strtoupper(substr($lesson->student->name ?? 'S', 0, 2)) }}
                    </div>
                    <div class="lesson-info">
                        <div class="lesson-title">{{ $lesson->student->name ?? 'Student' }}</div>
                        <div class="lesson-meta">
                            <i class="bi bi-clock"></i>
                            {{ \Carbon\Carbon::parse($lesson->scheduled_at)->format('M j · g:i A') }}
                        </div>
                    </div>
                    <span class="lesson-badge badge-upcoming">Upcoming</span>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>No upcoming lessons scheduled.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pending Requests -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Pending Requests</span>
            @if(isset($pendingRequests) && $pendingRequests > 0)
                <span class="lesson-badge badge-pending">{{ $pendingRequests }} new</span>
            @endif
        </div>
        <div class="card-body">
            @forelse($upcomingLessons ?? [] as $lesson)
                @if(isset($lesson->status) && $lesson->status === 'pending')
                <div class="request-item">
                    <div class="request-avatar">
                        {{ strtoupper(substr($lesson->student->name ?? 'S', 0, 2)) }}
                    </div>
                    <div>
                        <div class="request-name">{{ $lesson->student->name ?? 'Student' }}</div>
                        <div class="request-time">
                            {{ \Carbon\Carbon::parse($lesson->scheduled_at)->format('M j · g:i A') }}
                        </div>
                    </div>
                    <div class="request-actions">
                        <button class="btn-accept">Accept</button>
                        <button class="btn-decline">Decline</button>
                    </div>
                </div>
                @endif
            @empty
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>No pending requests.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
```

</div>

@endsection