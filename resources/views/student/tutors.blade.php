@extends('layouts.app')
@section('title', 'Find Tutors')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --blue-deep: #0a1628;
        --blue-primary: #1e56d9;
        --blue-light: #3b82f6;
        --blue-pale: #eff6ff;
        --blue-accent: #60a5fa;
        --gold: #f59e0b;
        --white: #ffffff;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-400: #94a3b8;
        --gray-600: #475569;
        --gray-800: #1e293b;
        --sidebar-w: 260px;
        --topnav-h: 68px;
        --radius: 16px;
        --radius-sm: 10px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
        --shadow-md: 0 4px 16px rgba(30,86,217,0.10);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--gray-50); color: var(--gray-800); }

    /* SIDEBAR */
    .sidebar {
        position: fixed; top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--blue-deep);
        display: flex; flex-direction: column;
        z-index: 200; overflow: hidden;
    }

    .sidebar::before {
        content: ''; position: absolute;
        top: -80px; right: -80px;
        width: 220px; height: 220px;
        background: radial-gradient(circle, rgba(30,86,217,0.35) 0%, transparent 70%);
        pointer-events: none;
    }

    .sidebar-logo {
        padding: 24px 24px 20px;
        display: flex; align-items: center; gap: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }

    .logo-icon {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent));
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1rem; flex-shrink: 0;
    }

    .logo-text { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: white; }
    .logo-sub { font-size: 0.65rem; color: var(--blue-accent); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; display: block; }

    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }

    .nav-section-label {
        font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em;
        text-transform: uppercase; color: rgba(255,255,255,0.3);
        padding: 0 10px; margin-bottom: 6px; margin-top: 18px;
    }

    .nav-section-label:first-child { margin-top: 0; }

    .nav-item {
        display: flex; align-items: center; gap: 12px;
        padding: 11px 14px; border-radius: var(--radius-sm);
        color: rgba(255,255,255,0.6); text-decoration: none;
        font-size: 0.875rem; font-weight: 500;
        transition: all 0.2s; margin-bottom: 2px;
    }

    .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
    .nav-item.active { background: linear-gradient(135deg, var(--blue-primary), #2563eb); color: white; box-shadow: 0 4px 14px rgba(30,86,217,0.4); }
    .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }

    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(255,255,255,0.07); }

    .sidebar-user {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 12px; border-radius: var(--radius-sm);
        background: rgba(255,255,255,0.05);
    }

    .sidebar-user-avatar {
        width: 34px; height: 34px; border-radius: 50%;
        background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent));
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 0.8rem; font-weight: 600; flex-shrink: 0;
    }

    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: white; line-height: 1.2; }
    .sidebar-user-role { font-size: 0.68rem; color: var(--blue-accent); }

    /* TOP NAV */
    .top-nav {
        position: fixed; top: 0; left: 0; right: 0;
        height: var(--topnav-h);
        background: var(--white);
        border-bottom: 1px solid var(--gray-200);
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 28px 0 calc(var(--sidebar-w) + 28px);
        z-index: 100; box-shadow: var(--shadow-sm);
    }

    .top-nav-title { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; color: var(--blue-deep); }
    .top-nav-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 1px; }

    .nav-avatar {
        width: 38px; height: 38px; border-radius: 50%;
        background: linear-gradient(135deg, var(--blue-primary), var(--blue-light));
        color: white; display: flex; align-items: center; justify-content: center;
        font-weight: 600; font-size: 0.85rem; cursor: pointer;
    }

    /* MAIN */
    .main-content { margin-left: var(--sidebar-w); margin-top: var(--topnav-h); padding: 32px; }

    /* SEARCH BAR */
    .search-bar {
        background: white; border-radius: var(--radius);
        padding: 20px 24px; margin-bottom: 24px;
        border: 1px solid var(--gray-200);
        display: flex; gap: 14px; align-items: center;
        box-shadow: var(--shadow-sm);
    }

    .search-input-wrapper { flex: 1; position: relative; }

    .search-input {
        width: 100%; padding: 11px 14px 11px 40px;
        background: var(--gray-50); border: 1px solid var(--gray-200);
        border-radius: var(--radius-sm); font-size: 0.9rem;
        font-family: 'DM Sans', sans-serif; color: var(--gray-800);
        outline: none; transition: all 0.2s;
    }

    .search-input:focus { border-color: var(--blue-accent); background: white; box-shadow: 0 0 0 3px rgba(96,165,250,0.1); }
    .search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--gray-400); font-size: 0.9rem; }

    .filter-select {
        padding: 11px 14px; background: var(--gray-50);
        border: 1px solid var(--gray-200); border-radius: var(--radius-sm);
        font-size: 0.875rem; font-family: 'DM Sans', sans-serif;
        color: var(--gray-600); outline: none; cursor: pointer;
    }

    /* TUTORS GRID */
    .tutors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .tutor-card {
        background: white; border-radius: var(--radius);
        border: 1px solid var(--gray-200); padding: 24px;
        box-shadow: var(--shadow-sm); transition: all 0.25s;
        position: relative; overflow: hidden;
    }

    .tutor-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: var(--blue-accent); }

    .tutor-card::after {
        content: ''; position: absolute; top: 0; left: 0; right: 0;
        height: 3px; background: linear-gradient(90deg, var(--blue-primary), var(--blue-accent));
        opacity: 0; transition: opacity 0.25s;
    }

    .tutor-card:hover::after { opacity: 1; }

    .tutor-avatar {
        width: 64px; height: 64px; border-radius: 50%;
        background: linear-gradient(135deg, var(--blue-deep), var(--blue-primary));
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.3rem; font-weight: 700;
        margin-bottom: 14px;
    }

    .tutor-name { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 600; color: var(--blue-deep); margin-bottom: 4px; }
    .tutor-subject { font-size: 0.82rem; color: var(--blue-primary); font-weight: 600; margin-bottom: 8px; }
    .tutor-bio { font-size: 0.82rem; color: var(--gray-400); line-height: 1.6; margin-bottom: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .tutor-meta { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }

    .tutor-rating { display: flex; align-items: center; gap: 4px; font-size: 0.82rem; font-weight: 600; color: var(--gold); }
    .tutor-rate { font-size: 0.82rem; color: var(--gray-600); }
    .tutor-rate span { font-weight: 700; color: var(--gray-800); }

    .btn-book {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        width: 100%; padding: 11px;
        background: linear-gradient(135deg, var(--blue-primary), var(--blue-light));
        color: white; border: none; border-radius: var(--radius-sm);
        font-size: 0.875rem; font-weight: 600;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer; transition: all 0.2s; text-decoration: none;
    }

    .btn-book:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(30,86,217,0.3); color: white; }

    /* SUCCESS ALERT */
    .alert-success {
        background: #f0fdf4; border: 1px solid #86efac;
        border-radius: var(--radius-sm); padding: 14px 18px;
        font-size: 0.875rem; color: #16a34a;
        margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
    }

    .empty-state { text-align: center; padding: 60px 20px; color: var(--gray-400); }
    .empty-state i { font-size: 3rem; margin-bottom: 12px; display: block; opacity: 0.3; }

    /* PAGINATION */
    .pagination-wrapper { margin-top: 28px; display: flex; justify-content: center; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .tutor-card { animation: fadeUp 0.4s ease both; }
</style>

<!-- SIDEBAR -->

<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <div>
            <div class="logo-text">LearnHub</div>
            <span class="logo-sub">Student Portal</span>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('student.dashboard') }}" class="nav-item">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>
        <a href="#" class="nav-item">
            <i class="bi bi-calendar3"></i> My Lessons
        </a>
        <a href="{{ route('student.tutors') }}" class="nav-item active">
            <i class="bi bi-people-fill"></i> Find Tutors
        </a>
        <a href="#" class="nav-item">
            <i class="bi bi-chat-dots-fill"></i> Messages
        </a>
        <div class="nav-section-label">Account</div>
        <a href="{{ route('profile.edit') }}" class="nav-item">
            <i class="bi bi-person-fill"></i> Profile
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">Student</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
            @csrf
            <button type="submit" style="width:100%;padding:10px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:10px;color:#94a3b8;font-size:0.85rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<!-- TOP NAV -->

