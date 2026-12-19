
<?php $__env->startSection('titlev', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --dark-900: #080808;
        --dark-800: #111111;
        --dark-700: #1a1a1a;
        --dark-600: #242424;
        --dark-500: #2e2e2e;
        --gold: #c9942a;
        --gold-light: #e8b84b;
        --gold-pale: #fdf6e3;
        --gold-dim: rgba(201,148,42,0.12);
        --white: #ffffff;
        --gray-100: #f5f5f5;
        --gray-200: #e5e5e5;
        --gray-400: #a3a3a3;
        --gray-600: #737373;
        --red: #dc2626;
        --green: #16a34a;
        --blue: #2563eb;
        --sidebar-w: 260px;
        --topnav-h: 68px;
        --shadow-gold: 0 4px 20px rgba(201,148,42,0.15);
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.3);
        --radius: 16px;
        --radius-sm: 10px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--dark-800);
        color: var(--white);
        min-height: 100vh;
    }

    /* -- SIDEBAR -- */
    .sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        width: var(--sidebar-w);
        background: var(--dark-900);
        display: flex;
        flex-direction: column;
        z-index: 200;
        border-right: 1px solid rgba(201,148,42,0.15);
        overflow: hidden;
    }

    .sidebar::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        background: radial-gradient(circle, rgba(201,148,42,0.12) 0%, transparent 70%);
        pointer-events: none;
    }

    .sidebar-logo {
        padding: 24px 24px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(201,148,42,0.12);
    }

    .logo-icon {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--dark-900);
        font-size: 1rem;
        flex-shrink: 0;
    }

    .logo-text {
        font-family: 'Cinzel', serif;
        font-size: 1rem;
        font-weight: 700;
        color: var(--gold-light);
        letter-spacing: 0.05em;
    }

    .logo-sub {
        font-size: 0.62rem;
        color: var(--gray-400);
        font-weight: 500;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        display: block;
        margin-top: -1px;
    }

    .sidebar-nav {
        flex: 1;
        padding: 20px 14px;
        overflow-y: auto;
    }

    .nav-section-label {
        font-size: 0.62rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(201,148,42,0.4);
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
        color: var(--gray-400);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s;
        margin-bottom: 2px;
    }

    .nav-item:hover {
        background: var(--dark-600);
        color: var(--gold-light);
    }

    .nav-item.active {
        background: var(--gold-dim);
        color: var(--gold-light);
        border: 1px solid rgba(201,148,42,0.2);
    }

    .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }

    .nav-badge {
        margin-left: auto;
        background: var(--gold);
        color: var(--dark-900);
        font-size: 0.65rem;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 20px;
    }

    .sidebar-footer {
        padding: 16px 14px;
        border-top: 1px solid rgba(201,148,42,0.12);
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: var(--radius-sm);
        background: var(--dark-700);
        border: 1px solid rgba(201,148,42,0.1);
    }

    .sidebar-user-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        display: flex; align-items: center; justify-content: center;
        color: var(--dark-900);
        font-size: 0.8rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .sidebar-user-name {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--white);
        line-height: 1.2;
    }

    .sidebar-user-role {
        font-size: 0.68rem;
        color: var(--gold);
        font-weight: 500;
    }

    /* -- TOP NAV -- */
    .top-nav {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: var(--topnav-h);
        background: var(--dark-900);
        border-bottom: 1px solid rgba(201,148,42,0.12);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 28px 0 calc(var(--sidebar-w) + 28px);
        z-index: 100;
    }

    .top-nav-greeting {
        font-family: 'Cinzel', serif;
        font-size: 1rem;
        font-weight: 600;
        color: var(--gold-light);
        letter-spacing: 0.03em;
    }

    .top-nav-date {
        font-size: 0.75rem;
        color: var(--gray-400);
        margin-top: 2px;
    }

    .top-nav-right {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .nav-icon-btn {
        width: 38px; height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(201,148,42,0.15);
        background: var(--dark-700);
        color: var(--gray-400);
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
        transition: all 0.2s;
        position: relative;
    }

    .nav-icon-btn:hover {
        background: var(--gold-dim);
        color: var(--gold-light);
        border-color: rgba(201,148,42,0.3);
    }

    .notif-dot {
        position: absolute;
        top: 6px; right: 6px;
        width: 8px; height: 8px;
        background: var(--gold);
        border-radius: 50%;
        border: 2px solid var(--dark-900);
    }

    .nav-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--dark-900);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        border: 2px solid rgba(201,148,42,0.3);
        transition: box-shadow 0.2s;
    }

    .nav-avatar:hover { box-shadow: 0 0 0 3px rgba(201,148,42,0.3); }

    /* -- MAIN -- */
    .main-content {
        margin-left: var(--sidebar-w);
        margin-top: var(--topnav-h);
        padding: 32px 32px 48px;
    }

    /* -- HERO -- */
    .hero-banner {
        background: linear-gradient(135deg, var(--dark-900) 0%, #1a1200 60%, #2a1f00 100%);
        border: 1px solid rgba(201,148,42,0.2);
        border-radius: var(--radius);
        padding: 36px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--shadow-gold);
    }

    .hero-banner::before {
        content: '';
        position: absolute;
        top: -60px; right: 140px;
        width: 280px; height: 280px;
        background: radial-gradient(circle, rgba(201,148,42,0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-banner::after {
        content: '';
        position: absolute;
        bottom: -40px; right: -40px;
        width: 200px; height: 200px;
        background: radial-gradient(circle, rgba(201,148,42,0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-text h1 {
        font-family: 'Cinzel', serif;
        font-size: 1.9rem;
        font-weight: 700;
        color: var(--gold-light);
        line-height: 1.2;
        margin-bottom: 8px;
        letter-spacing: 0.02em;
    }

    .hero-text p {
        font-size: 0.9rem;
        color: var(--gray-400);
        max-width: 400px;
        line-height: 1.6;
    }

    .hero-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .hero-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--dark-900);
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
        box-shadow: 0 4px 14px rgba(201,148,42,0.3);
    }

    .hero-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(201,148,42,0.4);
        color: var(--dark-900);
    }

    .hero-cta-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        color: var(--gold-light);
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        border: 1px solid rgba(201,148,42,0.3);
        transition: all 0.2s;
    }

    .hero-cta-outline:hover {
        background: var(--gold-dim);
        color: var(--gold-light);
        transform: translateY(-2px);
    }

    .hero-illustration {
        width: 160px; height: 120px;
        background: rgba(201,148,42,0.06);
        border-radius: var(--radius);
        display: flex; align-items: center; justify-content: center;
        font-size: 4rem;
        border: 1px solid rgba(201,148,42,0.15);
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
        background: var(--dark-700);
        border-radius: var(--radius);
        padding: 22px 24px;
        border: 1px solid rgba(255,255,255,0.06);
        transition: all 0.25s;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        border-color: rgba(201,148,42,0.25);
        box-shadow: var(--shadow-gold);
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--gold), var(--gold-light));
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

    .stat-icon.gold { background: var(--gold-dim); color: var(--gold-light); }
    .stat-icon.green { background: rgba(22,163,74,0.12); color: #4ade80; }
    .stat-icon.blue { background: rgba(37,99,235,0.12); color: #60a5fa; }
    .stat-icon.red { background: rgba(220,38,38,0.12); color: #f87171; }

    .stat-value {
        font-family: 'Cinzel', serif;
        font-size: 1.9rem;
        font-weight: 700;
        color: var(--gold-light);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 0.78rem;
        color: var(--gray-600);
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
        background: var(--dark-700);
        border-radius: var(--radius);
        border: 1px solid rgba(255,255,255,0.06);
        overflow: hidden;
    }

    .card-header {
        padding: 20px 24px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .card-title {
        font-family: 'Cinzel', serif;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--gold-light);
        letter-spacing: 0.03em;
    }

    .card-link {
        font-size: 0.78rem;
        color: var(--gold);
        font-weight: 600;
        text-decoration: none;
        display: flex; align-items: center; gap: 4px;
        transition: gap 0.2s;
    }

    .card-link:hover { gap: 8px; color: var(--gold-light); }

    .card-body { padding: 8px 0; }

    /* -- USER ROWS -- */
    .user-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px 24px;
        transition: background 0.15s;
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }

    .user-item:last-child { border-bottom: none; }
    .user-item:hover { background: var(--dark-600); }

    .user-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--dark-500), var(--dark-600));
        border: 1px solid rgba(201,148,42,0.2);
        display: flex; align-items: center; justify-content: center;
        color: var(--gold-light);
        font-size: 0.8rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    .user-info { flex: 1; min-width: 0; }

    .user-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--white);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-email {
        font-size: 0.75rem;
        color: var(--gray-600);
        margin-top: 1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .role-badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        flex-shrink: 0;
    }

    .role-student { background: rgba(37,99,235,0.15); color: #60a5fa; }
    .role-tutor { background: rgba(201,148,42,0.12); color: var(--gold-light); }
    .role-admin { background: rgba(220,38,38,0.12); color: #f87171; }

    /* -- QUICK STATS SIDE -- */
    .quick-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        transition: background 0.15s;
    }

    .quick-stat:last-child { border-bottom: none; }
    .quick-stat:hover { background: var(--dark-600); }

    .quick-stat-label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.875rem;
        color: var(--gray-400);
    }

    .quick-stat-icon {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem;
    }

    .quick-stat-value {
        font-family: 'Cinzel', serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--gold-light);
    }

    .empty-state {
        padding: 40px 24px;
        text-align: center;
        color: var(--gray-600);
    }

    .empty-state i { font-size: 2.5rem; margin-bottom: 10px; opacity: 0.3; display: block; }
    .empty-state p { font-size: 0.875rem; }

    /* -- PENDING TUTORS BADGE -- */
    .pending-banner {
        display: flex;
        align-items: center;
        gap: 14px;
        background: var(--gold-dim);
        border: 1px solid rgba(201,148,42,0.2);
        border-radius: var(--radius-sm);
        padding: 14px 20px;
        margin: 0 24px 8px;
    }

    .pending-banner i { color: var(--gold-light); font-size: 1.2rem; }

    .pending-banner-text {
        flex: 1;
        font-size: 0.875rem;
        color: var(--gold-light);
        font-weight: 500;
    }

    .btn-review {
        background: var(--gold);
        color: var(--dark-900);
        border: none;
        padding: 6px 14px;
        border-radius: 7px;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-review:hover { background: var(--gold-light); transform: translateY(-1px); color: var(--dark-900); }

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
        <div class="logo-icon"><i class="bi bi-shield-fill"></i></div>
        <div>
            <div class="logo-text">LearnHub</div>
            <span class="logo-sub">Admin Control</span>
        </div>
    </div>


<nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-item active">
        <i class="bi bi-grid-fill"></i> Dashboard
    </a>
    <a href="<?php echo e(route('admin.users')); ?>" class="nav-item">
        <i class="bi bi-people-fill"></i> Users
        <?php if(isset($totalUsers)): ?>
            <span class="nav-badge"><?php echo e($totalUsers); ?></span>
        <?php endif; ?>
    </a>
    <a href="<?php echo e(route('admin.tutors')); ?>" class="nav-item">
        <i class="bi bi-mortarboard-fill"></i> Tutors
        <?php if(isset($pendingTutors) && $pendingTutors > 0): ?>
            <span class="nav-badge"><?php echo e($pendingTutors); ?></span>
        <?php endif; ?>
    </a>
    <a href="#" class="nav-item">
        <i class="bi bi-person-fill"></i> Students
    </a>

    <div class="nav-section-label">Management</div>
    <a href="#" class="nav-item">
        <i class="bi bi-calendar3"></i> Lessons
    </a>
    <a href="<?php echo e(route('admin.payments')); ?>" class="nav-item">
        <i class="bi bi-currency-dollar"></i> Payments
    </a>
    <a href="#" class="nav-item">
        <i class="bi bi-bar-chart-fill"></i> Reports
    </a>

    <div class="nav-section-label">System</div>
    <a href="#" class="nav-item">
        <i class="bi bi-gear-fill"></i> Settings
    </a>
    <a href="<?php echo e(route('profile.edit')); ?>" class="nav-item">
        <i class="bi bi-person-fill"></i> Profile
    </a>
</nav>

<div class="sidebar-footer">
    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

        </div>
        <div>
            <div class="sidebar-user-name"><?php echo e(auth()->user()->name); ?></div>
            <div class="sidebar-user-role">Administrator</div>
        </div>
    </div>
</div>


</div>

<!-- TOP NAV -->

<div class="top-nav">
    <div>
        <div class="top-nav-greeting">Admin Panel — <?php echo e(now()->format('l, F j')); ?></div>
        <div class="top-nav-date"><?php echo e(now()->format('g:i A')); ?> · LearnHub Control Center</div>
    </div>
    <div class="top-nav-right">
        <button class="nav-icon-btn">
            <i class="bi bi-bell-fill"></i>
            <?php if(isset($pendingTutors) && $pendingTutors > 0): ?>
                <span class="notif-dot"></span>
            <?php endif; ?>
        </button>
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
        <h1>Welcome,<br><?php echo e(explode(' ', auth()->user()->name)[0]); ?></h1>
        <p>You have <?php echo e($pendingTutors ?? 0); ?> tutors awaiting verification and <?php echo e($totalUsers ?? 0); ?> total users on the platform.</p>
        <div class="hero-actions">
            <a href="<?php echo e(route('admin.users')); ?>" class="hero-cta">
                <i class="bi bi-people-fill"></i> Manage Users
            </a>
            <a href="#" class="hero-cta-outline">
                <i class="bi bi-bar-chart-fill"></i> View Reports
            </a>
        </div>
    </div>
    <div class="hero-illustration">👑</div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon gold"><i class="bi bi-people-fill"></i></div>
        <div class="stat-value"><?php echo e($totalUsers ?? 0); ?></div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="bi bi-person-fill"></i></div>
        <div class="stat-value"><?php echo e($totalStudents ?? 0); ?></div>
        <div class="stat-label">Students</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="stat-value"><?php echo e($totalTutors ?? 0); ?></div>
        <div class="stat-label">Tutors</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="bi bi-currency-dollar"></i></div>
        <div class="stat-value">$<?php echo e(number_format($totalRevenue ?? 0)); ?></div>
        <div class="stat-label">Total Revenue</div>
    </div>
</div>

<!-- Bottom Grid -->
<div class="bottom-grid">

    <!-- Recent Users -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Users</span>
            <a href="<?php echo e(route('admin.users')); ?>" class="card-link">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="card-body">
            <?php $__empty_1 = true; $__currentLoopData = $recentUsers ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="user-item">
                    <div class="user-avatar">
                        <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo e($user->name); ?></div>
                        <div class="user-email"><?php echo e($user->email); ?></div>
                    </div>
                    <span class="role-badge role-<?php echo e($user->role ?? 'student'); ?>">
                        <?php echo e(ucfirst($user->role ?? 'student')); ?>

                    </span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <p>No users yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Platform Overview</span>
        </div>

        <?php if(isset($pendingTutors) && $pendingTutors > 0): ?>
        <div style="padding: 16px 24px 0;">
            <div class="pending-banner">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div class="pending-banner-text">
                    <?php echo e($pendingTutors); ?> tutor<?php echo e($pendingTutors > 1 ? 's' : ''); ?> awaiting review
                </div>
                <a href="<?php echo e(route('admin.tutors')); ?>" class="btn-review">Review</a>
            </div>
        </div>
        <?php endif; ?>

        <div class="card-body">
            <div class="quick-stat">
                <div class="quick-stat-label">
                    <div class="quick-stat-icon" style="background:rgba(37,99,235,0.12);">
                        <i class="bi bi-person-fill" style="color:#60a5fa;"></i>
                    </div>
                    Total Students
                </div>
                <div class="quick-stat-value"><?php echo e($totalStudents ?? 0); ?></div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-label">
                    <div class="quick-stat-icon" style="background:rgba(201,148,42,0.12);">
                        <i class="bi bi-mortarboard-fill" style="color:var(--gold-light);"></i>
                    </div>
                    Active Tutors
                </div>
                <div class="quick-stat-value"><?php echo e($totalTutors ?? 0); ?></div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-label">
                    <div class="quick-stat-icon" style="background:rgba(22,163,74,0.12);">
                        <i class="bi bi-book-fill" style="color:#4ade80;"></i>
                    </div>
                    Total Lessons
                </div>
                <div class="quick-stat-value"><?php echo e($totalLessons ?? 0); ?></div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-label">
                    <div class="quick-stat-icon" style="background:rgba(201,148,42,0.12);">
                        <i class="bi bi-currency-dollar" style="color:var(--gold-light);"></i>
                    </div>
                    Total Revenue
                </div>
                <div class="quick-stat-value">$<?php echo e(number_format($totalRevenue ?? 0)); ?></div>
            </div>
            <div class="quick-stat">
                <div class="quick-stat-label">
                    <div class="quick-stat-icon" style="background:rgba(220,38,38,0.12);">
                        <i class="bi bi-hourglass-split" style="color:#f87171;"></i>
                    </div>
                    Pending Tutors
                </div>
                <div class="quick-stat-value"><?php echo e($pendingTutors ?? 0); ?></div>
            </div>
        </div>
    </div>

</div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>