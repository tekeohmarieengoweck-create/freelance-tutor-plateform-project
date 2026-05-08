{{-- File: resources/views/errors/403.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .error-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-icon { font-size: 5rem; }
    </style>
</head>
<body>
    <div class="error-wrapper">
        <div class="text-center">
            <div class="error-icon mb-3">🚫</div>
            <h1 class="display-4 fw-bold text-danger">403</h1>
            <h4 class="text-muted mb-3">Access Denied</h4>
            <p class="text-secondary mb-4">
                You don't have permission to access this area.<br>
                Please contact an administrator if you believe this is a mistake.
            </p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary px-4">
                ← Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>