
<?php $__env->startSection('title', 'Manage Payments'); ?>

<?php $__env->startSection('content'); ?>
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
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
    .page-title { font-family: 'Cinzel', serif; font-size: 1.5rem; font-weight: 700; color: var(--gold-light); }
    .filters { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
    .filter-btn { padding: 8px 16px; border-radius: 20px; border: 1px solid rgba(201,148,42,0.2); background: var(--dark-700); font-size: 0.8rem; font-weight: 600; color: var(--gray-400); cursor: pointer; text-decoration: none; transition: all 0.2s; }
    .filter-btn.active, .filter-btn:hover { background: var(--gold-dim); color: var(--gold-light); border-color: rgba(201,148,42,0.4); }
    .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: var(--dark-700); border-radius: var(--radius); padding: 20px 24px; border: 1px solid rgba(255,255,255,0.06); }
    .stat-value { font-family: 'Cinzel', serif; font-size: 1.6rem; font-weight: 700; color: var(--gold-light); }
    .stat-label { font-size: 0.75rem; color: var(--gray-600); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 4px; }
    .payments-table { background: var(--dark-700); border-radius: var(--radius); border: 1px solid rgba(255,255,255,0.06); overflow: hidden; }
    .table-header { padding: 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center; }
    .table-title { font-family: 'Cinzel', serif; font-size: 0.95rem; color: var(--gold-light); }
    table { width: 100%; border-collapse: collapse; }
    th { padding: 12px 20px; text-align: left; font-size: 0.72rem; font-weight: 600; color: var(--gray-600); text-transform: uppercase; letter-spacing: 0.08em; border-bottom: 1px solid rgba(255,255,255,0.05); }
    td { padding: 16px 20px; font-size: 0.875rem; color: var(--gray-400); border-bottom: 1px solid rgba(255,255,255,0.03); }
    tr:hover td { background: var(--dark-600); }
    tr:last-child td { border-bottom: none; }
    .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }
    .badge-holding { background: rgba(234,179,8,0.12); color: #fbbf24; }
    .badge-released { background: rgba(22,163,74,0.12); color: #4ade80; }
    .badge-refunded { background: rgba(220,38,38,0.12); color: #f87171; }
    .badge-completed { background: rgba(22,163,74,0.12); color: #4ade80; }
    .badge-pending { background: rgba(234,179,8,0.12); color: #fbbf24; }
    .btn-release { background: linear-gradient(135deg, var(--gold), var(--gold-light)); color: var(--dark-900); border: none; padding: 7px 16px; border-radius: 8px; font-size: 0.78rem; font-weight: 700; cursor: pointer; transition: all 0.2s; }
    .btn-release:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(201,148,42,0.3); }
    .btn-release:disabled { opacity: 0.4; cursor: not-allowed; transform: none; }
    .alert-success { background: rgba(22,163,74,0.12); border: 1px solid rgba(22,163,74,0.2); border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #4ade80; margin-bottom: 20px; }
    .empty-state { padding: 60px 24px; text-align: center; color: var(--gray-600); }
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
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-item"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="#" class="nav-item"><i class="bi bi-people-fill"></i> Users</a>
        <a href="#" class="nav-item"><i class="bi bi-mortarboard-fill"></i> Tutors</a>
        <a href="#" class="nav-item"><i class="bi bi-person-fill"></i> Students</a>
        <div class="nav-section-label">Management</div>
        <a href="#" class="nav-item"><i class="bi bi-calendar3"></i> Lessons</a>
        <a href="<?php echo e(route('admin.payments')); ?>" class="nav-item active"><i class="bi bi-currency-dollar"></i> Payments</a>
        <a href="#" class="nav-item"><i class="bi bi-bar-chart-fill"></i> Reports</a>
        <div class="nav-section-label">System</div>
        <a href="#" class="nav-item"><i class="bi bi-gear-fill"></i> Settings</a>
        <a href="<?php echo e(route('profile.edit')); ?>" class="nav-item"><i class="bi bi-person-fill"></i> Profile</a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
            <div>
                <div class="sidebar-user-name"><?php echo e(auth()->user()->name); ?></div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin-top:10px;">
            <?php echo csrf_field(); ?>
            <button type="submit" style="width:100%;padding:10px;background:rgba(201,148,42,0.05);border:1px solid rgba(201,148,42,0.1);border-radius:10px;color:#737373;font-size:0.85rem;font-weight:600;cursor:pointer;">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<!-- TOP NAV -->
<div class="top-nav">
    <div>
        <div class="top-nav-title">Payment Management</div>
        <div class="top-nav-sub">Release escrow payments to tutors</div>
    </div>
    <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
</div>

<!-- MAIN -->
<div class="main-content">

    <?php if(session('success')): ?>
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-value">XAF <?php echo e(number_format($totalCollected)); ?></div>
            <div class="stat-label">Total Collected</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">XAF <?php echo e(number_format($totalHolding)); ?></div>
            <div class="stat-label">In Escrow</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">XAF <?php echo e(number_format($totalReleased)); ?></div>
            <div class="stat-label">Released to Tutors</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">XAF <?php echo e(number_format($adminEarnings)); ?></div>
            <div class="stat-label">Admin Earnings (25%)</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters">
        <a href="?status=all" class="filter-btn <?php echo e(request('status', 'all') === 'all' ? 'active' : ''); ?>">All</a>
        <a href="?status=holding" class="filter-btn <?php echo e(request('status') === 'holding' ? 'active' : ''); ?>">Holding</a>
        <a href="?status=released" class="filter-btn <?php echo e(request('status') === 'released' ? 'active' : ''); ?>">Released</a>
        <a href="?status=refunded" class="filter-btn <?php echo e(request('status') === 'refunded' ? 'active' : ''); ?>">Refunded</a>
    </div>

    <!-- Payments Table -->
    <div class="payments-table">
        <div class="table-header">
            <span class="table-title">All Payments</span>
        </div>
        <?php if($payments->count() > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Tutor</th>
                    <th>Lesson</th>
                    <th>Amount</th>
                    <th>Tutor Gets</th>
                    <th>Admin Cut</th>
                    <th>Status</th>
                    <th>Escrow</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="color:white;"><?php echo e($payment->student->name ?? 'N/A'); ?></td>
                    <td style="color:white;"><?php echo e($payment->tutor->name ?? 'N/A'); ?></td>
                    <td><?php echo e($payment->lesson->subject ?? 'N/A'); ?></td>
                    <td style="color:var(--gold-light);font-weight:600;">XAF <?php echo e(number_format($payment->amount)); ?></td>
                    <td style="color:#4ade80;">XAF <?php echo e(number_format($payment->tutor_amount)); ?></td>
                    <td style="color:var(--gold);">XAF <?php echo e(number_format($payment->admin_amount)); ?></td>
                    <td><span class="badge badge-<?php echo e($payment->status); ?>"><?php echo e(ucfirst($payment->status)); ?></span></td>
                    <td><span class="badge badge-<?php echo e($payment->escrow_status); ?>"><?php echo e(ucfirst($payment->escrow_status)); ?></span></td>
                    <td><?php echo e($payment->created_at->format('M d, Y')); ?></td>
                    <td>
                        <?php if($payment->status === 'completed' && $payment->escrow_status === 'holding'): ?>
                            <form method="POST" action="<?php echo e(route('payment.release', $payment->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn-release"
                                    onclick="return confirm('Release XAF <?php echo e(number_format($payment->tutor_amount)); ?> to <?php echo e($payment->tutor->name ?? 'tutor'); ?>?')">
                                    Release
                                </button>
                            </form>
                        <?php elseif($payment->escrow_status === 'released'): ?>
                            <span style="color:#4ade80;font-size:0.8rem;"><i class="bi bi-check-circle-fill"></i> Released</span>
                        <?php else: ?>
                            <span style="color:var(--gray-600);font-size:0.8rem;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div style="padding:16px 24px;">
            <?php echo e($payments->links()); ?>

        </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-currency-dollar"></i>
                <p>No payments found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/admin/payments.blade.php ENDPATH**/ ?>