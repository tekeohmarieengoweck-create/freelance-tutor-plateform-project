
<?php $__env->startSection('title', 'Tutor Dashboard'); ?>

<?php $__env->startSection('content'); ?>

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
    body { font-family: 'DM Sans', sans-serif; background: var(--gray-50); color: var(--gray-800); min-height: 100vh; }

    .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--purple-deep); display: flex; flex-direction: column; z-index: 200; overflow: hidden; }
    .sidebar::before { content: ''; position: absolute; top: -60px; right: -60px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(124,58,237,0.35) 0%, transparent 70%); pointer-events: none; }
    .sidebar::after { content: ''; position: absolute; bottom: 60px; left: -40px; width: 160px; height: 160px; background: radial-gradient(circle, rgba(167,139,250,0.15) 0%, transparent 70%); pointer-events: none; }
    .sidebar-logo { padding: 24px 24px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; flex-shrink: 0; }
    .logo-text { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; font-weight: 700; color: white; letter-spacing: 0.01em; }
    .logo-sub { font-size: 0.65rem; color: var(--purple-accent); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; display: block; margin-top: -2px; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 0 10px; margin-bottom: 6px; margin-top: 18px; }
    .nav-section-label:first-child { margin-top: 0; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: var(--radius-sm); color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
    .nav-item.active { background: linear-gradient(135deg, var(--purple-primary), #6d28d9); color: white; box-shadow: 0 4px 14px rgba(124,58,237,0.4); }
    .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }
    .nav-badge { margin-left: auto; background: var(--gold); color: var(--purple-deep); font-size: 0.65rem; font-weight: 700; padding: 1px 7px; border-radius: 20px; }
    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(255,255,255,0.07); }
    .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.05); }
    .sidebar-user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 600; flex-shrink: 0; }
    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: white; line-height: 1.2; }
    .sidebar-user-role { font-size: 0.68rem; color: var(--purple-accent); }

    .top-nav { position: fixed; top: 0; left: 0; right: 0; height: var(--topnav-h); background: var(--white); border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 28px 0 calc(var(--sidebar-w) + 28px); z-index: 100; box-shadow: var(--shadow-sm); }
    .top-nav-greeting { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-weight: 600; color: var(--purple-deep); }
    .top-nav-date { font-size: 0.75rem; color: var(--gray-400); margin-top: 1px; }
    .top-nav-right { display: flex; align-items: center; gap: 14px; position: relative; }
    .nav-icon-btn { width: 38px; height: 38px; border-radius: 50%; border: none; background: var(--gray-100); color: var(--gray-600); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1rem; transition: all 0.2s; position: relative; }
    .nav-icon-btn:hover { background: var(--purple-pale); color: var(--purple-primary); }
    .notif-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; background: var(--gold); border-radius: 50%; border: 2px solid white; }
    .nav-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; cursor: pointer; border: 2px solid var(--purple-pale); transition: box-shadow 0.2s; }
    .nav-avatar:hover { box-shadow: 0 0 0 3px var(--purple-accent); }

    /* NOTIFICATION DROPDOWN */
    .notif-dropdown {
        position: absolute; top: 50px; right: 0;
        width: 360px; max-height: 440px; overflow-y: auto;
        background: white; border-radius: var(--radius); border: 1px solid var(--gray-200);
        box-shadow: 0 12px 32px rgba(0,0,0,0.15);
        z-index: 300; display: none;
    }
    .notif-dropdown.open { display: block; }
    .notif-dropdown-header { padding: 16px 18px; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; justify-content: space-between; }
    .notif-dropdown-title { font-family: 'Cormorant Garamond', serif; font-size: 1.05rem; font-weight: 700; color: var(--purple-deep); }
    .notif-mark-all { font-size: 0.72rem; color: var(--purple-primary); font-weight: 600; cursor: pointer; background: none; border: none; }
    .notif-item { display: flex; gap: 12px; padding: 14px 18px; border-bottom: 1px solid var(--gray-100); text-decoration: none; color: inherit; transition: background 0.15s; }
    .notif-item:hover { background: var(--gray-50); }
    .notif-item.unread { background: var(--purple-pale); }
    .notif-icon { width: 36px; height: 36px; border-radius: 50%; background: var(--purple-pale); color: var(--purple-primary); display: flex; align-items: center; justify-content: center; font-size: 0.95rem; flex-shrink: 0; }
    .notif-item.unread .notif-icon { background: var(--purple-primary); color: white; }
    .notif-content { flex: 1; min-width: 0; }
    .notif-title { font-size: 0.84rem; font-weight: 700; color: var(--gray-800); }
    .notif-message { font-size: 0.78rem; color: var(--gray-600); margin-top: 2px; line-height: 1.4; }
    .notif-time { font-size: 0.7rem; color: var(--gray-400); margin-top: 4px; }
    .notif-empty { padding: 40px 20px; text-align: center; color: var(--gray-400); font-size: 0.85rem; }
    .notif-loading { padding: 30px; text-align: center; color: var(--gray-400); font-size: 0.85rem; }

    .main-content { margin-left: var(--sidebar-w); margin-top: var(--topnav-h); padding: 32px 32px 48px; }

    .hero-banner { background: linear-gradient(135deg, var(--purple-deep) 0%, var(--purple-mid) 55%, var(--purple-primary) 100%); border-radius: var(--radius); padding: 36px 40px; margin-bottom: 28px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; box-shadow: var(--shadow-lg); }
    .hero-banner::before { content: ''; position: absolute; top: -80px; right: 120px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(196,181,253,0.15) 0%, transparent 70%); pointer-events: none; }
    .hero-banner::after { content: ''; position: absolute; bottom: -50px; right: -50px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(124,58,237,0.4) 0%, transparent 70%); pointer-events: none; }
    .hero-text h1 { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: white; line-height: 1.2; margin-bottom: 8px; }
    .hero-text p { font-size: 0.9rem; color: rgba(255,255,255,0.65); max-width: 380px; }
    .hero-actions { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
    .hero-cta { display: inline-flex; align-items: center; gap: 8px; background: white; color: var(--purple-primary); padding: 10px 22px; border-radius: 50px; font-weight: 600; font-size: 0.875rem; text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.15); }
    .hero-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); color: var(--purple-mid); }
    .hero-cta-outline { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.1); color: white; padding: 10px 22px; border-radius: 50px; font-weight: 600; font-size: 0.875rem; text-decoration: none; border: 1px solid rgba(255,255,255,0.2); transition: all 0.2s; backdrop-filter: blur(10px); }
    .hero-cta-outline:hover { background: rgba(255,255,255,0.18); color: white; transform: translateY(-2px); }
    .hero-illustration { width: 160px; height: 120px; background: rgba(255,255,255,0.08); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; font-size: 4rem; border: 1px solid rgba(255,255,255,0.12); backdrop-filter: blur(10px); position: relative; z-index: 1; flex-shrink: 0; }

    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 28px; }
    .stat-card { background: white; border-radius: var(--radius); padding: 22px 24px; border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); transition: all 0.25s; position: relative; overflow: hidden; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: var(--purple-accent); }
    .stat-card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--purple-primary), var(--purple-light)); opacity: 0; transition: opacity 0.25s; }
    .stat-card:hover::after { opacity: 1; }
    .stat-icon { width: 44px; height: 44px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; margin-bottom: 14px; }
    .stat-icon.purple { background: var(--purple-pale); color: var(--purple-primary); }
    .stat-icon.gold { background: #fffbeb; color: var(--gold); }
    .stat-icon.green { background: #f0fdf4; color: #16a34a; }
    .stat-icon.rose { background: #fff1f2; color: #e11d48; }
    .stat-value { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 700; color: var(--purple-deep); line-height: 1; margin-bottom: 4px; }
    .stat-label { font-size: 0.78rem; color: var(--gray-400); font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }

    .bottom-grid { display: grid; grid-template-columns: 1fr 360px; gap: 22px; }
    .card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); overflow: hidden; }
    .card-header { padding: 20px 24px 16px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--gray-100); }
    .card-title { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-weight: 600; color: var(--purple-deep); }
    .card-link { font-size: 0.78rem; color: var(--purple-primary); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 4px; transition: gap 0.2s; }
    .card-link:hover { gap: 8px; }
    .card-body { padding: 8px 0; }

    .lesson-item { display: flex; align-items: center; gap: 14px; padding: 14px 24px; transition: background 0.15s; cursor: pointer; }
    .lesson-item:hover { background: var(--gray-50); }
    .lesson-avatar { width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem; font-weight: 600; flex-shrink: 0; }
    .lesson-info { flex: 1; min-width: 0; }
    .lesson-title { font-size: 0.875rem; font-weight: 600; color: var(--gray-800); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lesson-meta { font-size: 0.75rem; color: var(--gray-400); margin-top: 2px; }
    .lesson-badge { font-size: 0.7rem; font-weight: 600; padding: 3px 10px; border-radius: 20px; flex-shrink: 0; }
    .badge-upcoming { background: var(--purple-pale); color: var(--purple-primary); }
    .badge-pending { background: #fffbeb; color: var(--gold); }
    .badge-completed { background: #f0fdf4; color: #16a34a; }
    .empty-state { padding: 40px 24px; text-align: center; color: var(--gray-400); }
    .empty-state i { font-size: 2.5rem; margin-bottom: 10px; opacity: 0.4; display: block; }
    .empty-state p { font-size: 0.875rem; }

    .request-item { display: flex; align-items: center; gap: 12px; padding: 14px 20px; transition: background 0.15s; border-bottom: 1px solid var(--gray-100); }
    .request-item:last-child { border-bottom: none; }
    .request-item:hover { background: var(--gray-50); }
    .request-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #0f0a1e, #2d1b69); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 600; flex-shrink: 0; }
    .request-name { font-size: 0.875rem; font-weight: 600; color: var(--gray-800); }
    .request-time { font-size: 0.72rem; color: var(--gray-400); margin-top: 1px; }
    .request-actions { margin-left: auto; display: flex; gap: 6px; flex-shrink: 0; }
    .btn-accept { background: var(--purple-primary); color: white; border: none; padding: 5px 12px; border-radius: 7px; font-size: 0.72rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .btn-accept:hover { background: var(--purple-mid); transform: translateY(-1px); }
    .btn-decline { background: var(--gray-100); color: var(--gray-600); border: none; padding: 5px 12px; border-radius: 7px; font-size: 0.72rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .btn-decline:hover { background: #fee2e2; color: #e11d48; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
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
        <a href="<?php echo e(route('tutor.dashboard')); ?>" class="nav-item active">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>
        <a href="<?php echo e(route('tutor.lessons')); ?>" class="nav-item">
            <i class="bi bi-calendar3"></i> My Lessons
            <?php if(isset($upcomingLessons) && count($upcomingLessons) > 0): ?>
                <span class="nav-badge"><?php echo e(count($upcomingLessons)); ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo e(route('tutor.students')); ?>" class="nav-item">
            <i class="bi bi-people-fill"></i> My Students
        </a>
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-item">
            <i class="bi bi-chat-dots-fill"></i> Messages
            <?php if(isset($unreadMessages) && $unreadMessages > 0): ?>
                <span class="nav-badge"><?php echo e($unreadMessages); ?></span>
            <?php endif; ?>
        </a>
        <a href="#" class="nav-item">
            <i class="bi bi-hourglass-split"></i> Requests
            <?php if(isset($pendingRequests) && $pendingRequests > 0): ?>
                <span class="nav-badge"><?php echo e($pendingRequests); ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label">Finance</div>
        <a href="<?php echo e(route('tutor.earnings')); ?>" class="nav-item">
            <i class="bi bi-wallet2"></i> Earnings
        </a>

        <div class="nav-section-label">Account</div>
        <a href="<?php echo e(route('tutor.profile.edit')); ?>" class="nav-item">
            <i class="bi bi-person-fill"></i> Profile
        </a>
        <a href="#" class="nav-item">
            <i class="bi bi-gear-fill"></i> Settings
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

            </div>
            <div>
                <div class="sidebar-user-name"><?php echo e(auth()->user()->name); ?></div>
                <div class="sidebar-user-role">Tutor</div>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin-top:10px;">
            <?php echo csrf_field(); ?>
            <button type="submit" style="width:100%;padding:10px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:10px;color:#94a3b8;font-size:0.85rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<!-- TOP NAV -->
<div class="top-nav">
    <div>
        <div class="top-nav-greeting">Good <?php echo e(now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening')); ?>, <?php echo e(explode(' ', auth()->user()->name)[0]); ?> ✨</div>
        <div class="top-nav-date"><?php echo e(now()->format('l, F j, Y')); ?></div>
    </div>
    <div class="top-nav-right">
        <button class="nav-icon-btn" id="bellBtn" type="button">
            <i class="bi bi-bell-fill"></i>
            <span class="notif-dot" id="notifDot" style="display:none;"></span>
        </button>

        <div class="notif-dropdown" id="notifDropdown">
            <div class="notif-dropdown-header">
                <span class="notif-dropdown-title">Notifications</span>
                <button class="notif-mark-all" id="markAllReadBtn">Mark all read</button>
            </div>
            <div id="notifList">
                <div class="notif-loading">Loading...</div>
            </div>
        </div>

        <button class="nav-icon-btn">
            <i class="bi bi-search"></i>
        </button>
        <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <?php if(session('success')): ?>
        <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:10px;padding:14px 18px;font-size:0.875rem;color:#16a34a;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
            <i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Hero Banner -->
    <div class="hero-banner">
        <div class="hero-text">
            <h1>Welcome back,<br><?php echo e(explode(' ', auth()->user()->name)[0]); ?>!</h1>
            <p>You have <?php echo e($pendingRequests ?? 0); ?> pending requests and <?php echo e(isset($upcomingLessons) ? count($upcomingLessons) : 0); ?> upcoming lessons today.</p>
            <div class="hero-actions">
                <a href="<?php echo e(route('tutor.lessons')); ?>" class="hero-cta">
                    <i class="bi bi-calendar-plus"></i> Manage Schedule
                </a>
                <a href="<?php echo e(route('tutor.students')); ?>" class="hero-cta-outline">
                    <i class="bi bi-people"></i> View Students
                </a>
                <a href="<?php echo e(route('tutor.profile.edit')); ?>" class="hero-cta-outline">
                    <i class="bi bi-person-fill"></i> Edit My Profile
                </a>
            </div>
        </div>
        <div class="hero-illustration">🎓</div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-book-fill"></i></div>
            <div class="stat-value"><?php echo e($totalLessons ?? 0); ?></div>
            <div class="stat-label">Total Lessons</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-value"><?php echo e($completedLessons ?? 0); ?></div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="bi bi-wallet2"></i></div>
            <div class="stat-value">XAF <?php echo e(number_format($totalEarnings ?? 0)); ?></div>
            <div class="stat-label">Total Earnings</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon rose"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value"><?php echo e($pendingRequests ?? 0); ?></div>
            <div class="stat-label">Pending Requests</div>
        </div>
    </div>

    <!-- Bottom Grid -->
    <div class="bottom-grid">

        <!-- Upcoming Lessons -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Upcoming Lessons</span>
                <a href="<?php echo e(route('tutor.lessons')); ?>" class="card-link">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $upcomingLessons ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="lesson-item">
                        <div class="lesson-avatar">
                            <?php echo e(strtoupper(substr($lesson->student->name ?? 'S', 0, 2))); ?>

                        </div>
                        <div class="lesson-info">
                            <div class="lesson-title"><?php echo e($lesson->student->name ?? 'Student'); ?></div>
                            <div class="lesson-meta">
                                <i class="bi bi-clock"></i>
                                <?php echo e(\Carbon\Carbon::parse($lesson->scheduled_at)->format('M j · g:i A')); ?>

                            </div>
                        </div>
                        <span class="lesson-badge badge-upcoming">Upcoming</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <p>No upcoming lessons scheduled.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Pending Requests</span>
                <?php if(isset($pendingRequests) && $pendingRequests > 0): ?>
                    <span class="lesson-badge badge-pending"><?php echo e($pendingRequests); ?> new</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $pendingLessonList ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="request-item">
                        <div class="request-avatar">
                            <?php echo e(strtoupper(substr($lesson->student->name ?? 'S', 0, 2))); ?>

                        </div>
                        <div>
                            <div class="request-name"><?php echo e($lesson->student->name ?? 'Student'); ?></div>
                            <div class="request-time">
                                <?php echo e(\Carbon\Carbon::parse($lesson->scheduled_at)->format('M j · g:i A')); ?>

                            </div>
                        </div>
                        <div class="request-actions">
                            <form method="POST" action="<?php echo e(route('tutor.lesson.accept', $lesson->id)); ?>" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-accept">Accept</button>
                            </form>
                            <form method="POST" action="<?php echo e(route('tutor.lesson.decline', $lesson->id)); ?>" style="display:inline;" onsubmit="return confirm('Decline this lesson request?');">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-decline">Decline</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>No pending requests.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
    const bellBtn = document.getElementById('bellBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifList = document.getElementById('notifList');
    const notifDot = document.getElementById('notifDot');
    const markAllReadBtn = document.getElementById('markAllReadBtn');

    function timeAgoIcon(icon) {
        return icon || 'bi-bell-fill';
    }

    function loadNotifications() {
        fetch('<?php echo e(route('notifications.index')); ?>')
            .then(res => res.json())
            .then(data => {
                notifDot.style.display = data.unread_count > 0 ? 'block' : 'none';

                if (data.notifications.length === 0) {
                    notifList.innerHTML = '<div class="notif-empty"><i class="bi bi-bell-slash" style="font-size:1.8rem;display:block;margin-bottom:8px;opacity:0.4;"></i>No notifications yet</div>';
                    return;
                }

                notifList.innerHTML = data.notifications.map(n => `
                    <a href="/notifications/${n.id}/read" class="notif-item ${n.read ? '' : 'unread'}">
                        <div class="notif-icon"><i class="bi ${timeAgoIcon(n.icon)}"></i></div>
                        <div class="notif-content">
                            <div class="notif-title">${n.title}</div>
                            <div class="notif-message">${n.message}</div>
                            <div class="notif-time">${n.created_at}</div>
                        </div>
                    </a>
                `).join('');
            })
            .catch(err => {
                notifList.innerHTML = '<div class="notif-empty">Could not load notifications.</div>';
            });
    }

    bellBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        notifDropdown.classList.toggle('open');
        if (notifDropdown.classList.contains('open')) {
            loadNotifications();
        }
    });

    markAllReadBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        fetch('<?php echo e(route('notifications.markAllRead')); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Content-Type': 'application/json',
            }
        }).then(() => loadNotifications());
    });

    document.addEventListener('click', function(e) {
        if (!notifDropdown.contains(e.target) && e.target !== bellBtn) {
            notifDropdown.classList.remove('open');
        }
    });

    // Check for unread notifications on page load (just the dot, not full list)
    fetch('<?php echo e(route('notifications.index')); ?>')
        .then(res => res.json())
        .then(data => {
            notifDot.style.display = data.unread_count > 0 ? 'block' : 'none';
        });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/dashboard/tutor.blade.php ENDPATH**/ ?>