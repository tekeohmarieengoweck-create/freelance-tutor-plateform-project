<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub — Premium Tutoring Platform</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=DM+Sans:wght@300;400;500;600&display=swap');


    :root {
        --dark-900: #25284d;
        --dark-800: #0e0e0e;
        --dark-700: #161616;
        --dark-600: #202020;
        --dark-500: #2a2a2a;
        --gold: #c9942a;
        --gold-light: #e8b84b;
        --gold-pale: #fdf6e3;
        --gold-dim: rgba(201,148,42,0.1);
        --gold-border: rgba(201,148,42,0.18);
        --white: #ffffff;
        --gray-300: #d4d4d4;
        --gray-400: #a3a3a3;
        --gray-600: #737373;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    html { scroll-behavior: smooth; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--dark-900);
        color: var(--white);
        overflow-x: hidden;
    }

    /* -- NAVBAR -- */
    .navbar {
        position: fixed;
        top: 0; left: 0; right: 0;
        z-index: 1000;
        padding: 18px 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(6,6,6,0.85);
        backdrop-filter: blur(16px);
        border-bottom: 1px solid var(--gold-border);
        transition: all 0.3s;
    }

    .nav-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }

    .nav-logo-icon {
        width: 34px; height: 34px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: var(--dark-900);
        font-size: 0.9rem;
    }

    .nav-logo-text {
        font-family: 'Cinzel', serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--gold-light);
        letter-spacing: 0.05em;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 36px;
        list-style: none;
    }

    .nav-links a {
        color: var(--gray-400);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: color 0.2s;
        letter-spacing: 0.02em;
    }

    .nav-links a:hover { color: var(--gold-light); }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn-outline {
        padding: 9px 22px;
        border: 1px solid var(--gold-border);
        border-radius: 50px;
        color: var(--gold-light);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s;
        background: transparent;
    }

    .btn-outline:hover {
        background: var(--gold-dim);
        border-color: rgba(201,148,42,0.4);
        color: var(--gold-light);
    }

    .btn-gold {
        padding: 9px 22px;
        border-radius: 50px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--dark-900);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 700;
        transition: all 0.2s;
        box-shadow: 0 4px 14px rgba(201,148,42,0.25);
    }

    .btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(201,148,42,0.4);
        color: var(--dark-900);
    }

    /* -- HERO -- */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 120px 60px 80px;
        position: relative;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 80% 60% at 50% 0%, rgba(201,148,42,0.08) 0%, transparent 60%),
            radial-gradient(ellipse 50% 40% at 20% 80%, rgba(201,148,42,0.05) 0%, transparent 50%),
            radial-gradient(ellipse 40% 30% at 80% 70%, rgba(201,148,42,0.04) 0%, transparent 50%);
        pointer-events: none;
    }

    .hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(201,148,42,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(201,148,42,0.04) 1px, transparent 1px);
        background-size: 60px 60px;
        pointer-events: none;
        mask-image: radial-gradient(ellipse at center, black 20%, transparent 70%);
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--gold-dim);
        border: 1px solid var(--gold-border);
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gold-light);
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 28px;
        animation: fadeUp 0.6s ease both;
    }

    .hero-tag i { font-size: 0.7rem; }

    .hero h1 {
        font-family: 'Cinzel', serif;
        font-size: clamp(2.8rem, 6vw, 5rem);
        font-weight: 900;
        line-height: 1.1;
        letter-spacing: 0.02em;
        margin-bottom: 24px;
        animation: fadeUp 0.6s 0.1s ease both;
    }

    .hero h1 .gold-text {
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero p {
        font-size: 1.1rem;
        color: var(--gray-400);
        line-height: 1.7;
        max-width: 560px;
        margin: 0 auto 40px;
        font-weight: 400;
        animation: fadeUp 0.6s 0.2s ease both;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
        animation: fadeUp 0.6s 0.3s ease both;
    }

    .btn-hero-gold {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 32px;
        border-radius: 50px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--dark-900);
        text-decoration: none;
        font-size: 1rem;
        font-weight: 700;
        transition: all 0.2s;
        box-shadow: 0 6px 24px rgba(201,148,42,0.3);
    }

    .btn-hero-gold:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 36px rgba(201,148,42,0.45);
        color: var(--dark-900);
    }

    .btn-hero-outline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 32px;
        border-radius: 50px;
        background: transparent;
        color: var(--white);
        text-decoration: none;
        font-size: 1rem;
        font-weight: 600;
        border: 1px solid rgba(255,255,255,0.15);
        transition: all 0.2s;
    }

    .btn-hero-outline:hover {
        background: rgba(255,255,255,0.06);
        border-color: rgba(255,255,255,0.3);
        color: var(--white);
        transform: translateY(-3px);
    }

    .hero-stats {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 48px;
        margin-top: 64px;
        padding-top: 48px;
        border-top: 1px solid rgba(255,255,255,0.06);
        animation: fadeUp 0.6s 0.4s ease both;
    }

    .hero-stat-value {
        font-family: 'Cinzel', serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--gold-light);
    }

    .hero-stat-label {
        font-size: 0.8rem;
        color: var(--gray-600);
        margin-top: 2px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .hero-stat-divider {
        width: 1px;
        height: 48px;
        background: rgba(255,255,255,0.08);
    }

    /* -- HOW IT WORKS -- */
    .section {
        padding: 100px 60px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .section-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--gold-dim);
        border: 1px solid var(--gold-border);
        border-radius: 50px;
        padding: 5px 14px;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--gold);
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .section-title {
        font-family: 'Cinzel', serif;
        font-size: clamp(1.8rem, 3vw, 2.6rem);
        font-weight: 700;
        color: var(--white);
        line-height: 1.2;
        margin-bottom: 12px;
    }

    .section-title .gold-text {
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .section-subtitle {
        font-size: 1rem;
        color: var(--gray-400);
        line-height: 1.7;
        max-width: 500px;
        margin-bottom: 60px;
    }

    /* -- STEPS -- */
    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }

    .step-card {
        background: var(--dark-700);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 20px;
        padding: 36px 32px;
        position: relative;
        transition: all 0.3s;
        overflow: hidden;
    }

    .step-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--gold), var(--gold-light));
        opacity: 0;
        transition: opacity 0.3s;
    }

    .step-card:hover {
        transform: translateY(-6px);
        border-color: var(--gold-border);
        box-shadow: 0 20px 48px rgba(201,148,42,0.1);
    }

    .step-card:hover::before { opacity: 1; }

    .step-number {
        font-family: 'Cinzel', serif;
        font-size: 3.5rem;
        font-weight: 900;
        color: rgba(201,148,42,0.08);
        line-height: 1;
        margin-bottom: 20px;
    }

    .step-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        background: var(--gold-dim);
        border: 1px solid var(--gold-border);
        display: flex; align-items: center; justify-content: center;
        color: var(--gold-light);
        font-size: 1.3rem;
        margin-bottom: 20px;
    }

    .step-title {
        font-family: 'Cinzel', serif;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--white);
        margin-bottom: 10px;
        letter-spacing: 0.02em;
    }

    .step-desc {
        font-size: 0.9rem;
        color: var(--gray-400);
        line-height: 1.7;
    }

    /* -- FEATURES -- */
    .features-section {
        background: var(--dark-800);
        border-top: 1px solid rgba(255,255,255,0.04);
        border-bottom: 1px solid rgba(255,255,255,0.04);
        padding: 100px 60px;
    }

    .features-inner {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }

    .features-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .feature-card {
        background: var(--dark-700);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        padding: 24px;
        transition: all 0.25s;
    }

    .feature-card:hover {
        border-color: var(--gold-border);
        transform: translateY(-3px);
    }

    .feature-icon {
        width: 40px; height: 40px;
        border-radius: 10px;
        background: var(--gold-dim);
        display: flex; align-items: center; justify-content: center;
        color: var(--gold-light);
        font-size: 1rem;
        margin-bottom: 14px;
    }

    .feature-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--white);
        margin-bottom: 6px;
    }

    .feature-desc {
        font-size: 0.82rem;
        color: var(--gray-600);
        line-height: 1.6;
    }

    /* -- ROLES -- */
    .roles-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
        margin-top: 60px;
    }

    .role-card {
        background: var(--dark-700);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 20px;
        padding: 40px 36px;
        text-align: center;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .role-card::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--gold), var(--gold-light));
        opacity: 0;
        transition: opacity 0.3s;
    }

    .role-card:hover {
        transform: translateY(-6px);
        border-color: var(--gold-border);
        box-shadow: 0 24px 56px rgba(201,148,42,0.1);
    }

    .role-card:hover::after { opacity: 1; }

    .role-emoji {
        font-size: 3rem;
        margin-bottom: 16px;
        display: block;
    }

    .role-title {
        font-family: 'Cinzel', serif;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--gold-light);
        margin-bottom: 10px;
        letter-spacing: 0.03em;
    }

    .role-desc {
        font-size: 0.9rem;
        color: var(--gray-400);
        line-height: 1.7;
        margin-bottom: 24px;
    }

    .role-features {
        list-style: none;
        text-align: left;
        margin-bottom: 28px;
    }

    .role-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
        color: var(--gray-300);
        padding: 6px 0;
        border-bottom: 1px solid rgba(255,255,255,0.04);
    }

    .role-features li:last-child { border-bottom: none; }

    .role-features li i {
        color: var(--gold);
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    .btn-role {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 28px;
        border-radius: 50px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--dark-900);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 700;
        transition: all 0.2s;
    }

    .btn-role:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(201,148,42,0.35);
        color: var(--dark-900);
    }

    /* -- CTA -- */
    .cta-section {
        padding: 100px 60px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(201,148,42,0.07) 0%, transparent 70%);
        pointer-events: none;
    }

    .cta-inner {
        position: relative;
        z-index: 1;
        max-width: 700px;
        margin: 0 auto;
    }

    .cta-inner h2 {
        font-family: 'Cinzel', serif;
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 700;
        color: var(--white);
        line-height: 1.2;
        margin-bottom: 16px;
    }

    .cta-inner p {
        font-size: 1rem;
        color: var(--gray-400);
        margin-bottom: 40px;
        line-height: 1.7;
    }

    /* -- FOOTER -- */
    .footer {
        background: var(--dark-900);
        border-top: 1px solid var(--gold-border);
        padding: 40px 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .footer-logo {
        font-family: 'Cinzel', serif;
        font-size: 1rem;
        font-weight: 700;
        color: var(--gold-light);
    }

    .footer-links {
        display: flex;
        gap: 28px;
        list-style: none;
    }

    .footer-links a {
        font-size: 0.82rem;
        color: var(--gray-600);
        text-decoration: none;
        transition: color 0.2s;
    }

    .footer-links a:hover { color: var(--gold-light); }

    .footer-copy {
        font-size: 0.78rem;
        color: var(--gray-600);
    }

    /* ── ANIMATIONS ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes shimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    .scroll-reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .scroll-reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>


</head>
<body>


<!-- NAVBAR -->
<nav class="navbar">
    <a href="/" class="nav-logo">
        <div class="nav-logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <span class="nav-logo-text">LearnHub</span>
    </a>
    <ul class="nav-links">
        <li><a href="#how-it-works">How It Works</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#join">Join</a></li>
    </ul>
    <div class="nav-actions">
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn-gold">Go to Dashboard</a>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="btn-outline">Sign In</a>
            <a href="<?php echo e(route('register')); ?>" class="btn-gold">Get Started</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="hero-content">
        <div class="hero-tag">
            <i class="bi bi-stars"></i> Premium Learning Platform
        </div>
        <h1>
            Learn From The<br>
            <span class="gold-text">Best Tutors</span><br>
            In The World
        </h1>
        <p>Connect with expert tutors, book personalized lessons, and accelerate your learning journey with LearnHub's premium tutoring platform.</p>
        <div class="hero-actions">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn-hero-gold">
                    <i class="bi bi-grid-fill"></i> Go to Dashboard
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn-hero-gold">
                    <i class="bi bi-rocket-takeoff-fill"></i> Start Learning Today
                </a>
                <a href="<?php echo e(route('login')); ?>" class="btn-hero-outline">
                    <i class="bi bi-box-arrow-in-right"></i> Sign In
                </a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div>
                <div class="hero-stat-value">500+</div>
                <div class="hero-stat-label">Expert Tutors</div>
            </div>
            <div class="hero-stat-divider"></div>
            <div>
                <div class="hero-stat-value">10K+</div>
                <div class="hero-stat-label">Students</div>
            </div>
            <div class="hero-stat-divider"></div>
            <div>
                <div class="hero-stat-value">50K+</div>
                <div class="hero-stat-label">Lessons Given</div>
            </div>
            <div class="hero-stat-divider"></div>
            <div>
                <div class="hero-stat-value">4.9★</div>
                <div class="hero-stat-label">Average Rating</div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how-it-works" style="background: var(--dark-800); border-top: 1px solid rgba(255,255,255,0.04); padding: 100px 60px;">
    <div style="max-width:1200px; margin:0 auto;">
        <div class="scroll-reveal">
            <div class="section-tag"><i class="bi bi-lightning-fill"></i> Simple Process</div>
            <h2 class="section-title">How <span class="gold-text">LearnHub</span> Works</h2>
            <p class="section-subtitle">Get started in minutes. Find your perfect tutor and begin learning today.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card scroll-reveal">
                <div class="step-number">01</div>
                <div class="step-icon"><i class="bi bi-person-plus-fill"></i></div>
                <div class="step-title">Create Your Account</div>
                <p class="step-desc">Sign up as a student or tutor in minutes. Set up your profile and tell us what you want to learn or teach.</p>
            </div>
            <div class="step-card scroll-reveal">
                <div class="step-number">02</div>
                <div class="step-icon"><i class="bi bi-search-heart"></i></div>
                <div class="step-title">Find Your Tutor</div>
                <p class="step-desc">Browse verified expert tutors by subject, rating, and availability. Read reviews from real students.</p>
            </div>
            <div class="step-card scroll-reveal">
                <div class="step-number">03</div>
                <div class="step-icon"><i class="bi bi-calendar-check-fill"></i></div>
                <div class="step-title">Book & Learn</div>
                <p class="step-desc">Book a lesson at your preferred time. Learn live with your tutor and track your progress over time.</p>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features" class="features-section">
    <div class="features-inner">
        <div class="scroll-reveal">
            <div class="section-tag"><i class="bi bi-gem"></i> Why Choose Us</div>
            <h2 class="section-title">Everything You Need<br>To <span class="gold-text">Succeed</span></h2>
            <p class="section-subtitle">LearnHub provides all the tools and features to make your learning experience exceptional.</p>
            <a href="<?php echo e(route('register')); ?>" class="btn-gold" style="display:inline-flex; align-items:center; gap:8px; margin-top:8px;">
                <i class="bi bi-arrow-right-circle-fill"></i> Get Started Free
            </a>
        </div>
        <div class="features-grid scroll-reveal">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-shield-check-fill"></i></div>
                <div class="feature-title">Verified Tutors</div>
                <p class="feature-desc">All tutors are background-checked and verified by our team.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-camera-video-fill"></i></div>
                <div class="feature-title">Live Sessions</div>
                <p class="feature-desc">Real-time one-on-one lessons with HD video and screen sharing.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-chat-dots-fill"></i></div>
                <div class="feature-title">Direct Messaging</div>
                <p class="feature-desc">Chat directly with tutors before and after your lessons.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="feature-title">Progress Tracking</div>
                <p class="feature-desc">Track your learning journey with detailed progress reports.</p>
            </div>
        </div>
    </div>
</section>

<!-- JOIN SECTION -->
<section id="join" style="padding: 100px 60px; max-width:1200px; margin:0 auto;">
    <div class="scroll-reveal" style="text-align:center; margin-bottom:16px;">
        <div class="section-tag" style="display:inline-flex;"><i class="bi bi-people-fill"></i> Join LearnHub</div>
        <h2 class="section-title">Choose Your <span class="gold-text">Path</span></h2>
        <p class="section-subtitle" style="margin:0 auto 0;">Whether you want to learn or teach, LearnHub has everything you need.</p>
    </div>
    <div class="roles-grid">
        <div class="role-card scroll-reveal">
            <span class="role-emoji">🎓</span>
            <div class="role-title">I'm a Student</div>
            <p class="role-desc">Find expert tutors, book lessons, and accelerate your learning with personalized 1-on-1 sessions.</p>
            <ul class="role-features">
                <li><i class="bi bi-check-circle-fill"></i> Browse 500+ verified tutors</li>
                <li><i class="bi bi-check-circle-fill"></i> Book lessons instantly</li>
                <li><i class="bi bi-check-circle-fill"></i> Track your progress</li>
                <li><i class="bi bi-check-circle-fill"></i> Flexible scheduling</li>
            </ul>
            <a href="<?php echo e(route('register')); ?>" class="btn-role">
                <i class="bi bi-mortarboard-fill"></i> Join as Student
            </a>
        </div>
        <div class="role-card scroll-reveal">
            <span class="role-emoji">👨‍🏫</span>
            <div class="role-title">I'm a Tutor</div>
            <p class="role-desc">Share your expertise, build your student base, and earn money teaching what you love.</p>
            <ul class="role-features">
                <li><i class="bi bi-check-circle-fill"></i> Set your own rates</li>
                <li><i class="bi bi-check-circle-fill"></i> Flexible working hours</li>
                <li><i class="bi bi-check-circle-fill"></i> Get paid securely</li>
                <li><i class="bi bi-check-circle-fill"></i> Build your reputation</li>
            </ul>
            <a href="<?php echo e(route('register')); ?>" class="btn-role">
                <i class="bi bi-person-workspace"></i> Join as Tutor
            </a>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section" style="background: var(--dark-800); border-top: 1px solid rgba(255,255,255,0.04);">
    <div class="cta-inner scroll-reveal">
        <div class="section-tag" style="display:inline-flex; margin-bottom:20px;"><i class="bi bi-stars"></i> Start Today</div>
        <h2>Ready to Transform<br><span style="background: linear-gradient(135deg, var(--gold), var(--gold-light)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Your Learning?</span></h2>
        <p>Join thousands of students and tutors already using LearnHub to achieve their goals.</p>
        <div style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
            <a href="<?php echo e(route('register')); ?>" class="btn-hero-gold">
                <i class="bi bi-rocket-takeoff-fill"></i> Get Started Free
            </a>
            <a href="<?php echo e(route('login')); ?>" class="btn-hero-outline">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-logo">LearnHub</div>
    <ul class="footer-links">
        <li><a href="#">About</a></li>
        <li><a href="#">Privacy</a></li>
        <li><a href="#">Terms</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
    <div class="footer-copy">© <?php echo e(date('Y')); ?> LearnHub. All rights reserved.</div>
</footer>

<script>
    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, i * 80);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            nav.style.padding = '12px 60px';
        } else {
            nav.style.padding = '18px 60px';
        }
    });
</script>


</body>
</html><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/welcome.blade.php ENDPATH**/ ?>