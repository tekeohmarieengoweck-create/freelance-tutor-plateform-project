@extends('layouts.app')
@section('title', 'Manage Tutors')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');
    :root {
        --dark-900: #080808; --dark-800: #111111; --dark-700: #1a1a1a;
        --dark-600: #242424; --dark-500: #2e2e2e;
        --gold: #c9942a; --gold-light: #e8b84b; --gold-pale: #fdf6e3;
        --gold-dim: rgba(201,148,42,0.12); --white: #ffffff;
        --gray-400: #a3a3a3; --gray-600: #737373;
        --green: #16a34a; --blue: #2563eb;
        --sidebar-w: 260px; --topnav-h: 68px;
        --shadow-gold: 0 4px 20px rgba(201,148,42,0.15);
        --radius: 16px; --radius-sm: 10px;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--dark-800); color: var(--white); min-height: 100vh; }
    .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--dark-900); display: flex; flex-direction: column; z-index: 200; border-right: 1px solid rgba(201,148,42,0.15); overflow: hidden; }
    .sidebar-logo { padding: 24px 24px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(201,148,42,0.12); }
    .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--gold), var(--gold-light)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--dark-900); font-size: 1rem; flex-shrink: 0; }
    .logo-text { font-family: 'Cinzel', serif; font-size: 1rem; font-weight: 700; color: var(--gold-light); letter-spacing: 0.05em; }
    .logo-sub { font-size: 0.62rem; color: var(--gray-400); font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase; display: block; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: 0.62rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(201,148,42,0.4); padding: 0 10px; margin-bottom: 6px; margin-top: 18px; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: var(--radius-sm); color: var(--gray-400); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
    .nav-item:hover { background: var(--dark-600); color: var(--gold-light); }
    .nav-item.active { background: var(--gold-dim); color: var(--gold-light); border: 1px solid rgba(201,148,42,0.2); }
    .nav-item i { width: 18px; text-align: center; }
    .nav-badge { margin-left: auto; background: var(--gold); color: var(--dark-900); font-size: 0.65rem; font-weight: 700; padding: 1px 7px; border-radius: 20px; }
    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(201,148,42,0.12); }
    .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); background: var(--dark-700); border: 1px solid rgba(201,148,42,0.1); }
    .sidebar-user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--gold), var(--gold-light)); display: flex; align-items: center; justify-content: center; color: var(--dark-900); font-size: 0.8rem; font-weight: 700; }
    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: var(--white); }
    .sidebar-user-role { font-size: 0.68rem; color: var(--gold); }
    .top-nav { position: fixed; top: 0; left: 0; right: 0; height: var(--topnav-h); background: var(--dark-900); border-bottom: 1px solid rgba(201,148,42,0.12); display: flex; align-items: center; justify-content: space-between; padding: 0 28px 0 calc(var(--sidebar-w) + 28px); z-index: 100; }
    .top-nav-title { font-family: 'Cinzel', serif; font-size: 1rem; font-weight: 600; color: var(--gold-light); }
    .top-nav-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 2px; }
    .nav-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--gold), var(--gold-light)); color: var(--dark-900); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; }
    .main-content { margin-left: var(--sidebar-w); margin-top: var(--topnav-h); padding: 32px; }
    .filters { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
    .filter-btn { padding: 8px 16px; border-radius: 20px; border: 1px solid rgba(201,148,42,0.2); background: var(--dark-700); font-size: 0.8rem; font-weight: 600; color: var(--gray-400); cursor: pointer; text-decoration: none; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
    .filter-btn.active, .filter-btn:hover { background: var(--gold-dim); color: var(--gold-light); border-color: rgba(201,148,42,0.4); }
    .filter-count { background: rgba(255,255,255,0.1); padding: 1px 7px; border-radius: 20px; font-size: 0.68rem; }
    .filter-btn.active .filter-count { background: rgba(201,148,42,0.3); }

    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: var(--dark-700); border-radius: var(--radius); padding: 20px 24px; border: 1px solid rgba(255,255,255,0.06); }
    .stat-value { font-family: 'Cinzel', serif; font-size: 1.6rem; font-weight: 700; color: var(--gold-light); }
    .stat-label { font-size: 0.75rem; color: var(--gray-600); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 4px; }

    .tutors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 18px; }
    .tutor-card { background: var(--dark-700); border-radius: var(--radius); border: 1px solid rgba(255,255,255,0.06); padding: 22px; transition: all 0.2s; }
    .tutor-card:hover { border-color: rgba(201,148,42,0.3); }
    .tutor-card-header { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
    .tutor-photo { width: 52px; height: 52px; border-radius: 50%; object-fit: cover; flex-shrink: 0; }
    .tutor-photo-placeholder { width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg, var(--gold), var(--gold-light)); display: flex; align-items: center; justify-content: center; color: var(--dark-900); font-weight: 700; font-size: 1.05rem; flex-shrink: 0; }
    .tutor-name { font-size: 0.98rem; font-weight: 700; color: var(--white); }
    .tutor-email { font-size: 0.75rem; color: var(--gray-600); margin-top: 2px; }

    .tutor-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; margin-left: auto; flex-shrink: 0; }
    .badge-pending { background: rgba(234,179,8,0.12); color: #fbbf24; }
    .badge-approved { background: rgba(22,163,74,0.12); color: #4ade80; }
    .badge-rejected { background: rgba(220,38,38,0.12); color: #f87171; }
    .badge-none { background: rgba(255,255,255,0.06); color: var(--gray-600); }

    .tutor-info-row { display: flex; gap: 16px; margin-bottom: 14px; flex-wrap: wrap; }
    .tutor-info-item { font-size: 0.78rem; color: var(--gray-400); display: flex; align-items: center; gap: 6px; }
    .tutor-info-item i { color: var(--gold); }

    .tutor-subjects { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
    .subject-tag { padding: 3px 10px; background: rgba(255,255,255,0.05); color: var(--gray-400); border-radius: 20px; font-size: 0.72rem; }

    .tutor-links { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
    .tutor-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; font-size: 0.75rem; color: var(--gray-400); text-decoration: none; transition: all 0.2s; }
    .tutor-link:hover { border-color: rgba(201,148,42,0.3); color: var(--gold-light); }

    .tutor-actions { display: flex; gap: 8px; }
    .btn-approve { flex: 1; background: linear-gradient(135deg, #16a34a, #22c55e); color: white; border: none; padding: 9px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 6px; }
    .btn-approve:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(22,163,74,0.3); }
    .btn-reject { flex: 1; background: var(--dark-600); color: #f87171; border: 1px solid rgba(220,38,38,0.2); padding: 9px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 6px; }
    .btn-reject:hover { background: rgba(220,38,38,0.1); }

    .status-note { font-size: 0.78rem; color: var(--gray-600); text-align: center; padding: 9px; background: var(--dark-600); border-radius: 8px; }

    .alert-success { background: rgba(22,163,74,0.12); border: 1px solid rgba(22,163,74,0.2); border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #4ade80; margin-bottom: 20px; }
    .alert-error { background: rgba(220,38,38,0.12); border: 1px solid rgba(220,38,38,0.2); border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #f87171; margin-bottom: 20px; }
    .empty-state { padding: 60px 24px; text-align: center; color: var(--gray-600); grid-column: 1/-1; }
    .empty-state i { font-size: 3rem; margin-bottom: 16px; display: block; opacity: 0.3; }
</style>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="bi bi-shield-fill"></i></div>
        <div>
            <div class="logo-text">LearnHub</div>
            <span class="logo-sub">Admin Control</span>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="#" class="nav-item"><i class="bi bi-people-fill"></i> Users</a>
        <a href="{{ route('admin.tutors') }}" class="nav-item active">
            <i class="bi bi-mortarboard-fill"></i> Tutors
            @if($pendingCount > 0)
                <span class="nav-badge">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="#" class="nav-item"><i class="bi bi-person-fill"></i> Students</a>
        <div class="nav-section-label">Management</div>
        <a href="#" class="nav-item"><i class="bi bi-calendar3"></i> Lessons</a>
        <a href="{{ route('admin.payments') }}" class="nav-item"><i class="bi bi-currency-dollar"></i> Payments</a>
        <a href="#" class="nav-item"><i class="bi bi-bar-chart-fill"></i> Reports</a>
        <div class="nav-section-label">System</div>
        <a href="#" class="nav-item"><i class="bi bi-gear-fill"></i> Settings</a>
        <a href="{{ route('profile.edit') }}" class="nav-item"><i class="bi bi-person-fill"></i> Profile</a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
            @csrf
            <button type="submit" style="width:100%;padding:10px;background:rgba(201,148,42,0.05);border:1px solid rgba(201,148,42,0.1);border-radius:10px;color:#737373;font-size:0.85rem;font-weight:600;cursor:pointer;">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<!-- TOP NAV -->
<div class="top-nav">
    <div>
        <div class="top-nav-title">Tutor Management</div>
        <div class="top-nav-sub">Review and approve tutor profiles before they go live</div>
    </div>
    <div class="nav-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
</div>

<!-- MAIN -->
<div class="main-content">

    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-value">{{ $pendingCount }}</div>
            <div class="stat-label">Pending Review</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $approvedCount }}</div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $rejectedCount }}</div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters">
        <a href="?status=all" class="filter-btn {{ request('status', 'all') === 'all' ? 'active' : '' }}">All</a>
        <a href="?status=pending" class="filter-btn {{ request('status') === 'pending' ? 'active' : '' }}">
            Pending <span class="filter-count">{{ $pendingCount }}</span>
        </a>
        <a href="?status=approved" class="filter-btn {{ request('status') === 'approved' ? 'active' : '' }}">Approved</a>
        <a href="?status=rejected" class="filter-btn {{ request('status') === 'rejected' ? 'active' : '' }}">Rejected</a>
    </div>

    <!-- Tutors Grid -->
    <div class="tutors-grid">
        @forelse($tutors as $tutor)
            @php $profile = $tutor->tutorProfile; @endphp
            <div class="tutor-card">
                <div class="tutor-card-header">
                    @if($profile?->profile_photo)
                        <img src="{{ Storage::url($profile->profile_photo) }}" class="tutor-photo">
                    @else
                        <div class="tutor-photo-placeholder">{{ strtoupper(substr($tutor->name, 0, 2)) }}</div>
                    @endif
                    <div>
                        <div class="tutor-name">{{ $profile?->full_name ?? $tutor->name }}</div>
                        <div class="tutor-email">{{ $tutor->email }}</div>
                    </div>
                    <span class="tutor-badge badge-{{ $profile?->status ?? 'none' }}">
                        {{ $profile ? ucfirst($profile->status) : 'No Profile' }}
                    </span>
                </div>

                @if($profile)
                    <div class="tutor-info-row">
                        @if($profile->city || $profile->country)
                            <div class="tutor-info-item">
                                <i class="bi bi-geo-alt-fill"></i> {{ $profile->city }}{{ $profile->city && $profile->country ? ', ' : '' }}{{ $profile->country }}
                            </div>
                        @endif
                        @if($profile->experience_years)
                            <div class="tutor-info-item"><i class="bi bi-briefcase-fill"></i> {{ $profile->experience_years }}yr exp</div>
                        @endif
                        @if($profile->hourly_rate)
                            <div class="tutor-info-item"><i class="bi bi-cash"></i> XAF {{ number_format($profile->hourly_rate * 600) }}/hr</div>
                        @endif
                    </div>

                    @if($profile->subjects && count($profile->subjects) > 0)
                        <div class="tutor-subjects">
                            @foreach(array_slice($profile->subjects, 0, 4) as $subject)
                                <span class="subject-tag">{{ $subject }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="tutor-links">
                        @if($profile->cv_file)
                            <a href="{{ Storage::url($profile->cv_file) }}" target="_blank" class="tutor-link">
                                <i class="bi bi-file-earmark-pdf-fill"></i> CV
                            </a>
                        @endif
                        @if($profile->certifications && count($profile->certifications) > 0)
                            <a href="{{ Storage::url($profile->certifications[0]) }}" target="_blank" class="tutor-link">
                                <i class="bi bi-patch-check-fill"></i> {{ count($profile->certifications) }} Cert(s)
                            </a>
                        @endif
                        @if($profile->linkedin)
                            <a href="{{ $profile->linkedin }}" target="_blank" class="tutor-link">
                                <i class="bi bi-linkedin"></i> LinkedIn
                            </a>
                        @endif
                    </div>

                    @if($profile->status === 'pending')
                        <div class="tutor-actions">
                            <form method="POST" action="{{ route('admin.tutors.approve', $tutor->id) }}" style="flex:1;">
                                @csrf
                                <button type="submit" class="btn-approve" onclick="return confirm('Approve {{ $tutor->name }} as a tutor? They will become visible to students.')">
                                    <i class="bi bi-check-circle-fill"></i> Approve
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.tutors.reject', $tutor->id) }}" style="flex:1;">
                                @csrf
                                <button type="submit" class="btn-reject" onclick="return confirm('Reject {{ $tutor->name }}\'s profile?')">
                                    <i class="bi bi-x-circle-fill"></i> Reject
                                </button>
                            </form>
                        </div>
                    @elseif($profile->status === 'approved')
                        <div class="tutor-actions">
                            <div class="status-note" style="flex:1;color:#4ade80;"><i class="bi bi-check-circle-fill"></i> Approved &amp; Live</div>
                            <form method="POST" action="{{ route('admin.tutors.reject', $tutor->id) }}">
                                @csrf
                                <button type="submit" class="btn-reject" onclick="return confirm('Revoke approval for {{ $tutor->name }}?')">
                                    Revoke
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="tutor-actions">
                            <div class="status-note" style="flex:1;color:#f87171;"><i class="bi bi-x-circle-fill"></i> Rejected</div>
                            <form method="POST" action="{{ route('admin.tutors.approve', $tutor->id) }}">
                                @csrf
                                <button type="submit" class="btn-approve" onclick="return confirm('Approve {{ $tutor->name }} after all?')">
                                    Approve
                                </button>
                            </form>
                        </div>
                    @endif
                @else
                    <div class="status-note">This tutor has not submitted a profile yet.</div>
                @endif
            </div>
        @empty
            <div class="empty-state">
                <i class="bi bi-mortarboard"></i>
                <p>No tutors found.</p>
            </div>
        @endforelse
    </div>

    <div style="margin-top:24px;">
        {{ $tutors->links() }}
    </div>
</div>
@endsection