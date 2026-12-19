
<?php $__env->startSection('title', 'Book a Lesson'); ?>

<?php $__env->startSection('content'); ?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --blue-deep: #0a1628;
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
        --radius: 16px;
        --radius-sm: 10px;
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
    .nav-item.active { background: linear-gradient(135deg, var(--blue-primary), #2563eb); color: white; }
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

    .page-grid { display: grid; grid-template-columns: 1fr 360px; gap: 24px; max-width: 1100px; }

    .tutor-profile-card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); padding: 28px; box-shadow: var(--shadow-sm); height: fit-content; position: sticky; top: calc(var(--topnav-h) + 32px); }
    .tutor-avatar-lg { width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, var(--blue-deep), var(--blue-primary)); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.6rem; font-weight: 700; margin: 0 auto 16px; }
    .tutor-profile-name { font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 700; color: var(--blue-deep); text-align: center; margin-bottom: 4px; }
    .tutor-profile-subject { font-size: 0.85rem; color: var(--blue-primary); font-weight: 600; text-align: center; margin-bottom: 16px; }
    .tutor-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
    .tutor-stat { background: var(--gray-50); border-radius: var(--radius-sm); padding: 12px; text-align: center; }
    .tutor-stat-value { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; color: var(--blue-deep); }
    .tutor-stat-label { font-size: 0.72rem; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.05em; margin-top: 2px; }
    .tutor-bio-text { font-size: 0.85rem; color: var(--gray-600); line-height: 1.7; }

    .price-summary { background: var(--blue-pale); border: 1px solid rgba(30,86,217,0.15); border-radius: var(--radius-sm); padding: 16px; margin-top: 20px; }
    .price-row { display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--gray-600); margin-bottom: 8px; }
    .price-row:last-child { margin-bottom: 0; font-weight: 700; color: var(--blue-deep); font-size: 1rem; border-top: 1px solid rgba(30,86,217,0.15); padding-top: 8px; margin-top: 4px; }

    .booking-form-card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); padding: 32px; box-shadow: var(--shadow-sm); }
    .form-section-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 600; color: var(--blue-deep); margin-bottom: 24px; padding-bottom: 12px; border-bottom: 1px solid var(--gray-100); }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--gray-600); margin-bottom: 8px; letter-spacing: 0.04em; text-transform: uppercase; }
    .form-input, .form-select, .form-textarea { width: 100%; padding: 12px 14px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius-sm); font-size: 0.9rem; font-family: 'DM Sans', sans-serif; color: var(--gray-800); outline: none; transition: all 0.2s; }
    .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--blue-accent); background: white; box-shadow: 0 0 0 3px rgba(96,165,250,0.1); }
    .form-textarea { resize: vertical; min-height: 100px; }

    .duration-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
    .duration-option input { display: none; }
    .duration-label { display: block; text-align: center; padding: 12px 8px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius-sm); cursor: pointer; transition: all 0.2s; font-size: 0.82rem; font-weight: 600; color: var(--gray-600); }
    .duration-label:hover { border-color: var(--blue-accent); color: var(--blue-primary); background: var(--blue-pale); }
    .duration-option input:checked + .duration-label { background: var(--blue-primary); border-color: var(--blue-primary); color: white; box-shadow: 0 4px 12px rgba(30,86,217,0.3); }
    .duration-minutes { font-size: 1rem; font-weight: 700; display: block; }
    .duration-price { font-size: 0.72rem; margin-top: 2px; opacity: 0.8; }

    .field-error { font-size: 0.78rem; color: #ef4444; margin-top: 5px; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #dc2626; margin-bottom: 20px; display: flex; gap: 10px; }

    .payment-section { background: var(--gray-50); border-radius: var(--radius-sm); padding: 20px; margin-top: 8px; border: 1px solid var(--gray-200); }
    .payment-title { font-size: 0.9rem; font-weight: 600; color: var(--gray-800); margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }

    .mobile-money-logos { display: flex; gap: 12px; margin-bottom: 14px; }
    .momo-badge { padding: 8px 16px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; }
    .momo-mtn { background: #ffcc00; color: #1a1a1a; }
    .momo-orange { background: #ff6600; color: white; }

    .secure-badge { display: flex; align-items: center; gap: 6px; font-size: 0.75rem; color: var(--gray-400); margin-top: 12px; }

    .btn-confirm { width: 100%; padding: 15px; background: linear-gradient(135deg, var(--blue-primary), var(--blue-light)); color: white; border: none; border-radius: var(--radius-sm); font-size: 1rem; font-weight: 700; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: all 0.2s; margin-top: 20px; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .btn-confirm:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(30,86,217,0.3); }

    .back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--gray-400); text-decoration: none; font-size: 0.875rem; margin-bottom: 20px; transition: color 0.2s; }
    .back-link:hover { color: var(--blue-primary); }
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
        <a href="#" class="nav-item"><i class="bi bi-calendar3"></i> My Lessons</a>
        <a href="<?php echo e(route('student.tutors')); ?>" class="nav-item active"><i class="bi bi-people-fill"></i> Find Tutors</a>
        <a href="#" class="nav-item"><i class="bi bi-chat-dots-fill"></i> Messages</a>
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
        <div class="top-nav-title">Book a Lesson</div>
        <div class="top-nav-sub">with <?php echo e($tutor->name); ?></div>
    </div>
    <div class="nav-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></div>
</div>

<!-- MAIN -->
<div class="main-content">
    <a href="<?php echo e(route('student.tutors')); ?>" class="back-link">
        <i class="bi bi-arrow-left"></i> Back to Tutors
    </a>

    <?php if($errors->any()): ?>
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div><?php echo e($errors->first()); ?></div>
        </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 16px;font-size:0.875rem;color:#16a34a;margin-bottom:20px;display:flex;gap:10px;">
            <i class="bi bi-check-circle-fill"></i>
            <div><?php echo e(session('success')); ?></div>
        </div>
    <?php endif; ?>

    <div class="page-grid">

        <!-- BOOKING FORM -->
        <div class="booking-form-card">
            <div class="form-section-title">
                <i class="bi bi-calendar-plus" style="color:var(--blue-primary);margin-right:8px;"></i>
                Lesson Details
            </div>

            <form method="POST" action="<?php echo e(route('student.book.store', $tutor->id)); ?>" id="bookingForm">
                <?php echo csrf_field(); ?>

                <!-- Subject -->
                <div class="form-group">
                    <label class="form-label">Subject / Topic</label>
                    <input type="text" name="subject" class="form-input"
                        placeholder="e.g. Calculus, Essay Writing, Python..."
                        value="<?php echo e(old('subject')); ?>" required>
                    <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label">What do you need help with?</label>
                    <textarea name="description" class="form-textarea"
                        placeholder="Describe what you'd like to learn or focus on in this session..."><?php echo e(old('description')); ?></textarea>
                </div>

                <!-- Date & Time -->
                <div class="form-group">
                    <label class="form-label">Preferred Date & Time</label>
                    <input type="datetime-local" name="scheduled_at" class="form-input"
                        value="<?php echo e(old('scheduled_at')); ?>" required
                        min="<?php echo e(now()->addHours(2)->format('Y-m-d\TH:i')); ?>">
                    <?php $__errorArgs = ['scheduled_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Duration -->
                <div class="form-group">
                    <label class="form-label">Session Duration</label>
                    <div class="duration-grid">
                        <?php $hourlyRate = $tutor->tutorProfile?->hourly_rate ?? 20; ?>
                        <?php $__currentLoopData = [30, 60, 90, 120]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mins): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="duration-option">
                                <input type="radio" name="duration_minutes" id="dur_<?php echo e($mins); ?>"
                                    value="<?php echo e($mins); ?>" <?php echo e(old('duration_minutes', 60) == $mins ? 'checked' : ''); ?>>
                                <label class="duration-label" for="dur_<?php echo e($mins); ?>">
                                    <span class="duration-minutes"><?php echo e($mins); ?>min</span>
                                    <span class="duration-price">XAF <?php echo e(number_format(($hourlyRate / 60) * $mins * 600, 0)); ?></span>
                                </label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php $__errorArgs = ['duration_minutes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Payment -->
                <div class="form-section-title" style="margin-top: 28px;">
                    <i class="bi bi-phone-fill" style="color:var(--blue-primary);margin-right:8px;"></i>
                    Payment via Mobile Money
                </div>

                <div class="payment-section">
                    <div class="payment-title">
                        <i class="bi bi-phone-fill"></i> Mobile Money Payment
                    </div>
                    <div class="mobile-money-logos">
                        <span class="momo-badge momo-mtn">MTN MoMo</span>
                        <span class="momo-badge momo-orange">Orange Money</span>
                    </div>
                    <p style="font-size:0.85rem;color:var(--gray-600);margin-bottom:14px;">
                        After confirming your booking, you will be redirected to Notchpay to complete your payment securely via MTN MoMo or Orange Money.
                    </p>
                    <div class="secure-badge">
                        <i class="bi bi-shield-lock-fill" style="color:#16a34a;"></i>
                        Secured by Notchpay — your money is held safely until your lesson is complete
                    </div>
                </div>

                <button type="submit" class="btn-confirm">
                    <i class="bi bi-phone-fill"></i>
                    Confirm & Pay via Mobile Money — XAF <span id="totalPrice"><?php echo e(number_format($hourlyRate * 600, 0)); ?></span>
                </button>
            </form>
        </div>

        <!-- TUTOR PROFILE SIDEBAR -->
        <div>
            <div class="tutor-profile-card">
                <div class="tutor-avatar-lg"><?php echo e(strtoupper(substr($tutor->name, 0, 2))); ?></div>
                <div class="tutor-profile-name"><?php echo e($tutor->name); ?></div>
                <div class="tutor-profile-subject"><?php echo e($tutor->tutorProfile?->subject ?? 'General Tutoring'); ?></div>

                <div class="tutor-stats">
                    <div class="tutor-stat">
                        <div class="tutor-stat-value">4.9★</div>
                        <div class="tutor-stat-label">Rating</div>
                    </div>
                    <div class="tutor-stat">
                        <div class="tutor-stat-value">XAF <?php echo e(number_format(($tutor->tutorProfile?->hourly_rate ?? 20) * 600)); ?></div>
                        <div class="tutor-stat-label">Per Hour</div>
                    </div>
                </div>

                <div class="tutor-bio-text">
                    <?php echo e($tutor->tutorProfile?->bio ?? 'Experienced and passionate tutor dedicated to helping students achieve their learning goals.'); ?>

                </div>

                <div class="price-summary">
                    <div class="price-row">
                        <span>Rate</span>
                        <span>XAF <?php echo e(number_format(($tutor->tutorProfile?->hourly_rate ?? 20) * 600)); ?>/hr</span>
                    </div>
                    <div class="price-row">
                        <span>Duration</span>
                        <span id="summaryDuration">60 min</span>
                    </div>
                    <div class="price-row">
                        <span>Total</span>
                        <span>XAF <span id="summaryTotal"><?php echo e(number_format($hourlyRate * 600, 0)); ?></span></span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const hourlyRate = <?php echo e($tutor->tutorProfile?->hourly_rate ?? 20); ?>;

    document.querySelectorAll('input[name="duration_minutes"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const mins = parseInt(this.value);
            const total = Math.round((hourlyRate / 60) * mins * 600);
            document.getElementById('totalPrice').textContent = total.toLocaleString();
            document.getElementById('summaryTotal').textContent = total.toLocaleString();
            document.getElementById('summaryDuration').textContent = mins + ' min';
        });
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/student/book.blade.php ENDPATH**/ ?>