<div class="top-nav">
    <div>
        <div class="top-nav-title">Find Tutors</div>
        <div class="top-nav-sub">Browse and book from our expert tutors</div>
    </div>
    <div class="nav-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
</div>

<!-- MAIN CONTENT -->

<div class="main-content">

@if(session('success'))
    <div class="alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
@endif

<!-- Search Bar -->
<div class="search-bar">
    <div class="search-input-wrapper">
        <i class="bi bi-search search-icon"></i>
        <input type="text" class="search-input" placeholder="Search tutors by name or subject..." id="searchInput">
    </div>
    <select class="filter-select" id="subjectFilter">
        <option value="">All Subjects</option>
        <option>Mathematics</option>
        <option>English</option>
        <option>Science</option>
        <option>Programming</option>
        <option>History</option>
        <option>Languages</option>
    </select>
</div>

<!-- Tutors Grid -->
@if($tutors->count() > 0)
    <div class="tutors-grid" id="tutorsGrid">
        @foreach($tutors as $tutor)
            <div class="tutor-card">
                <div class="tutor-avatar">
                    {{ strtoupper(substr($tutor->name, 0, 2)) }}
                </div>
                <div class="tutor-name">{{ $tutor->name }}</div>
                <div class="tutor-subject">
                    {{ $tutor->tutorProfile?->subject ?? 'General Tutoring' }}
                </div>
                <div class="tutor-bio">
                    {{ $tutor->tutorProfile?->bio ?? 'Experienced tutor ready to help you achieve your learning goals.' }}
                </div>
                <div class="tutor-meta">
                    <div class="tutor-rating">
                        <i class="bi bi-star-fill"></i> 4.9
                    </div>
                    <div class="tutor-rate">
                        <span>${{ number_format($tutor->tutorProfile?->hourly_rate ?? 20) }}</span>/hr
                    </div>
                </div>
                <a href="{{ route('student.book', $tutor->id) }}" class="btn-book">
                    <i class="bi bi-calendar-plus"></i> Book a Lesson
                </a>
            </div>
        @endforeach
    </div>

    <div class="pagination-wrapper">
        {{ $tutors->links() }}
    </div>
@else
    <div class="empty-state">
        <i class="bi bi-people"></i>
        <p>No tutors available yet.</p>
    </div>
@endif


</div>

<script>
    // Live search filter
    document.getElementById('searchInput').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.tutor-card').forEach(card => {
            const name = card.querySelector('.tutor-name').textContent.toLowerCase();
            const subject = card.querySelector('.tutor-subject').textContent.toLowerCase();
            card.style.display = (name.includes(query) || subject.includes(query)) ? 'block' : 'none';
        });
    });
</script>

@endsection