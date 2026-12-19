
<?php $__env->startSection('title', 'Student Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --blue-deep: #0a1628;
        --blue-mid: #1a3a6b;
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
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
        --shadow-md: 0 4px 16px rgba(30,86,217,0.10);
        --shadow-lg: 0 12px 40px rgba(30,86,217,0.14);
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

    .top-nav-left { display: flex; flex-direction: column; }
    .top-nav-greeting { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; color: var(--blue-deep); line-height: 1.2; }
    .top-nav-date { font-size: 0.75rem; color: var(--gray-400); font-weight: 400; margin-top: 1px; }
    .top-nav-right { display: flex; align-items: center; gap: 16px; position: relative; }

    .nav-icon-btn { width: 38px; height: 38px; border-radius: 50%; border: none; background: var(--gray-100); color: var(--gray-600); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1rem; transition: all 0.2s; position: relative; }
    .nav-icon-btn:hover { background: var(--blue-pale); color: var(--blue-primary); }
    .notif-dot { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; background: var(--gold); border-radius: 50%; border: 2px solid white; }

    .nav-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; cursor: pointer; border: 2px solid var(--blue-pale); transition: box-shadow 0.2s; }
    .nav-avatar:hover { box-shadow: 0 0 0 3px var(--blue-accent); }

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
    .notif-dropdown-title { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 700; color: var(--blue-deep); }
    .notif-mark-all { font-size: 0.72rem; color: var(--blue-primary); font-weight: 600; cursor: pointer; background: none; border: none; }
    .notif-item { display: flex; gap: 12px; padding: 14px 18px; border-bottom: 1px solid var(--gray-100); text-decoration: none; color: inherit; transition: background 0.15s; }
    .notif-item:hover { background: var(--gray-50); }
    .notif-item.unread { background: var(--blue-pale); }
    .notif-icon { width: 36px; height: 36px; border-radius: 50%; background: var(--blue-pale); color: var(--blue-primary); display: flex; align-items: center; justify-content: center; font-size: 0.95rem; flex-shrink: 0; }
    .notif-item.unread .notif-icon { background: var(--blue-primary); color: white; }
    .notif-content { flex: 1; min-width: 0; }
    .notif-title { font-size: 0.84rem; font-weight: 700; color: var(--gray-800); }
    .notif-message { font-size: 0.78rem; color: var(--gray-600); margin-top: 2px; line-height: 1.4; }
    .notif-time { font-size: 0.7rem; color: var(--gray-400); margin-top: 4px; }
    .notif-empty { padding: 40px 20px; text-align: center; color: var(--gray-400); font-size: 0.85rem; }
    .notif-loading { padding: 30px; text-align: center; color: var(--gray-400); font-size: 0.85rem; }

    .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--blue-deep); display: flex; flex-direction: column; z-index: 200; overflow: hidden; }
    .sidebar::before { content: ''; position: absolute; top: -80px; right: -80px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(30,86,217,0.35) 0%, transparent 70%); pointer-events: none; }
    .sidebar-logo { padding: 24px 24px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; flex-shrink: 0; }
    .logo-text { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: white; letter-spacing: 0.01em; }
    .logo-sub { font-size: 0.65rem; color: var(--blue-accent); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; display: block; margin-top: -2px; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 0 10px; margin-bottom: 6px; margin-top: 18px; }
    .nav-section-label:first-child { margin-top: 0; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: var(--radius-sm); color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; position: relative; }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
    .nav-item.active { background: linear-gradient(135deg, var(--blue-primary), #2563eb); color: white; box-shadow: 0 4px 14px rgba(30,86,217,0.4); }
    .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }
    .nav-badge { margin-left: auto; background: var(--gold); color: var(--blue-deep); font-size: 0.65rem; font-weight: 700; padding: 1px 7px; border-radius: 20px; }
    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(255,255,255,0.07); }
    .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.05); }
    .sidebar-user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 600; flex-shrink: 0; }
    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: white; line-height: 1.2; }
    .sidebar-user-role { font-size: 0.68rem; color: var(--blue-accent); font-weight: 400; }

    .main-content { margin-left: var(--sidebar-w); margin-top: var(--topnav-h); padding: 32px 32px 48px; min-height: calc(100vh - var(--topnav-h)); }

    .hero-banner { background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-mid) 50%, var(--blue-primary) 100%); border-radius: var(--radius); padding: 36px 40px; margin-bottom: 28px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; box-shadow: var(--shadow-lg); }
    .hero-banner::before { content: ''; position: absolute; top: -60px; right: 100px; width: 280px; height: 280px; background: radial-gradient(circle, rgba(96,165,250,0.2) 0%, transparent 70%); pointer-events: none; }
    .hero-banner::after { content: ''; position: absolute; bottom: -40px; right: -40px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(30,86,217,0.4) 0%, transparent 70%); pointer-events: none; }
    .hero-text h1 { font-family: 'Playfair Display', serif; font-size: 1.85rem; font-weight: 700; color: white; line-height: 1.25; margin-bottom: 8px; }
    .hero-text p { font-size: 0.9rem; color: rgba(255,255,255,0.65); font-weight: 400; max-width: 380px; }
    .hero-cta { display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; background: white; color: var(--blue-primary); padding: 10px 22px; border-radius: 50px; font-weight: 600; font-size: 0.875rem; text-decoration: none; transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.15); }
    .hero-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); color: var(--blue-mid); }
    .hero-image { position: relative; z-index: 1; flex-shrink: 0; }
    .hero-illustration { width: 160px; height: 120px; background: rgba(255,255,255,0.08); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; font-size: 4rem; border: 1px solid rgba(255,255,255,0.12); backdrop-filter: blur(10px); }

    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 28px; }
    .stat-card { background: white; border-radius: var(--radius); padding: 22px 24px; border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); transition: all 0.25s; position: relative; overflow: hidden; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: var(--blue-accent); }
    .stat-card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--blue-primary), var(--blue-accent)); opacity: 0; transition: opacity 0.25s; }
    .stat-card:hover::after { opacity: 1; }
    .stat-icon { width: 44px; height: 44px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; margin-bottom: 14px; }
    .stat-icon.blue { background: var(--blue-pale); color: var(--blue-primary); }
    .stat-icon.gold { background: #fffbeb; color: var(--gold); }
    .stat-icon.green { background: #f0fdf4; color: #16a34a; }
    .stat-icon.purple { background: #faf5ff; color: #9333ea; }
    .stat-value { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--blue-deep); line-height: 1; margin-bottom: 4px; }
    .stat-label { font-size: 0.78rem; color: var(--gray-400); font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }

    .bottom-grid { display: grid; grid-template-columns: 1fr 380px; gap: 22px; }
    .card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); overflow: hidden; }
    .card-header { padding: 20px 24px 16px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--gray-100); }
    .card-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 600; color: var(--blue-deep); }
    .card-link { font-size: 0.78rem; color: var(--blue-primary); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 4px; transition: gap 0.2s; }
    .card-link:hover { gap: 8px; }
    .card-body { padding: 8px 0; }

    .lesson-item { display: flex; align-items: center; gap: 14px; padding: 14px 24px; transition: background 0.15s; cursor: pointer; }
    .lesson-item:hover { background: var(--gray-50); }
    .lesson-avatar { width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem; font-weight: 600; flex-shrink: 0; }
    .lesson-info { flex: 1; min-width: 0; }
    .lesson-title { font-size: 0.875rem; font-weight: 600; color: var(--gray-800); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .lesson-meta { font-size: 0.75rem; color: var(--gray-400); margin-top: 2px; }
    .lesson-badge { font-size: 0.7rem; font-weight: 600; padding: 3px 10px; border-radius: 20px; flex-shrink: 0; }
    .badge-upcoming { background: var(--blue-pale); color: var(--blue-primary); }
    .badge-completed { background: #f0fdf4; color: #16a34a; }
    .empty-state { padding: 40px 24px; text-align: center; color: var(--gray-400); }
    .empty-state i { font-size: 2.5rem; margin-bottom: 10px; opacity: 0.4; }
    .empty-state p { font-size: 0.875rem; }

    .tutor-item { display: flex; align-items: center; gap: 12px; padding: 14px 20px; transition: background 0.15s; }
    .tutor-item:hover { background: var(--gray-50); }
    .tutor-avatar { width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #0a1628, #1a3a6b); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem; font-weight: 600; flex-shrink: 0; }
    .tutor-name { font-size: 0.875rem; font-weight: 600; color: var(--gray-800); }
    .tutor-subject { font-size: 0.75rem; color: var(--gray-400); margin-top: 1px; }
    .tutor-rating { margin-left: auto; display: flex; align-items: center; gap: 4px; font-size: 0.78rem; font-weight: 600; color: var(--gold); }
    .btn-book { display: inline-flex; align-items: center; gap: 6px; background: var(--blue-primary); color: white; border: none; padding: 7px 14px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; text-decoration: none; margin-left: 10px; flex-shrink: 0; }
    .btn-book:hover { background: var(--blue-mid); transform: translateY(-1px); color: white; }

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
            <span class="logo-sub">Student Portal</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="<?php echo e(route('student.dashboard')); ?>" class="nav-item active">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>
        <a href="<?php echo e(route('student.lessons')); ?>" class="nav-item">
            <i class="bi bi-calendar3"></i> My Lessons
            <?php if(isset($upcomingLessons) && count($upcomingLessons) > 0): ?>
                <span class="nav-badge"><?php echo e(count($upcomingLessons)); ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo e(route('student.tutors')); ?>" class="nav-item">
            <i class="bi bi-people-fill"></i> Find Tutors
        </a>
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-item">
            <i class="bi bi-chat-dots-fill"></i> Messages
            <?php if(isset($unreadMessages) && $unreadMessages > 0): ?>
                <span class="nav-badge"><?php echo e($unreadMessages); ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label">Account</div>
        <a href="<?php echo e(route('profile.edit')); ?>" class="nav-item">
            <i class="bi bi-person-fill"></i> Profile
        </a>
        <a href="#" class="nav-item">
            <i class="bi bi-gear-fill"></i> Settings
        </a>

        <div class="nav-section-label">Support</div>
        <a href="#" class="nav-item">
            <i class="bi bi-question-circle-fill"></i> Help Center
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

            </div>
            <div>
                <div class="sidebar-user-name"><?php echo e(auth()->user()->name); ?></div>
                <div class="sidebar-user-role">Student</div>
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
    <div class="top-nav-left">
        <span class="top-nav-greeting">Good <?php echo e(now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening')); ?>, <?php echo e(explode(' ', auth()->user()->name)[0]); ?> 👋</span>
        <span class="top-nav-date"><?php echo e(now()->format('l, F j, Y')); ?></span>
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

    <!-- Hero Banner -->
    <div class="hero-banner">
        <div class="hero-text">
            <h1>Welcome back,<br><?php echo e(explode(' ', auth()->user()->name)[0]); ?>!</h1>
            <p>Track your learning progress, book lessons with top tutors, and achieve your goals.</p>
            <a href="<?php echo e(route('student.tutors')); ?>" class="hero-cta">
                <i class="bi bi-plus-lg"></i> Book a Lesson
            </a>
        </div>
        <div class="hero-image">
            <div class="hero-illustration">📚</div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-book-fill"></i></div>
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
            <div class="stat-value">XAF <?php echo e(number_format($totalSpent ?? 0)); ?></div>
            <div class="stat-label">Total Spent</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-chat-dots-fill"></i></div>
            <div class="stat-value"><?php echo e($unreadMessages ?? 0); ?></div>
            <div class="stat-label">New Messages</div>
        </div>
    </div>

    <!-- Bottom Grid -->
    <div class="bottom-grid">

        <!-- Upcoming Lessons -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Upcoming Lessons</span>
                <a href="<?php echo e(route('student.lessons')); ?>" class="card-link">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $upcomingLessons ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="lesson-item">
                        <div class="lesson-avatar">
                            <?php echo e(strtoupper(substr($lesson->tutor->name ?? 'T', 0, 2))); ?>

                        </div>
                        <div class="lesson-info">
                            <div class="lesson-title"><?php echo e($lesson->tutor->name ?? 'Tutor'); ?></div>
                            <div class="lesson-meta">
                                <i class="bi bi-clock"></i>
                                <?php echo e(\Carbon\Carbon::parse($lesson->scheduled_at)->format('M j · g:i A')); ?>

                            </div>
                        </div>
                        <span class="lesson-badge badge-upcoming">Upcoming</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <div><i class="bi bi-calendar-x"></i></div>
                        <p>No upcoming lessons. Book one now!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Available Tutors -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Available Tutors</span>
                <a href="<?php echo e(route('student.tutors')); ?>" class="card-link">See All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $availableTutors ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tutor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="tutor-item">
                        <div class="tutor-avatar">
                            <?php echo e(strtoupper(substr($tutor->name, 0, 2))); ?>

                        </div>
                        <div>
                            <div class="tutor-name"><?php echo e($tutor->name); ?></div>
                            <div class="tutor-subject">
                                <?php echo e($tutor->tutorProfile->subject ?? 'General Tutoring'); ?>

                            </div>
                        </div>
                        <div class="tutor-rating">
                            <i class="bi bi-star-fill"></i> 4.9
                        </div>
                        <a href="<?php echo e(route('student.book', $tutor->id)); ?>" class="btn-book">Book</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <div><i class="bi bi-person-x"></i></div>
                        <p>No tutors available yet.</p>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/dashboard/student.blade.php ENDPATH**/ ?>