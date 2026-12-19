
<?php $__env->startSection('title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

    :root {
        --purple-deep: #0f0a1e; --purple-mid: #2d1b69; --purple-primary: #7c3aed;
        --purple-light: #a78bfa; --purple-pale: #f5f3ff; --purple-accent: #c4b5fd;
        --gold: #f59e0b; --white: #ffffff; --gray-50: #fafafa; --gray-100: #f4f4f5;
        --gray-200: #e4e4e7; --gray-400: #a1a1aa; --gray-600: #52525b; --gray-800: #18181b;
        --sidebar-w: 260px; --topnav-h: 68px; --radius: 16px; --radius-sm: 10px;
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--gray-50); color: var(--gray-800); }
    .sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: var(--sidebar-w); background: var(--purple-deep); display: flex; flex-direction: column; z-index: 200; overflow: hidden; }
    .sidebar::before { content: ''; position: absolute; top: -60px; right: -60px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(124,58,237,0.35) 0%, transparent 70%); pointer-events: none; }
    .sidebar-logo { padding: 24px 24px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.07); }
    .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; }
    .logo-text { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; font-weight: 700; color: white; }
    .logo-sub { font-size: 0.65rem; color: var(--purple-accent); font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; display: block; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 0 10px; margin-bottom: 6px; margin-top: 18px; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: var(--radius-sm); color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
    .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
    .nav-item.active { background: linear-gradient(135deg, var(--purple-primary), #6d28d9); color: white; }
    .nav-item i { width: 18px; text-align: center; }
    .sidebar-footer { padding: 16px 14px; border-top: 1px solid rgba(255,255,255,0.07); }
    .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.05); }
    .sidebar-user-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 600; }
    .sidebar-user-name { font-size: 0.8rem; font-weight: 600; color: white; }
    .sidebar-user-role { font-size: 0.68rem; color: var(--purple-accent); }
    .top-nav { position: fixed; top: 0; left: 0; right: 0; height: var(--topnav-h); background: white; border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 28px 0 calc(var(--sidebar-w) + 28px); z-index: 100; }
    .top-nav-title { font-family: 'Cormorant Garamond', serif; font-size: 1.05rem; font-weight: 600; color: var(--purple-deep); }
    .top-nav-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 1px; }
    .nav-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.85rem; }
    .main-content { margin-left: var(--sidebar-w); margin-top: var(--topnav-h); padding: 32px; }
    .page-title { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; font-weight: 700; color: var(--purple-deep); margin-bottom: 24px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; max-width: 1000px; }
    .form-card { background: white; border-radius: var(--radius); border: 1px solid var(--gray-200); padding: 28px; box-shadow: var(--shadow-sm); }
    .form-card-full { grid-column: 1 / -1; }
    .card-title { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-weight: 600; color: var(--purple-deep); margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; gap: 8px; }
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--gray-600); margin-bottom: 7px; letter-spacing: 0.04em; text-transform: uppercase; }
    .form-input, .form-select, .form-textarea { width: 100%; padding: 11px 14px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius-sm); font-size: 0.9rem; font-family: 'DM Sans', sans-serif; color: var(--gray-800); outline: none; transition: all 0.2s; }
    .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--purple-accent); background: white; box-shadow: 0 0 0 3px rgba(196,181,253,0.2); }
    .form-textarea { resize: vertical; min-height: 100px; }
    .form-hint { font-size: 0.75rem; color: var(--gray-400); margin-top: 5px; }
    .field-error { font-size: 0.78rem; color: #ef4444; margin-top: 5px; }

    .upload-zone { border: 2px dashed var(--gray-200); border-radius: var(--radius-sm); padding: 24px; text-align: center; cursor: pointer; transition: all 0.2s; background: var(--gray-50); }
    .upload-zone:hover { border-color: var(--purple-accent); background: var(--purple-pale); }
    .upload-zone i { font-size: 2rem; color: var(--purple-primary); margin-bottom: 8px; display: block; }
    .upload-zone-text { font-size: 0.875rem; color: var(--gray-600); font-weight: 500; }
    .upload-zone-hint { font-size: 0.75rem; color: var(--gray-400); margin-top: 4px; }
    .upload-zone input[type="file"] { display: none; }

    .photo-preview { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--purple-pale); margin: 0 auto 16px; display: block; }
    .photo-placeholder { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--purple-primary), var(--purple-light)); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 700; margin: 0 auto 16px; }

    .existing-file { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--purple-pale); border-radius: var(--radius-sm); margin-bottom: 10px; font-size: 0.85rem; color: var(--purple-primary); font-weight: 500; }
    .existing-file i { font-size: 1.1rem; }

    .cert-list { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
    .cert-badge { display: flex; align-items: center; gap: 6px; padding: 6px 12px; background: var(--purple-pale); border-radius: 20px; font-size: 0.78rem; color: var(--purple-primary); font-weight: 500; }

    .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #16a34a; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: 12px 16px; font-size: 0.875rem; color: #dc2626; margin-bottom: 24px; }

    .btn-save { padding: 13px 32px; background: linear-gradient(135deg, var(--purple-primary), #6d28d9); color: white; border: none; border-radius: var(--radius-sm); font-size: 1rem; font-weight: 700; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 10px; }
    .btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(124,58,237,0.3); }

    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
    .status-pending { background: #fef9c3; color: #854d0e; }
    .status-approved { background: #dcfce7; color: #166534; }
    .status-rejected { background: #fee2e2; color: #dc2626; }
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
        <a href="<?php echo e(route('messages.index')); ?>" class="nav-item"><i class="bi bi-chat-dots-fill"></i> Messages</a>
        <div class="nav-section-label">Finance</div>
        <a href="<?php echo e(route('tutor.earnings')); ?>" class="nav-item"><i class="bi bi-wallet2"></i> Earnings</a>
        <div class="nav-section-label">Account</div>
        <a href="<?php echo e(route('tutor.profile.edit')); ?>" class="nav-item active"><i class="bi bi-person-fill"></i> My Profile</a>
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
            <button type="submit" style="width:100%;padding:10px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:10px;color:#a1a1aa;font-size:0.85rem;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                <i class="bi bi-box-arrow-left"></i> Sign Out
            </button>
        </form>
    </div>
</div>

<!-- TOP NAV -->
<div class="top-nav">
    <div>
        <div class="top-nav-title">My Profile</div>
        <div class="top-nav-sub">Upload your CV, qualifications and teaching details</div>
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

    <?php if($errors->any()): ?>
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i> <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div class="page-title" style="margin-bottom:0;">My Profile</div>
        <?php if($profile->status): ?>
            <span class="status-badge status-<?php echo e($profile->status); ?>">
                <i class="bi bi-<?php echo e($profile->status === 'approved' ? 'check-circle-fill' : ($profile->status === 'rejected' ? 'x-circle-fill' : 'hourglass-split')); ?>"></i>
                <?php echo e(ucfirst($profile->status)); ?>

            </span>
        <?php endif; ?>
    </div>

    <form method="POST" action="<?php echo e(route('tutor.profile.update')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div class="form-grid">

            <!-- Profile Photo -->
            <div class="form-card" style="text-align:center;">
                <div class="card-title" style="justify-content:center;">
                    <i class="bi bi-camera-fill" style="color:var(--purple-primary);"></i> Profile Photo
                </div>
                <?php if($profile->profile_photo): ?>
                    <img src="<?php echo e(Storage::url($profile->profile_photo)); ?>" class="photo-preview" id="photoPreview">
                <?php else: ?>
                    <div class="photo-placeholder" id="photoPlaceholder">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?>

                    </div>
                    <img src="" class="photo-preview" id="photoPreview" style="display:none;">
                <?php endif; ?>

                <label class="upload-zone" for="profile_photo" style="margin-top:0;">
                    <i class="bi bi-upload"></i>
                    <div class="upload-zone-text">Click to upload photo</div>
                    <div class="upload-zone-hint">JPG, PNG — max 2MB</div>
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*"
                        onchange="previewPhoto(this)">
                </label>
            </div>

            <!-- Basic Info -->
            <div class="form-card">
                <div class="card-title">
                    <i class="bi bi-person-fill" style="color:var(--purple-primary);"></i> Basic Information
                </div>
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-input"
                        value="<?php echo e(old('full_name', $profile->full_name ?? auth()->user()->name)); ?>" required>
                    <?php $__errorArgs = ['full_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-input"
                        value="<?php echo e(old('country', $profile->country)); ?>" placeholder="e.g. Cameroon">
                </div>
                <div class="form-group">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-input"
                        value="<?php echo e(old('city', $profile->city)); ?>" placeholder="e.g. Yaoundé">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-input"
                        value="<?php echo e(old('phone', $profile->phone)); ?>" placeholder="+237...">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">LinkedIn Profile</label>
                    <input type="url" name="linkedin" class="form-input"
                        value="<?php echo e(old('linkedin', $profile->linkedin)); ?>" placeholder="https://linkedin.com/in/...">
                </div>
            </div>

            <!-- Teaching Details -->
            <div class="form-card">
                <div class="card-title">
                    <i class="bi bi-book-fill" style="color:var(--purple-primary);"></i> Teaching Details
                </div>
                <div class="form-group">
                    <label class="form-label">Subjects You Teach</label>
                    <input type="text" name="subjects" class="form-input"
                        value="<?php echo e(old('subjects', is_array($profile->subjects) ? implode(', ', $profile->subjects) : $profile->subjects)); ?>"
                        placeholder="e.g. Math, Physics, Python, English">
                    <div class="form-hint">Separate subjects with commas</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Hourly Rate (XAF)</label>
                    <input type="number" name="hourly_rate" class="form-input"
                        value="<?php echo e(old('hourly_rate', $profile->hourly_rate ?? 0)); ?>" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Years of Experience</label>
                    <input type="number" name="experience_years" class="form-input"
                        value="<?php echo e(old('experience_years', $profile->experience_years ?? 0)); ?>" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Languages Spoken</label>
                    <input type="text" name="languages" class="form-input"
                        value="<?php echo e(old('languages', is_array($profile->languages) ? implode(', ', $profile->languages) : $profile->languages)); ?>"
                        placeholder="e.g. English, French, Spanish">
                    <div class="form-hint">Separate languages with commas</div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Education</label>
                    <input type="text" name="education" class="form-input"
                        value="<?php echo e(old('education', $profile->education)); ?>"
                        placeholder="e.g. BSc Computer Science, University of Yaoundé">
                </div>
            </div>

            <!-- Bio -->
            <div class="form-card form-card-full">
                <div class="card-title">
                    <i class="bi bi-chat-quote-fill" style="color:var(--purple-primary);"></i> About You
                </div>
                <div class="form-group">
                    <label class="form-label">Bio / Introduction</label>
                    <textarea name="bio" class="form-textarea" rows="4"
                        placeholder="Tell students about yourself, your teaching approach, and what makes you unique..."><?php echo e(old('bio', $profile->bio)); ?></textarea>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Teaching Style</label>
                    <textarea name="teaching_style" class="form-textarea" rows="3"
                        placeholder="Describe how you teach — interactive, project-based, exam-focused..."><?php echo e(old('teaching_style', $profile->teaching_style)); ?></textarea>
                </div>
            </div>

            <!-- CV Upload -->
            <div class="form-card">
                <div class="card-title">
                    <i class="bi bi-file-earmark-person-fill" style="color:var(--purple-primary);"></i> CV / Resume
                </div>
                <?php if($profile->cv_file): ?>
                    <div class="existing-file">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                        <span>CV uploaded</span>
                        <a href="<?php echo e(Storage::url($profile->cv_file)); ?>" target="_blank"
                            style="margin-left:auto;font-size:0.78rem;color:var(--purple-primary);">
                            View <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                <?php endif; ?>
                <label class="upload-zone" for="cv_file">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <div class="upload-zone-text"><?php echo e($profile->cv_file ? 'Replace CV' : 'Upload your CV'); ?></div>
                    <div class="upload-zone-hint">PDF, DOC, DOCX — max 5MB</div>
                    <input type="file" name="cv_file" id="cv_file" accept=".pdf,.doc,.docx">
                </label>
                <div id="cvFileName" style="margin-top:8px;font-size:0.8rem;color:var(--purple-primary);display:none;"></div>
            </div>

            <!-- Certifications Upload -->
            <div class="form-card">
                <div class="card-title">
                    <i class="bi bi-patch-check-fill" style="color:var(--purple-primary);"></i> Certifications
                </div>
                <?php if($profile->certifications && count($profile->certifications) > 0): ?>
                    <div class="cert-list">
                        <?php $__currentLoopData = $profile->certifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(Storage::url($cert)); ?>" target="_blank" class="cert-badge">
                                <i class="bi bi-file-earmark-check-fill"></i>
                                Certificate <?php echo e($index + 1); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <label class="upload-zone" for="certifications">
                    <i class="bi bi-award-fill"></i>
                    <div class="upload-zone-text">Upload Certifications</div>
                    <div class="upload-zone-hint">PDF, JPG, PNG — max 3MB each — multiple allowed</div>
                    <input type="file" name="certifications[]" id="certifications"
                        accept=".pdf,.jpg,.jpeg,.png" multiple>
                </label>
                <div id="certFileNames" style="margin-top:8px;font-size:0.8rem;color:var(--purple-primary);"></div>
            </div>

            <!-- Save Button -->
            <div class="form-card-full" style="display:flex; justify-content:flex-end;">
                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle-fill"></i>
                    Save Profile
                </button>
            </div>

        </div>
    </form>
</div>

<script>
    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('photoPreview');
                const placeholder = document.getElementById('photoPlaceholder');
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (placeholder) placeholder.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.getElementById('cv_file').addEventListener('change', function() {
        const nameDiv = document.getElementById('cvFileName');
        if (this.files[0]) {
            nameDiv.textContent = '✓ ' + this.files[0].name;
            nameDiv.style.display = 'block';
        }
    });

    document.getElementById('certifications').addEventListener('change', function() {
        const nameDiv = document.getElementById('certFileNames');
        const files = Array.from(this.files);
        if (files.length > 0) {
            nameDiv.innerHTML = files.map(f => `<div>✓ ${f.name}</div>`).join('');
        }
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\freelance-plateform\resources\views/tutor/profile.blade.php ENDPATH**/ ?>