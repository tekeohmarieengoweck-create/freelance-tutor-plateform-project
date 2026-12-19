
<?php $__env->startSection('title', 'Find Tutors'); ?>

<?php $__env->startSection('content'); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --blue-deep: #0a1628; --blue-primary: #1e56d9; --blue-light: #3b82f6;
        --blue-pale: #eff6ff; --blue-accent: #60a5fa; --gold: #f59e0b;
        --white: #ffffff; --gray-50: #f8fafc; --gray-100: #f1f5f9;
        --gray-200: #e2e8f0; --gray-400: #94a3b8; --gray-600: #475569;
        --gray-800: #1e293b; --sidebar-w: 260px; --topnav-h: 68px;
        --radius: 16px; --radius-sm: 10px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
        --shadow-md: 0 4px 16px rgba(30,86,217,0.10);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--gray-50); color: var(--gray-800); }

    .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--blue-deep); display: flex; flex-direction: column; z-index: 200; overflow: hidden; }
    .sidebar::before { content: ''; position: absolute; top: -80px; right: -80px; width: 220px; height: 220px; background: radial-gradient(circle, rgba(30,86,217,0.35) 0%, transparent 70%); pointer-events: none; }
    .sidebar-logo { padding: 24px 24px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; flex-shrink: 0; }
    .logo-text { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: white; }
    .logo-sub { font-size: 0.65rem; color: var(--blue-accent); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; display: block; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 0 10px; margin-bottom: 6px; margin-top: 18px; }
    .nav-section-label:first-child { margin-top: 0; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: var(--radius-sm); color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
    .nav-item.active { background: linear-gradient(135deg, var(--blue-primary), #2563eb); color: white; box-shadow: 0 4px 14px rgba(30,86,217,0.4); }
    .nav-item i { width: 18px; text-align: center; font-size: 0.9rem; }
    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(255,255,255,0.07); }
    .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.05); }
    .sidebar-user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-primary), var(--blue-accent)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 600; flex-shrink: 0; }
    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: white; line-height: 1.2; }
    .sidebar-user-role { font-size: 0.68rem; color: var(--blue-accent); }

    .top-nav { position: fixed; top: 0; left: 0; right: 0; height: var(--topnav-h); background: var(--white); border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 28px 0 calc(var(--sidebar-w) + 28px); z-index: 100; box-shadow: var(--shadow-sm); }
    .top-nav-title { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; color: var(--blue-deep); }
    .top-nav-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 1px; }
    .nav-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; cursor: pointer; }

    .main-content { margin-left: var(--sidebar-w); margin-top: var(--topnav-h); padding: 32px; }

    .search-bar { background: white; border-radius: var(--radius); padding: 20px 24px; margin-bottom: 24px; border: 1px solid var(--gray-200); display: flex; gap: 14px; align-items: center; box-shadow: var(--shadow-sm); }
    .search-input-wrapper { flex: 1; position: relative; }
    .search-input { width: 100%; padding: 11px 14px 11px 40px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius-sm); font-size: 0.9rem; font-family: 'DM Sans', sans-serif; color: var(--gray-800); outline: none; transition: all 0.2s; }
    .search-input:focus { border-color: var(--blue-accent); background: white; box-shadow: 0 0 0 3px rgba(96,165,250,0.1); }
    .search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--gray-400); font-size: 0.9rem; }
    .filter-select { padding: 11px 14px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius-sm); font-size: 0.875rem; font-family: 'DM Sans', sans-serif; color: var(--gray-600); outline: none; cursor: pointer; }

    .tutors-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }

    .tutor-card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); padding: 24px; box-shadow: var(--shadow-sm); transition: all 0.25s; position: relative; overflow: hidden; }
    .tutor-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: var(--blue-accent); }
    .tutor-card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--blue-primary), var(--blue-accent)); opacity: 0; transition: opacity 0.25s; }
    .tutor-card:hover::after { opacity: 1; }

    .tutor-avatar { width: 72px; height: 72px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-deep), var(--blue-primary)); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.4rem; font-weight: 700; margin-bottom: 14px; overflow: hidden; flex-shrink: 0; }
    .tutor-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .tutor-header { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
    .tutor-header-info { flex: 1; }
    .tutor-name { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 600; color: var(--blue-deep); margin-bottom: 3px; }
    .tutor-location { font-size: 0.75rem; color: var(--gray-400); display: flex; align-items: center; gap: 4px; }

    .subjects-list { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
    .subject-tag { padding: 3px 10px; background: var(--blue-pale); color: var(--blue-primary); border-radius: 20px; font-size: 0.72rem; font-weight: 600; }

    .tutor-bio { font-size: 0.82rem; color: var(--gray-400); line-height: 1.6; margin-bottom: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .tutor-meta { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; flex-wrap: wrap; }
    .tutor-rating { display: flex; align-items: center; gap: 4px; font-size: 0.82rem; font-weight: 600; color: var(--gold); }
    .tutor-rate { font-size: 0.82rem; color: var(--gray-600); }
    .tutor-rate span { font-weight: 700; color: var(--gray-800); }
    .tutor-exp { font-size: 0.78rem; color: var(--gray-400); display: flex; align-items: center; gap: 4px; }

    .tutor-badges { display: flex; gap: 6px; margin-bottom: 14px; flex-wrap: wrap; }
    .badge-cv { display: flex; align-items: center; gap: 4px; padding: 3px 10px; background: #f0fdf4; color: #16a34a; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }
    .badge-cert { display: flex; align-items: center; gap: 4px; padding: 3px 10px; background: #fef9c3; color: #854d0e; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }

    .btn-group { display: flex; gap: 8px; }
    .btn-book { flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; border: none; border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 600; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: all 0.2s; text-decoration: none; }
    .btn-book:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(30,86,217,0.3); color: white; }
    .btn-view { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 14px; background: var(--blue-pale); color: var(--blue-primary); border: 1px solid rgba(30,86,217,0.15); border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 600; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: all 0.2s; text-decoration: none; white-space: nowrap; }
    .btn-view:hover { background: var(--blue-primary); color: white; }

    .alert-success { background: #f0fdf4; border: 1px solid #86efac; border-radius: var(--radius-sm); padding: 14px 18px; font-size: 0.875rem; color: #16a34a; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .empty-state { text-align: center; padding: 60px 20px; color: var(--gray-400); }
    .empty-state i { font-size: 3rem; margin-bottom: 12px; display: block; opacity: 0.3; }
    .pagination-wrapper { margin-top: 28px; display: flex; justify-content: center; }

    @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
    .tutor-card { animation: fadeUp 0.4s ease both; }

    /* MODAL */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center; padding: 20px; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
    .modal-overlay.open { opacity: 1; pointer-events: all; }
    .modal { background: white; border-radius: var(--radius); max-width: 680px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
    .modal-header { padding: 24px 28px 20px; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; gap: 16px; }
    .modal-avatar { width: 72px; height: 72px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-deep), var(--blue-primary)); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.4rem; font-weight: 700; flex-shrink: 0; overflow: hidden; }
    .modal-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .modal-name { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--blue-deep); }
    .modal-location { font-size: 0.82rem; color: var(--gray-400); margin-top: 3px; }
    .modal-close { margin-left: auto; width: 36px; height: 36px; border: none; background: var(--gray-100); border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1rem; color: var(--gray-600); transition: all 0.2s; flex-shrink: 0; }
    .modal-close:hover { background: var(--gray-200); }
    .modal-body { padding: 24px 28px; }
    .modal-section { margin-bottom: 20px; }
    .modal-section-title { font-size: 0.78rem; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 10px; }
    .modal-text { font-size: 0.875rem; color: var(--gray-600); line-height: 1.7; }
    .modal-footer { padding: 20px 28px; border-top: 1px solid var(--gray-100); display: flex; gap: 12px; }
    .modal-btn-book { flex: 1; padding: 12px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; border: none; border-radius: var(--radius-sm); font-size: 0.95rem; font-weight: 700; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: all 0.2s; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px; }
    .modal-btn-book:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(30,86,217,0.3); color: white; }
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .info-item { background: var(--gray-50); border-radius: var(--radius-sm); padding: 12px; }
    .info-label { font-size: 0.72rem; color: var(--gray-400); text-transform: uppercase; font-weight: 600; margin-bottom: 4px; }
    .info-value { font-size: 0.9rem; font-weight: 600; color: var(--gray-800); }
    .lang-tags { display: flex; flex-wrap: wrap; gap: 6px; }
    .lang-tag { padding: 3px 10px; background: var(--gray-100); color: var(--gray-600); border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
    .cv-link { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: var(--blue-pale); color: var(--blue-primary); border-radius: var(--radius-sm); font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: all 0.2s; }
    .cv-link:hover { background: var(--blue-primary); color: white; }
    .cert-grid { display: flex; flex-wrap: wrap; gap: 8px; }
    .cert-item { display: flex; align-items: center; gap: 6px; padding: 6px 12px; background: #fef9c3; color: #854d0e; border-radius: 20px; font-size: 0.78rem; font-weight: 600; text-decoration: none; }
    .cert-item:hover { background: #fef08a; }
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
        <a href="<?php echo e(route('student.dashboard')); ?>" class="nav-item"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="<?php echo e(route('student.lessons')); ?>" class="nav-item"><i class="bi bi-calendar3"></i> My Lessons</a>
        <a href="<?php echo e(route('student.tutors')); ?>" class="nav-item active"><i class="bi bi-people-fill"></i> Find Tutors</a>
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-item"><i class="bi bi-chat-dots-fill"></i> Messages</a>
        <div class="nav-section-label">Account</div>
        <a href="<?php echo e(route('profile.edit')); ?>" class="nav-item"><i class="bi bi-person-fill"></i> Profile</a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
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
    <div>
        <div class="top-nav-title">Find Tutors</div>
        <div class="top-nav-sub">Browse and book from our expert tutors</div>
    </div>
    <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <?php if(session('success')): ?>
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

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
    <?php if($tutors->count() > 0): ?>
        <div class="tutors-grid" id="tutorsGrid">
            <?php $__currentLoopData = $tutors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tutor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="tutor-card" data-name="<?php echo e(strtolower($tutor->name)); ?>"
                     data-subjects="<?php echo e(strtolower(implode(' ', $tutor->tutorProfile?->subjects ?? []))); ?>">

                    <div class="tutor-header">
                        <div class="tutor-avatar">
                            <?php if($tutor->tutorProfile?->profile_photo): ?>
                                <img src="<?php echo e(Storage::url($tutor->tutorProfile->profile_photo)); ?>" alt="<?php echo e($tutor->name); ?>">
                            <?php else: ?>
                                <?php echo e(strtoupper(substr($tutor->name, 0, 2))); ?>

                            <?php endif; ?>
                        </div>
                        <div class="tutor-header-info">
                            <div class="tutor-name"><?php echo e($tutor->name); ?></div>
                            <?php if($tutor->tutorProfile?->city || $tutor->tutorProfile?->country): ?>
                                <div class="tutor-location">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <?php echo e($tutor->tutorProfile?->city); ?><?php echo e($tutor->tutorProfile?->city && $tutor->tutorProfile?->country ? ', ' : ''); ?><?php echo e($tutor->tutorProfile?->country); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Subjects -->
                    <?php if($tutor->tutorProfile?->subjects && count($tutor->tutorProfile->subjects) > 0): ?>
                        <div class="subjects-list">
                            <?php $__currentLoopData = array_slice($tutor->tutorProfile->subjects, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="subject-tag"><?php echo e($subject); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if(count($tutor->tutorProfile->subjects) > 3): ?>
                                <span class="subject-tag">+<?php echo e(count($tutor->tutorProfile->subjects) - 3); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="subjects-list">
                            <span class="subject-tag">General Tutoring</span>
                        </div>
                    <?php endif; ?>

                    <div class="tutor-bio">
                        <?php echo e($tutor->tutorProfile?->bio ?? 'Experienced tutor ready to help you achieve your learning goals.'); ?>

                    </div>

                    <div class="tutor-meta">
                        <div class="tutor-rating"><i class="bi bi-star-fill"></i> 4.9</div>
                        <div class="tutor-rate">
                            <span>XAF <?php echo e(number_format(($tutor->tutorProfile?->hourly_rate ?? 20) * 600)); ?></span>/hr
                        </div>
                        <?php if($tutor->tutorProfile?->experience_years): ?>
                            <div class="tutor-exp">
                                <i class="bi bi-briefcase-fill"></i>
                                <?php echo e($tutor->tutorProfile->experience_years); ?>yr exp
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Badges -->
                    <div class="tutor-badges">
                        <?php if($tutor->tutorProfile?->cv_file): ?>
                            <span class="badge-cv"><i class="bi bi-file-earmark-check-fill"></i> CV Available</span>
                        <?php endif; ?>
                        <?php if($tutor->tutorProfile?->certifications && count($tutor->tutorProfile->certifications) > 0): ?>
                            <span class="badge-cert"><i class="bi bi-patch-check-fill"></i> <?php echo e(count($tutor->tutorProfile->certifications)); ?> Cert(s)</span>
                        <?php endif; ?>
                    </div>

                    <div class="btn-group">
                        <button class="btn-view" onclick="viewProfile(<?php echo e($tutor->id); ?>)">
                            <i class="bi bi-eye-fill"></i> Profile
                        </button>
                        <a href="<?php echo e(route('student.book', $tutor->id)); ?>" class="btn-book">
                            <i class="bi bi-calendar-plus"></i> Book
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="pagination-wrapper">
            <?php echo e($tutors->links()); ?>

        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <p>No tutors available yet.</p>
        </div>
    <?php endif; ?>
</div>

<!-- PROFILE MODAL -->
<div class="modal-overlay" id="profileModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-avatar" id="modalAvatar"></div>
            <div>
                <div class="modal-name" id="modalName"></div>
                <div class="modal-location" id="modalLocation"></div>
            </div>
            <button class="modal-close" onclick="closeModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body" id="modalBody">
            <div style="text-align:center;padding:20px;color:var(--gray-400);">
                <i class="bi bi-arrow-clockwise" style="font-size:1.5rem;"></i>
                <p>Loading profile...</p>
            </div>
        </div>
        <div class="modal-footer">
            <a href="#" class="modal-btn-book" id="modalBookBtn">
                <i class="bi bi-calendar-plus"></i> Book a Lesson
            </a>
        </div>
    </div>
</div>

<script>
    // Search filter
    document.getElementById('searchInput').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.tutor-card').forEach(card => {
            const name = card.dataset.name || '';
            const subjects = card.dataset.subjects || '';
            card.style.display = (name.includes(query) || subjects.includes(query)) ? '' : 'none';
        });
    });

    // Tutor profiles data from PHP
    const tutorProfiles = {
        <?php $__currentLoopData = $tutors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tutor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($tutor->id); ?>: {
            name: "<?php echo e(addslashes($tutor->name)); ?>",
            location: "<?php echo e(addslashes(($tutor->tutorProfile?->city ?? '') . ($tutor->tutorProfile?->city && $tutor->tutorProfile?->country ? ', ' : '') . ($tutor->tutorProfile?->country ?? ''))); ?>",
            photo: "<?php echo e($tutor->tutorProfile?->profile_photo ? Storage::url($tutor->tutorProfile->profile_photo) : ''); ?>",
            bio: "<?php echo e(addslashes($tutor->tutorProfile?->bio ?? 'No bio available.')); ?>",
            teaching_style: "<?php echo e(addslashes($tutor->tutorProfile?->teaching_style ?? '')); ?>",
            education: "<?php echo e(addslashes($tutor->tutorProfile?->education ?? '')); ?>",
            experience_years: "<?php echo e($tutor->tutorProfile?->experience_years ?? 0); ?>",
            hourly_rate: "XAF <?php echo e(number_format(($tutor->tutorProfile?->hourly_rate ?? 20) * 600)); ?>",
            subjects: <?php echo json_encode($tutor->tutorProfile?->subjects ?? ['General Tutoring']); ?>,
            languages: <?php echo json_encode($tutor->tutorProfile?->languages ?? []); ?>,
            cv_file: "<?php echo e($tutor->tutorProfile?->cv_file ? Storage::url($tutor->tutorProfile->cv_file) : ''); ?>",
            certifications: <?php echo json_encode(array_map(fn($c) => Storage::url($c), $tutor->tutorProfile?->certifications ?? [])); ?>,
            book_url: "<?php echo e(route('student.book', $tutor->id)); ?>",
            linkedin: "<?php echo e($tutor->tutorProfile?->linkedin ?? ''); ?>",
        },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    };

    function viewProfile(tutorId) {
        const t = tutorProfiles[tutorId];
        if (!t) return;

        // Set header
        const avatar = document.getElementById('modalAvatar');
        if (t.photo) {
            avatar.innerHTML = `<img src="${t.photo}" style="width:100%;height:100%;object-fit:cover;">`;
        } else {
            avatar.textContent = t.name.substring(0, 2).toUpperCase();
        }
        document.getElementById('modalName').textContent = t.name;
        document.getElementById('modalLocation').innerHTML = t.location ? `<i class="bi bi-geo-alt-fill"></i> ${t.location}` : '';
        document.getElementById('modalBookBtn').href = t.book_url;

        // Build body
        let body = '';

        // Info grid
        body += `<div class="modal-section">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Hourly Rate</div>
                    <div class="info-value">${t.hourly_rate}/hr</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Experience</div>
                    <div class="info-value">${t.experience_years} year(s)</div>
                </div>
                ${t.education ? `<div class="info-item" style="grid-column:1/-1;">
                    <div class="info-label">Education</div>
                    <div class="info-value">${t.education}</div>
                </div>` : ''}
            </div>
        </div>`;

        // Subjects
        if (t.subjects.length > 0) {
            body += `<div class="modal-section">
                <div class="modal-section-title">Subjects</div>
                <div class="subjects-list">
                    ${t.subjects.map(s => `<span class="subject-tag">${s}</span>`).join('')}
                </div>
            </div>`;
        }

        // Bio
        if (t.bio) {
            body += `<div class="modal-section">
                <div class="modal-section-title">About</div>
                <div class="modal-text">${t.bio}</div>
            </div>`;
        }

        // Teaching style
        if (t.teaching_style) {
            body += `<div class="modal-section">
                <div class="modal-section-title">Teaching Style</div>
                <div class="modal-text">${t.teaching_style}</div>
            </div>`;
        }

        // Languages
        if (t.languages.length > 0) {
            body += `<div class="modal-section">
                <div class="modal-section-title">Languages</div>
                <div class="lang-tags">
                    ${t.languages.map(l => `<span class="lang-tag">${l}</span>`).join('')}
                </div>
            </div>`;
        }

        // CV
        if (t.cv_file) {
            body += `<div class="modal-section">
                <div class="modal-section-title">CV / Resume</div>
                <a href="${t.cv_file}" target="_blank" class="cv-link">
                    <i class="bi bi-file-earmark-pdf-fill"></i> View CV
                </a>
            </div>`;
        }

        // Certifications
        if (t.certifications.length > 0) {
            body += `<div class="modal-section">
                <div class="modal-section-title">Certifications</div>
                <div class="cert-grid">
                    ${t.certifications.map((c, i) => `<a href="${c}" target="_blank" class="cert-item">
                        <i class="bi bi-patch-check-fill"></i> Certificate ${i + 1}
                    </a>`).join('')}
                </div>
            </div>`;
        }

        // LinkedIn
        if (t.linkedin) {
            body += `<div class="modal-section">
                <a href="${t.linkedin}" target="_blank" class="cv-link" style="background:#e8f4fd;color:#0077b5;">
                    <i class="bi bi-linkedin"></i> View LinkedIn
                </a>
            </div>`;
        }

        document.getElementById('modalBody').innerHTML = body;
        document.getElementById('profileModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('profileModal').classList.remove('open');
        document.body.style.overflow = '';
    }

    // Close on overlay click
    document.getElementById('profileModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/student/tutors.blade.php ENDPATH**/ ?>