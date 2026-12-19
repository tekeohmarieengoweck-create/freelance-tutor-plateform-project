<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — LearnHub</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }


    body {
        font-family: 'DM Sans', sans-serif;
        background: #060606;
        color: #ffffff;
        display: flex;
        min-height: 100vh;
    }

    .left-panel {
        flex: 1;
        background: #060606;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 60px;
        position: relative;
        overflow: hidden;
    }

    .left-panel::before {
        content: '';
        position: absolute;
        top: -100px; left: -100px;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(201,148,42,0.07) 0%, transparent 70%);
        pointer-events: none;
    }

    .left-content {
        position: relative;
        z-index: 1;
        text-align: center;
        max-width: 440px;
    }

    .brand {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 50px;
        text-decoration: none;
    }

    .brand-icon {
        width: 38px; height: 38px;
        background: linear-gradient(135deg, #c9942a, #e8b84b);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: #060606;
        font-size: 1rem;
    }

    .brand-text {
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: #e8b84b;
        letter-spacing: 0.05em;
    }

    .left-heading {
        font-family: 'Cinzel', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.2;
        margin-bottom: 16px;
    }

    .gold-text { color: #e8b84b; }

    .left-sub {
        font-size: 0.95rem;
        color: #a3a3a3;
        line-height: 1.7;
        margin-bottom: 40px;
    }

    .testimonial {
        background: #161616;
        border: 1px solid rgba(201,148,42,0.18);
        border-radius: 16px;
        padding: 24px 28px;
        text-align: left;
    }

    .testimonial-text {
        font-size: 0.9rem;
        color: #d4d4d4;
        line-height: 1.7;
        font-style: italic;
        margin-bottom: 16px;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .testimonial-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c9942a, #e8b84b);
        display: flex; align-items: center; justify-content: center;
        color: #060606;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .testimonial-name { font-size: 0.85rem; font-weight: 600; color: #ffffff; }
    .testimonial-role { font-size: 0.75rem; color: #c9942a; }
    .stars { color: #e8b84b; font-size: 0.75rem; margin-left: auto; }

    .right-panel {
        width: 480px;
        flex-shrink: 0;
        background: #0e0e0e;
        border-left: 1px solid rgba(255,255,255,0.05);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px 48px;
    }

    .form-header { margin-bottom: 36px; }

    .form-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(201,148,42,0.1);
        border: 1px solid rgba(201,148,42,0.18);
        border-radius: 50px;
        padding: 4px 12px;
        font-size: 0.72rem;
        font-weight: 600;
        color: #c9942a;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .form-title {
        font-family: 'Cinzel', serif;
        font-size: 1.7rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 6px;
    }

    .form-subtitle { font-size: 0.875rem; color: #737373; }
    .form-subtitle a { color: #c9942a; text-decoration: none; font-weight: 600; }

    .form-group { margin-bottom: 20px; }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #a3a3a3;
        margin-bottom: 8px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .input-wrapper { position: relative; }

    .input-icon {
        position: absolute;
        left: 14px; top: 50%;
        transform: translateY(-50%);
        color: #737373;
        font-size: 0.9rem;
        pointer-events: none;
    }

    .form-input {
        width: 100%;
        background: #161616;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 10px;
        padding: 13px 14px 13px 42px;
        color: #ffffff;
        font-size: 0.9rem;
        font-family: 'DM Sans', sans-serif;
        transition: all 0.2s;
        outline: none;
    }

    .form-input:focus {
        border-color: rgba(201,148,42,0.4);
        background: #202020;
        box-shadow: 0 0 0 3px rgba(201,148,42,0.08);
    }

    .form-input::placeholder { color: #737373; }

    .toggle-password {
        position: absolute;
        right: 14px; top: 50%;
        transform: translateY(-50%);
        color: #737373;
        cursor: pointer;
        font-size: 0.9rem;
        background: none;
        border: none;
        padding: 0;
    }

    .form-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        color: #a3a3a3;
    }

    .checkbox-label input { width: 16px; height: 16px; accent-color: #c9942a; }
    .forgot-link { font-size: 0.82rem; color: #c9942a; text-decoration: none; font-weight: 600; }

    .btn-submit {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #c9942a, #e8b84b);
        color: #060606;
        font-size: 0.95rem;
        font-weight: 700;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(201,148,42,0.4); }

    .alert-error {
        background: rgba(239,68,68,0.08);
        border: 1px solid rgba(239,68,68,0.2);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.85rem;
        color: #fca5a5;
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
    }

    .alert-success {
        background: rgba(22,163,74,0.08);
        border: 1px solid rgba(22,163,74,0.2);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.85rem;
        color: #86efac;
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
    }

    .field-error { font-size: 0.78rem; color: #f87171; margin-top: 6px; }

    .divider { display: flex; align-items: center; gap: 14px; margin: 24px 0; }
    .divider-line { flex: 1; height: 1px; background: rgba(255,255,255,0.06); }
    .divider-text { font-size: 0.75rem; color: #737373; }

    .register-prompt { text-align: center; font-size: 0.875rem; color: #737373; }
    .register-prompt a { color: #c9942a; font-weight: 600; text-decoration: none; }
</style>


</head>
<body>


<div class="left-panel">
    <div class="left-content">
        <a href="/" class="brand">
            <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <span class="brand-text">LearnHub</span>
        </a>
        <h1 class="left-heading">Welcome Back to<br><span class="gold-text">LearnHub</span></h1>
        <p class="left-sub">Your premium learning journey continues here. Connect with expert tutors and achieve your goals.</p>
        <div class="testimonial">
            <p class="testimonial-text">"LearnHub completely transformed how I learn. My tutor helped me go from struggling to top of my class in just 3 months!"</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">SM</div>
                <div>
                    <div class="testimonial-name">Sarah M.</div>
                    <div class="testimonial-role">Student</div>
                </div>
                <div class="stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="right-panel">
    <div class="form-header">
        <div class="form-tag"><i class="bi bi-lock-fill"></i> Secure Login</div>
        <h2 class="form-title">Sign In</h2>
        <p class="form-subtitle">Don't have an account? <a href="<?php echo e(route('register')); ?>">Create one free</a></p>
    </div>

    <?php if(session('status')): ?>
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <?php echo e(session('status')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div><?php echo e($errors->first()); ?></div>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <div class="input-wrapper">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" id="email" name="email" class="form-input"
                    placeholder="you@example.com" value="<?php echo e(old('email')); ?>" required autofocus>
            </div>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <div class="input-wrapper">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" id="password" name="password" class="form-input"
                    placeholder="Enter your password" required>
                <button type="button" class="toggle-password" onclick="togglePassword()">
                    <i class="bi bi-eye-fill" id="eye-icon"></i>
                </button>
            </div>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-row">
            <label class="checkbox-label">
                <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                Remember me
            </label>
            <?php if(Route::has('password.request')): ?>
                <a href="<?php echo e(route('password.request')); ?>" class="forgot-link">Forgot password?</a>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-submit">
            <i class="bi bi-box-arrow-in-right"></i> Sign In to LearnHub
        </button>
    </form>

    <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">New to LearnHub?</span>
        <div class="divider-line"></div>
    </div>

    <div class="register-prompt">
        Don't have an account? <a href="<?php echo e(route('register')); ?>">Create a free account →</a>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash-fill';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye-fill';
        }
    }
</script>


</body>
</html><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/auth/login.blade.php ENDPATH**/ ?>