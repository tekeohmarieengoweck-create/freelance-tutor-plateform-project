
<?php $__env->startSection('title', 'My Lessons'); ?>

<?php $__env->startSection('content'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');
    :root {
        --blue-deep: #0a1628; --blue-primary: #1e56d9; --blue-light: #3b82f6;
        --blue-pale: #eff6ff; --blue-accent: #60a5fa; --white: #ffffff;
        --gray-50: #f8fafc; --gray-100: #f1f5f9; --gray-200: #e2e8f0;
        --gray-400: #94a3b8; --gray-600: #475569; --gray-800: #1e293b;
        --sidebar-w: 260px; --topnav-h: 68px; --radius: 16px; --radius-sm: 10px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--gray-50); color: var(--gray-800); }
    .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--blue-deep); display: flex; flex-direction: column; z-index: 200; }
    .sidebar-logo { padding: 24px 24px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; }
    .logo-text { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: white; }
    .logo-sub { font-size: 0.65rem; color: var(--blue-accent); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; display: block; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 0 10px; margin-bottom: 6px; margin-top: 18px; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: var(--radius-sm); color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
    .nav-item.active { background: linear-gradient(135deg, var(--blue-primary), #2563eb); color: white; }
    .nav-item i { width: 18px; text-align: center; }
    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(255,255,255,0.07); }
    .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.05); }
    .sidebar-user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 600; }
    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: white; }
    .sidebar-user-role { font-size: 0.68rem; color: var(--blue-accent); }
    .top-nav { position: fixed; top: 0; left: 0; right: 0; height: var(--topnav-h); background: white; border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 28px 0 calc(var(--sidebar-w) + 28px); z-index: 100; }
    .top-nav-title { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; color: var(--blue-deep); }
    .top-nav-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 1px; }
    .nav-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; }
    .main-content { margin-left: var(--sidebar-w); margin-top: var(--topnav-h); padding: 32px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .page-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--blue-deep); }
    .btn-primary { padding: 10px 20px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; border: none; border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
    .btn-complete { padding: 6px 14px; background: #16a34a; color: white; border: none; border-radius: var(--radius-sm); font-size: 0.78rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; }
    .btn-complete:hover { background: #15803d; }
    .filters { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
    .filter-btn { padding: 8px 16px; border-radius: 20px; border: 1px solid var(--gray-200); background: white; font-size: 0.8rem; font-weight: 600; color: var(--gray-600); cursor: pointer; text-decoration: none; transition: all 0.2s; }
    .filter-btn.active, .filter-btn:hover { background: var(--blue-primary); color: white; border-color: var(--blue-primary); }
    .lessons-grid { display: flex; flex-direction: column; gap: 16px; }
    .lesson-card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); padding: 24px; box-shadow: var(--shadow-sm); display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center; }
    .lesson-date { text-align: center; background: var(--blue-pale); border-radius: var(--radius-sm); padding: 12px 16px; min-width: 70px; }
    .lesson-date-day { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--blue-primary); line-height: 1; }
    .lesson-date-month { font-size: 0.75rem; color: var(--gray-400); text-transform: uppercase; font-weight: 600; margin-top: 4px; }
    .lesson-subject { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 600; color: var(--blue-deep); margin-bottom: 6px; }
    .lesson-meta { display: flex; gap: 16px; flex-wrap: wrap; }
    .lesson-meta-item { display: flex; align-items: center; gap: 6px; font-size: 0.8rem; color: var(--gray-400); }
    .lesson-actions { display: flex; flex-direction: column; gap: 8px; align-items: flex-end; }
    .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
    .badge-pending { background: #fef9c3; color: #854d0e; }
    .badge-confirmed { background: #dcfce7; color: #166534; }
    .badge-ongoing { background: #dbeafe; color: #1d4ed8; }
    .badge-completed { background: #f0fdf4; color: #15803d; }
    .badge-cancelled { background: #fee2e2; color: #dc2626; }
    .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); }
    .empty-icon { font-size: 3rem; margin-bottom: 16px; color: var(--gray-200); }
    .empty-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--blue-deep); margin-bottom: 8px; }
    .empty-text { font-size: 0.875rem; color: var(--gray-400); margin-bottom: 20px; }
    .alert-success { background: #f0fdf4; border: 1px solid #86efac; border-radius: var(--radius-sm); padding: 14px 18px; font-size: 0.875rem; color: #16a34a; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: 14px 18px; font-size: 0.875rem; color: #dc2626; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
</style>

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
        <a href="<?php echo e(route('tutor.dashboard')); ?>" class="nav-item"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="<?php echo e(route('tutor.lessons')); ?>" class="nav-item active"><i class="bi bi-calendar3"></i> My Lessons</a>
        <a href="<?php echo e(route('tutor.students')); ?>" class="nav-item"><i class="bi bi-people-fill"></i> My Students</a>
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-item"><i class="bi bi-chat-dots-fill"></i> Messages</a>
        <div class="nav-section-label">Finance</div>
        <a href="<?php echo e(route('tutor.earnings')); ?>" class="nav-item"><i class="bi bi-wallet2"></i> Earnings</a>
        <div class="nav-section-label">Account</div>
        <a href="<?php echo e(route('tutor.profile.edit')); ?>" class="nav-item"><i class="bi bi-person-fill"></i> Profile</a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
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

<div class="top-nav">
    <div>
        <div class="top-nav-title">My Lessons</div>
        <div class="top-nav-sub">Track all your scheduled sessions</div>
    </div>
    <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
</div>

<div class="main-content">

    <?php if(session('success')): ?>
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="page-header">
        <div class="page-title">My Lessons</div>
    </div>

    <div class="filters">
        <a href="?status=all" class="filter-btn <?php echo e(request('status', 'all') === 'all' ? 'active' : ''); ?>">All</a>
        <a href="?status=pending" class="filter-btn <?php echo e(request('status') === 'pending' ? 'active' : ''); ?>">Pending</a>
        <a href="?status=confirmed" class="filter-btn <?php echo e(request('status') === 'confirmed' ? 'active' : ''); ?>">Confirmed</a>
        <a href="?status=ongoing" class="filter-btn <?php echo e(request('status') === 'ongoing' ? 'active' : ''); ?>">Ongoing</a>
        <a href="?status=completed" class="filter-btn <?php echo e(request('status') === 'completed' ? 'active' : ''); ?>">Completed</a>
    </div>

    <div class="lessons-grid">
        <?php $__empty_1 = true; $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="lesson-card">
                <div class="lesson-date">
                    <div class="lesson-date-day"><?php echo e($lesson->scheduled_at->format('d')); ?></div>
                    <div class="lesson-date-month"><?php echo e($lesson->scheduled_at->format('M')); ?></div>
                </div>
                <div>
                    <div class="lesson-subject"><?php echo e($lesson->subject); ?></div>
                    <div class="lesson-meta">
                        <span class="lesson-meta-item"><i class="bi bi-person-fill"></i> <?php echo e($lesson->student->name); ?></span>
                        <span class="lesson-meta-item"><i class="bi bi-clock"></i> <?php echo e($lesson->scheduled_at->format('h:i A')); ?></span>
                        <span class="lesson-meta-item"><i class="bi bi-hourglass"></i> <?php echo e($lesson->duration_minutes); ?> min</span>
                        <span class="lesson-meta-item"><i class="bi bi-cash"></i> XAF <?php echo e(number_format($lesson->price)); ?></span>
                    </div>
                </div>
                <div class="lesson-actions">
                    <span class="badge badge-<?php echo e($lesson->status); ?>"><?php echo e(ucfirst($lesson->status)); ?></span>

                    <?php if($lesson->meeting_link && in_array($lesson->status, ['confirmed', 'ongoing'])): ?>
                        <a href="<?php echo e(route('lesson.join', $lesson)); ?>" class="btn-primary" style="font-size:0.78rem;padding:6px 14px;">
                            <i class="bi bi-camera-video-fill"></i> Join Call
                        </a>
                    <?php endif; ?>

                    <?php if(in_array($lesson->status, ['confirmed', 'ongoing'])): ?>
                        <?php
                            $lessonEndsAt = $lesson->scheduled_at->copy()->addMinutes($lesson->duration_minutes);
                            $canComplete = now()->greaterThanOrEqualTo($lessonEndsAt);
                        ?>

                        <?php if($canComplete): ?>
                            <form method="POST" action="<?php echo e(route('tutor.lesson.complete', $lesson->id)); ?>" onsubmit="return confirm('Mark this lesson as completed? This will notify the admin to release your payment.');">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-complete">
                                    <i class="bi bi-check-circle-fill"></i> Mark Completed
                                </button>
                            </form>
                        <?php else: ?>
                            <span style="font-size:0.72rem;color:var(--gray-400);text-align:right;max-width:160px;">
                                <i class="bi bi-lock-fill"></i> Available after <?php echo e($lessonEndsAt->format('M j, g:i A')); ?>

                            </span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                <div class="empty-title">No lessons yet</div>
                <div class="empty-text">Once a student books a lesson with you, it will appear here.</div>
            </div>
        <?php endif; ?>
    </div>

    <?php echo e($lessons->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/tutor/lessons.blade.php ENDPATH**/ ?>