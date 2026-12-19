
<?php $__env->startSection('title', 'My Earnings'); ?>

<?php $__env->startSection('content'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');
    :root {
        --blue-deep: #0a1628; --blue-primary: #1e56d9; --blue-light: #3b82f6;
        --blue-pale: #eff6ff; --blue-accent: #60a5fa; --white: #ffffff;
        --gray-50: #f8fafc; --gray-200: #e2e8f0; --gray-400: #94a3b8;
        --gray-600: #475569; --gray-800: #1e293b;
        --green: #16a34a; --gold: #f59e0b;
        --sidebar-w: 260px; --topnav-h: 68px;
        --radius: 16px; --radius-sm: 10px;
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
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 28px; }
    .stat-card { background: white; border-radius: var(--radius); padding: 24px; border: 1px solid var(--gray-200); box-shadow: var(--shadow-sm); }
    .stat-icon { width: 44px; height: 44px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; margin-bottom: 14px; }
    .stat-icon.green { background: #f0fdf4; color: #16a34a; }
    .stat-icon.gold { background: #fffbeb; color: var(--gold); }
    .stat-icon.blue { background: var(--blue-pale); color: var(--blue-primary); }
    .stat-value { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--blue-deep); line-height: 1; margin-bottom: 4px; }
    .stat-label { font-size: 0.78rem; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.05em; }
    .earnings-table { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); overflow: hidden; box-shadow: var(--shadow-sm); }
    .table-header { padding: 20px 24px; border-bottom: 1px solid var(--gray-200); }
    .table-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 600; color: var(--blue-deep); }
    table { width: 100%; border-collapse: collapse; }
    th { padding: 12px 20px; text-align: left; font-size: 0.72rem; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.08em; border-bottom: 1px solid var(--gray-200); }
    td { padding: 16px 20px; font-size: 0.875rem; color: var(--gray-600); border-bottom: 1px solid #f1f5f9; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: var(--gray-50); }
    .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }
    .badge-holding { background: #fef9c3; color: #854d0e; }
    .badge-released { background: #dcfce7; color: #166534; }
    .badge-refunded { background: #fee2e2; color: #dc2626; }
    .empty-state { padding: 60px 24px; text-align: center; color: var(--gray-400); }
    .empty-state i { font-size: 3rem; margin-bottom: 16px; display: block; }
    .notice { background: #fffbeb; border: 1px solid #fde68a; border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.85rem; color: #92400e; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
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
        <a href="<?php echo e(route('tutor.dashboard')); ?>" class="nav-item"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="<?php echo e(route('tutor.lessons')); ?>" class="nav-item"><i class="bi bi-calendar3"></i> My Lessons</a>
        <a href="<?php echo e(route('tutor.students')); ?>" class="nav-item"><i class="bi bi-people-fill"></i> My Students</a>
        <a href="<?php echo e(route('tutor.earnings')); ?>" class="nav-item active"><i class="bi bi-wallet2"></i> Earnings</a>
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-item"><i class="bi bi-chat-dots-fill"></i> Messages</a>
        <div class="nav-section-label">Account</div>
        <a href="<?php echo e(route('profile.edit')); ?>" class="nav-item"><i class="bi bi-person-fill"></i> Profile</a>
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

<!-- TOP NAV -->
<div class="top-nav">
    <div>
        <div class="top-nav-title">My Earnings</div>
        <div class="top-nav-sub">Track your payments and released funds</div>
    </div>
    <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
</div>

<!-- MAIN -->
<div class="main-content">

    <div class="notice">
        <i class="bi bi-info-circle-fill"></i>
        Earnings are released by the admin after your lesson is completed. You receive <strong>75%</strong> of each payment.
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-value">XAF <?php echo e(number_format($totalEarnings)); ?></div>
            <div class="stat-label">Total Released</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value">XAF <?php echo e(number_format($pendingEarnings)); ?></div>
            <div class="stat-label">Pending Release</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-book-fill"></i></div>
            <div class="stat-value"><?php echo e($totalLessons); ?></div>
            <div class="stat-label">Paid Lessons</div>
        </div>
    </div>

    <!-- Earnings Table -->
    <div class="earnings-table">
        <div class="table-header">
            <div class="table-title">Payment History</div>
        </div>
        <?php if($payments->count() > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Lesson</th>
                    <th>Total Paid</th>
                    <th>Your Share (75%)</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="color:var(--gray-800);font-weight:600;"><?php echo e($payment->student->name ?? 'N/A'); ?></td>
                    <td><?php echo e($payment->lesson->subject ?? 'N/A'); ?></td>
                    <td style="font-weight:600;">XAF <?php echo e(number_format($payment->amount)); ?></td>
                    <td style="color:#16a34a;font-weight:700;">XAF <?php echo e(number_format($payment->tutor_amount)); ?></td>
                    <td><span class="badge badge-<?php echo e($payment->escrow_status); ?>"><?php echo e(ucfirst($payment->escrow_status)); ?></span></td>
                    <td><?php echo e($payment->created_at->format('M d, Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div style="padding:16px 24px;">
            <?php echo e($payments->links()); ?>

        </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-wallet2"></i>
                <p>No earnings yet. Complete lessons to start earning!</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/tutor/earnings.blade.php ENDPATH**/ ?>