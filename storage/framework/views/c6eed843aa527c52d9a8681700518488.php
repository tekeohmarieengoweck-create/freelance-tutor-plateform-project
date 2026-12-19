
<?php $__env->startSection('title', 'Manage Users'); ?>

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

    .search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
    .search-input { flex: 1; padding: 11px 16px; background: var(--dark-700); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius-sm); color: white; font-size: 0.875rem; outline: none; }
    .search-input:focus { border-color: rgba(201,148,42,0.4); }
    .search-btn { padding: 11px 20px; background: var(--gold-dim); color: var(--gold-light); border: 1px solid rgba(201,148,42,0.3); border-radius: var(--radius-sm); font-size: 0.85rem; font-weight: 600; cursor: pointer; }

    .filters { display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap; }
    .filter-btn { padding: 8px 16px; border-radius: 20px; border: 1px solid rgba(201,148,42,0.2); background: var(--dark-700); font-size: 0.8rem; font-weight: 600; color: var(--gray-400); cursor: pointer; text-decoration: none; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
    .filter-btn.active, .filter-btn:hover { background: var(--gold-dim); color: var(--gold-light); border-color: rgba(201,148,42,0.4); }
    .filter-count { background: rgba(255,255,255,0.1); padding: 1px 7px; border-radius: 20px; font-size: 0.68rem; }
    .filter-btn.active .filter-count { background: rgba(201,148,42,0.3); }

    .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: var(--dark-700); border-radius: var(--radius); padding: 20px 24px; border: 1px solid rgba(255,255,255,0.06); }
    .stat-value { font-family: 'Cinzel', serif; font-size: 1.6rem; font-weight: 700; color: var(--gold-light); }
    .stat-label { font-size: 0.75rem; color: var(--gray-600); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 4px; }

    .users-table { background: var(--dark-700); border-radius: var(--radius); border: 1px solid rgba(255,255,255,0.06); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { padding: 12px 20px; text-align: left; font-size: 0.72rem; font-weight: 600; color: var(--gray-600); text-transform: uppercase; letter-spacing: 0.08em; border-bottom: 1px solid rgba(255,255,255,0.05); }
    td { padding: 14px 20px; font-size: 0.875rem; color: var(--gray-400); border-bottom: 1px solid rgba(255,255,255,0.03); vertical-align: middle; }
    tr:hover td { background: var(--dark-600); }
    tr:last-child td { border-bottom: none; }

    .user-cell { display: flex; align-items: center; gap: 12px; }
    .user-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--gold), var(--gold-light)); display: flex; align-items: center; justify-content: center; color: var(--dark-900); font-weight: 700; font-size: 0.85rem; flex-shrink: 0; }
    .user-name { color: white; font-weight: 600; }
    .user-email { font-size: 0.75rem; color: var(--gray-600); margin-top: 1px; }

    .role-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; text-transform: capitalize; }
    .role-student { background: rgba(37,99,235,0.12); color: #60a5fa; }
    .role-tutor { background: rgba(201,148,42,0.15); color: var(--gold-light); }
    .role-admin { background: rgba(220,38,38,0.12); color: #f87171; }

    .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; }
    .status-active { background: rgba(22,163,74,0.12); color: #4ade80; }
    .status-inactive { background: rgba(255,255,255,0.06); color: var(--gray-600); }

    .action-btns { display: flex; gap: 6px; }
    .btn-toggle { padding: 6px 12px; background: var(--dark-600); border: 1px solid rgba(255,255,255,0.08); border-radius: 7px; color: var(--gray-400); font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .btn-toggle:hover { border-color: rgba(201,148,42,0.3); color: var(--gold-light); }
    .btn-delete { padding: 6px 12px; background: var(--dark-600); border: 1px solid rgba(220,38,38,0.15); border-radius: 7px; color: #f87171; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
    .btn-delete:hover { background: rgba(220,38,38,0.1); }

    .alert-success { background: rgba(22,163,74,0.12); border: 1px solid rgba(22,163,74,0.2); border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #4ade80; margin-bottom: 20px; }
    .alert-error { background: rgba(220,38,38,0.12); border: 1px solid rgba(220,38,38,0.2); border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #f87171; margin-bottom: 20px; }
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
        <a href="<?php echo e(route('admin.users')); ?>" class="nav-item active"><i class="bi bi-people-fill"></i> Users</a>
        <a href="<?php echo e(route('admin.tutors')); ?>" class="nav-item"><i class="bi bi-mortarboard-fill"></i> Tutors</a>
        <a href="#" class="nav-item"><i class="bi bi-person-fill"></i> Students</a>
        <div class="nav-section-label">Management</div>
        <a href="#" class="nav-item"><i class="bi bi-calendar3"></i> Lessons</a>
        <a href="<?php echo e(route('admin.payments')); ?>" class="nav-item"><i class="bi bi-currency-dollar"></i> Payments</a>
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
        <div class="top-nav-title">User Management</div>
        <div class="top-nav-sub">View, activate, deactivate, or remove platform users</div>
    </div>
    <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
</div>

<!-- MAIN -->
<div class="main-content">

    <?php if(session('success')): ?>
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-value"><?php echo e($totalUsers); ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo e($totalStudents); ?></div>
            <div class="stat-label">Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo e($totalTutors); ?></div>
            <div class="stat-label">Tutors</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo e($totalAdmins); ?></div>
            <div class="stat-label">Admins</div>
        </div>
    </div>

    <!-- Search -->
    <form method="GET" action="<?php echo e(route('admin.users')); ?>" class="search-bar">
        <input type="text" name="search" class="search-input" placeholder="Search by name or email..." value="<?php echo e(request('search')); ?>">
        <?php if(request('role')): ?>
            <input type="hidden" name="role" value="<?php echo e(request('role')); ?>">
        <?php endif; ?>
        <button type="submit" class="search-btn"><i class="bi bi-search"></i> Search</button>
    </form>

    <!-- Filters -->
    <div class="filters">
        <a href="<?php echo e(route('admin.users')); ?>" class="filter-btn <?php echo e(!request('role') || request('role') === 'all' ? 'active' : ''); ?>">All</a>
        <a href="?role=student" class="filter-btn <?php echo e(request('role') === 'student' ? 'active' : ''); ?>">Students</a>
        <a href="?role=tutor" class="filter-btn <?php echo e(request('role') === 'tutor' ? 'active' : ''); ?>">Tutors</a>
        <a href="?role=admin" class="filter-btn <?php echo e(request('role') === 'admin' ? 'active' : ''); ?>">Admins</a>
    </div>

    <!-- Users Table -->
    <div class="users-table">
        <?php if($users->count() > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar"><?php echo e(strtoupper(substr($user->name, 0, 2))); ?></div>
                            <div>
                                <div class="user-name"><?php echo e($user->name); ?></div>
                                <div class="user-email"><?php echo e($user->email); ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="role-badge role-<?php echo e($user->role); ?>"><?php echo e($user->role); ?></span></td>
                    <td>
                        <span class="status-badge status-<?php echo e($user->is_active ? 'active' : 'inactive'); ?>">
                            <i class="bi bi-<?php echo e($user->is_active ? 'check-circle-fill' : 'pause-circle-fill'); ?>"></i>
                            <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </td>
                    <td><?php echo e($user->created_at->format('M d, Y')); ?></td>
                    <td>
                        <div class="action-btns">
                            <?php if($user->id !== auth()->id()): ?>
                                <form method="POST" action="<?php echo e(route('admin.users.toggle', $user->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn-toggle">
                                        <?php echo e($user->is_active ? 'Deactivate' : 'Activate'); ?>

                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('admin.users.destroy', $user->id)); ?>" onsubmit="return confirm('Permanently delete <?php echo e($user->name); ?>? This cannot be undone.');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            <?php else: ?>
                                <span style="font-size:0.75rem;color:var(--gray-600);">— You —</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <div style="padding:16px 24px;">
            <?php echo e($users->links()); ?>

        </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <p>No users found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/admin/users.blade.php ENDPATH**/ ?>