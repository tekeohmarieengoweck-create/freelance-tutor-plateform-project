<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — LearnHub</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');


    :root {
        --dark-900: #060606;
        --dark-800: #0e0e0e;
        --dark-700: #161616;
        --dark-600: #202020;
        --gold: #c9942a;
        --gold-light: #e8b84b;
        --gold-dim: rgba(201,148,42,0.1);
        --gold-border: rgba(201,148,42,0.18);
        --white: #ffffff;
        --gray-300: #d4d4d4;
        --gray-400: #a3a3a3;
        --gray-600: #737373;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { height: 100%; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--dark-900);
        color: var(--white);
        display: flex;
        min-height: 100vh;
    }

    /* -- LEFT PANEL -- */
    .left-panel {
        flex: 1;
        background: var(--dark-900);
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

    .left-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(201,148,42,0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(201,148,42,0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        mask-image: radial-gradient(ellipse at center, black 20%, transparent 70%);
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
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--dark-900);
        font-size: 1rem;
    }

    .brand-text {
        font-family: 'Cinzel', serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--gold-light);
        letter-spacing: 0.05em;
    }

    .left-heading {
        font-family: 'Cinzel', serif;
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--white);
        line-height: 1.2;
        margin-bottom: 16px;
    }

    .left-heading .gold-text {
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .left-sub {
        font-size: 0.95rem;
        color: var(--gray-400);
        line-height: 1.7;
        margin-bottom: 40px;
    }

    .perks {
        display: flex;
        flex-direction: column;
        gap: 14px;
        text-align: left;
    }

    .perk-item {
        display: flex;
        align-items: center;
        gap: 14px;
        background: var(--dark-700);
        border: 1px solid var(--gold-border);
        border-radius: 12px;
        padding: 14px 18px;
    }

    .perk-icon {
        width: 36px; height: 36px;
        border-radius: 9px;
        background: var(--gold-dim);
        display: flex; align-items: center; justify-content: center;
        color: var(--gold-light);
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .perk-text {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--gray-300);
    }

    .perk-sub {
        font-size: 0.75rem;
        color: var(--gray-600);
        margin-top: 2px;
    }

    /* -- RIGHT PANEL -- */
    .right-panel {
        width: 520px;
        flex-shrink: 0;
        background: var(--dark-800);
        border-left: 1px solid rgba(255,255,255,0.05);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 50px 48px;
        overflow-y: auto;
    }

    .form-header { margin-bottom: 28px; }

    .form-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--gold-dim);
        border: 1px solid var(--gold-border);
        border-radius: 50px;
        padding: 4px 12px;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--gold);
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .form-title {
        font-family: 'Cinzel', serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 6px;
    }

    .form-subtitle {
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    .form-subtitle a {
        color: var(--gold);
        text-decoration: none;
        font-weight: 600;
    }

    .form-subtitle a:hover { color: var(--gold-light); }

    /* -- ROLE SELECTOR --*/
    .role-selector {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 24px;
    }

    .role-option {
        position: relative;
    }

    .role-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 0; height: 0;
    }

    .role-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 16px 12px;
        background: var(--dark-700);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .role-label:hover {
        border-color: var(--gold-border);
        background: var(--dark-600);
    }

    .role-option input:checked + .role-label {
        border-color: rgba(201,148,42,0.5);
        background: var(--gold-dim);
        box-shadow: 0 0 0 1px rgba(201,148,42,0.2);
    }

    .role-emoji { font-size: 1.5rem; }

    .role-name {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--white);
    }

    .role-desc-small {
        font-size: 0.72rem;
        color: var(--gray-600);
    }

    /* -- FORM -- */
    .form-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .form-group { margin-bottom: 18px; }

    .form-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gray-400);
        margin-bottom: 7px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .input-wrapper { position: relative; }

    .input-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-600);
        font-size: 0.875rem;
        transition: color 0.2s;
        pointer-events: none;
    }

    .form-input {
        width: 100%;
        background: var(--dark-700);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 10px;
        padding: 12px 14px 12px 40px;
        color: var(--white);
        font-size: 0.875rem;
        font-family: 'DM Sans', sans-serif;
        transition: all 0.2s;
        outline: none;
    }

    .form-input:focus {
        border-color: rgba(201,148,42,0.4);
        background: var(--dark-600);
        box-shadow: 0 0 0 3px rgba(201,148,42,0.08);
    }

    .form-input::placeholder { color: var(--gray-600); }

    .toggle-password {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-600);
        cursor: pointer;
        font-size: 0.875rem;
        background: none;
        border: none;
        padding: 0;
        transition: color 0.2s;
    }

    .toggle-password:hover { color: var(--gold); }

    .field-error {
        font-size: 0.75rem;
        color: #f87171;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .alert-error {
        background: rgba(239,68,68,0.08);
        border: 1px solid rgba(239,68,68,0.2);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.85rem;
        color: #fca5a5;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    /* -- TERMS -- */
    .terms-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 22px;
    }

    .terms-row input[type="checkbox"] {
        width: 16px; height: 16px;
        accent-color: var(--gold);
        margin-top: 2px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .terms-text {
        font-size: 0.82rem;
        color: var(--gray-600);
        line-height: 1.5;
    }

    .terms-text a {
        color: var(--gold);
        text-decoration: none;
        font-weight: 600;
    }

    /* -- SUBMIT -- */
    .btn-submit {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--dark-900);
        font-size: 0.95rem;
        font-weight: 700;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 4px 16px rgba(201,148,42,0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(201,148,42,0.4);
    }

    .login-prompt {
        text-align: center;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.05);
        font-size: 0.875rem;
        color: var(--gray-600);
    }

    .login-prompt a {
        color: var(--gold);
        font-weight: 600;
        text-decoration: none;
    }

    .login-prompt a:hover { color: var(--gold-light); }

    .section-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--gray-600);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 10px;
        margin-top: 4px;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .right-panel { animation: fadeUp 0.5s ease both; }
    .left-content { animation: fadeUp 0.5s 0.1s ease both; }
