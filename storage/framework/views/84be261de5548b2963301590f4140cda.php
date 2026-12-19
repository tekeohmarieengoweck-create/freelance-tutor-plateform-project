
<?php $__env->startSection('title', 'My Students'); ?>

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
    .page-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--blue-deep); margin-bottom: 24px; }

    .students-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 18px; }
    .student-card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); padding: 22px; box-shadow: var(--shadow-sm); transition: all 0.2s; }
    .student-card:hover { transform: translateY(-3px); box-shadow: 0 4px 16px rgba(30,86,217,0.10); border-color: var(--blue-accent); }
    .student-header { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
    .student-avatar { width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-deep), var(--blue-primary)); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem; font-weight: 700; flex-shrink: 0; }
    .student-name { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; color: var(--blue-deep); }
    .student-email { font-size: 0.78rem; color: var(--gray-400); }

    .student-stats { display: flex; gap: 10px; margin-bottom: 14px; }
    .stat-pill { flex: 1; background: var(--blue-pale); border-radius: var(--radius-sm); padding: 10px; text-align: center; }
    .stat-pill-value { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--blue-primary); line-height: 1; }
    .stat-pill-label { font-size: 0.68rem; color: var(--gray-400); text-transform: uppercase; font-weight: 600; margin-top: 4px; }

    .last-lesson { font-size: 0.8rem; color: var(--gray-600); padding-top: 12px; border-top: 1px solid var(--gray-100); }
    .last-lesson strong { color: var(--blue-deep); }

    .btn-message { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 10px; margin-top: 14px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; border: none; border-radius: var(--radius-sm); font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; }
    .btn-message:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(30,86,217,0.3); color: white; }

    .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); }
    .empty-icon { font-size: 3rem; margin-bottom: 16px; color: var(--gray-200); }
    .empty-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--blue-deep); margin-bottom: 8px; }
    .empty-text { font-size: 0.875rem; color: var(--gray-400); }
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
        <a href="<?php echo e(route('tutor.lessons')); ?>" class="nav-item"><i class="bi bi-calendar3"></i> My Lessons</a>
        <a href="<?php echo e(route('tutor.students')); ?>" class="nav-item active"><i class="bi bi-people-fill"></i> My Students</a>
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
        <div class="top-nav-title">My Students</div>
        <div class="top-nav-sub">Everyone who has booked a lesson with you</div>
    </div>
    <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
</div>

<div class="main-content">
    <div class="page-title">My Students</div>

    <?php if($students->count() > 0): ?>
        <div class="students-grid">
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="student-card">
                    <div class="student-header">
                        <div class="student-avatar"><?php echo e(strtoupper(substr($student->name, 0, 2))); ?></div>
                        <div>
                            <div class="student-name"><?php echo e($student->name); ?></div>
                            <div class="student-email"><?php echo e($student->email); ?></div>
                        </div>
                    </div>

                    <div class="student-stats">
                        <div class="stat-pill">
                            <div class="stat-pill-value"><?php echo e($student->total_lessons); ?></div>
                            <div class="stat-pill-label">Total</div>
                        </div>
                        <div class="stat-pill">
                            <div class="stat-pill-value"><?php echo e($student->completed_lessons); ?></div>
                            <div class="stat-pill-label">Completed</div>
                        </div>
                    </div>

                    <?php if($student->last_lesson): ?>
                        <div class="last-lesson">
                            Last lesson: <strong><?php echo e($student->last_lesson->subject); ?></strong>
                            on <?php echo e(\Carbon\Carbon::parse($student->last_lesson->scheduled_at)->format('M j, Y')); ?>

                        </div>
                    <?php endif; ?>

                    <a href="<?php echo e(route('messages.show', $student->id)); ?>" class="btn-message">
                        <i class="bi bi-chat-dots-fill"></i> Message
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-people"></i></div>
            <div class="empty-title">No students yet</div>
            <div class="empty-text">Once a student books a lesson with you, they'll show up here.</div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/tutor/students.blade.php ENDPATH**/ ?>