</style>


</head>
<body>


<!-- LEFT PANEL -->
<div class="left-panel">
    <div class="left-grid"></div>
    <div class="left-content">
        <a href="/" class="brand">
            <div class="brand-icon"><i class="bi bi-mortarboard-fill"></i></div>
            <span class="brand-text">LearnHub</span>
        </a>

        <h1 class="left-heading">
            Join <span class="gold-text">LearnHub</span><br>Today
        </h1>
        <p class="left-sub">Start your premium learning journey. Connect with expert tutors or share your knowledge with students worldwide.</p>

        <div class="perks">
            <div class="perk-item">
                <div class="perk-icon"><i class="bi bi-shield-check-fill"></i></div>
                <div>
                    <div class="perk-text">Verified & Safe</div>
                    <div class="perk-sub">All tutors are background-checked</div>
                </div>
            </div>
            <div class="perk-item">
                <div class="perk-icon"><i class="bi bi-calendar-check-fill"></i></div>
                <div>
                    <div class="perk-text">Flexible Scheduling</div>
                    <div class="perk-sub">Book lessons at your convenience</div>
                </div>
            </div>
            <div class="perk-item">
                <div class="perk-icon"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <div class="perk-text">Secure Payments</div>
                    <div class="perk-sub">Safe and transparent transactions</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RIGHT PANEL -->
<div class="right-panel">
    <div class="form-header">
        <div class="form-tag"><i class="bi bi-person-plus-fill"></i> Free Account</div>
        <h2 class="form-title">Create Account</h2>
        <p class="form-subtitle">Already have an account? <a href="{{ route('login') }}">Sign in here</a></p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0; margin-top:1px;"></i>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Role Selector -->
        <div class="section-label">I want to join as</div>
        <div class="role-selector">
            <div class="role-option">
                <input type="radio" name="role" id="role_student" value="student" {{ old('role', 'student') == 'student' ? 'checked' : '' }}>
                <label class="role-label" for="role_student">
                    <span class="role-emoji">🎓</span>
                    <span class="role-name">Student</span>
                    <span class="role-desc-small">I want to learn</span>
                </label>
            </div>
            <div class="role-option">
                <input type="radio" name="role" id="role_tutor" value="tutor" {{ old('role') == 'tutor' ? 'checked' : '' }}>
                <label class="role-label" for="role_tutor">
                    <span class="role-emoji">👨‍🏫</span>
                    <span class="role-name">Tutor</span>
                    <span class="role-desc-small">I want to teach</span>
                </label>
            </div>
        </div>

        <!-- Name Row -->
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <div class="input-wrapper">
                    <i class="bi bi-person-fill input-icon"></i>
                    <input type="text" id="name" name="name" class="form-input" placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                </div>
                @error('name')
                    <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="phone">Phone (optional)</label>
    
                <div class="input-wrapper">
                    <i class="bi bi-telephone-fill input-icon"></i>
                    <input type="tel" id="phone" name="phone" class="form-input" placeholder="+1 234 567" value="{{ old('phone') }}">
                </div>
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <div class="input-wrapper">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" id="email" name="email" class="form-input" placeholder="you@example.com" value="{{ old('email') }}" required>
            </div>
            @error('email')
                <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
            @enderror
        </div>

        <!-- Password Row -->
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrapper">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Min 8 chars" required>
                    <button type="button" class="toggle-password" onclick="togglePass('password','eye1')">
                        <i class="bi bi-eye-fill" id="eye1"></i>
                    </button>
                </div>
                @error('password')
                    <div class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm</label>
                <div class="input-wrapper">
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Repeat password" required>
                    <button type="button" class="toggle-password" onclick="togglePass('password_confirmation','eye2')">
                        <i class="bi bi-eye-fill" id="eye2"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-submit">
            <i class="bi bi-rocket-takeoff-fill"></i> Create My Account
        </button>
    </form>

    <div class="login-prompt">
        Already have an account? <a href="{{ route('login') }}">Sign in →</a>
    </div>
</div>

<script>
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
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
</html>