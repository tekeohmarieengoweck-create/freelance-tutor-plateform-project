{{– ════════════════════════════════════════════════════════
File: resources/views/admin/users.blade.php
════════════════════════════════════════════════════════ –}}
@extends(‘layouts.dashboard’)
@section(‘title’, ‘User Management’)

@section(‘content’)

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="page-title">User Management</div>
        <div class="page-subtitle">View and manage all platform users.</div>
    </div>
</div>

@if(session(‘success’))

<div class="alert alert-success alert-dismissible fade show" style="border-radius:12px;">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="custom-table">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Role</th>
                <th>Verified</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px; height:36px; border-radius:10px; background:#4f46e5;
                                    display:flex; align-items:center; justify-content:center;
                                    color:#fff; font-weight:700; font-size:0.8rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span style="font-weight:600;">{{ $user->name }}</span>
                    </div>
                </td>
                <td style="color:#64748b;">{{ $user->email }}</td>
                <td><span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span></td>
                <td>
                    @if($user->is_verified)
                        <i class="bi bi-patch-check-fill" style="color:#10b981;"></i>
                    @else
                        <i class="bi bi-patch-question" style="color:#94a3b8;"></i>
                    @endif
                </td>
                <td>
                    @if($user->is_active)
                        <span class="badge" style="background:#d1fae5; color:#065f46;">Active</span>
                    @else
                        <span class="badge" style="background:#fee2e2; color:#991b1b;">Inactive</span>
                    @endif
                </td>
                <td style="color:#94a3b8;">{{ $user->created_at->format('M d, Y') }}</td>
                <td>
                    <div class="d-flex gap-1">
                        @if($user->role === 'tutor' && !$user->is_verified)
                        <form method="POST" action="{{ route('admin.users.verify', $user) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm" title="Verify Tutor"
                                    style="background:#d1fae5; color:#065f46; border-radius:8px;">
                                <i class="bi bi-patch-check"></i>
                            </button>
                        </form>
                        @endif

```
                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm" title="Toggle Active"
                                style="background:#fef3c7; color:#92400e; border-radius:8px;">
                            <i class="bi bi-toggle-on"></i>
                        </button>
                    </form>

                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                          onsubmit="return confirm('Delete this user?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm" title="Delete"
                                style="background:#fee2e2; color:#991b1b; border-radius:8px;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="p-3">
    {{ $users->links() }}
</div>
```

</div>
@endsection

{{– ════════════════════════════════════════
Placeholder views (to avoid 404 errors)
Create each as a separate file!
════════════════════════════════════════ –}}

{{– resources/views/admin/reports.blade.php –}}
{{– resources/views/admin/settings.blade.php –}}
{{– resources/views/student/lessons.blade.php –}}
{{– resources/views/student/tutors.blade.php –}}
{{– resources/views/student/payments.blade.php –}}
{{– resources/views/student/messages.blade.php –}}
{{– resources/views/tutor/lessons.blade.php –}}
{{– resources/views/tutor/students.blade.php –}}
{{– resources/views/tutor/earnings.blade.php –}}
{{– resources/views/tutor/profile.blade.php –}}

{{– All placeholders use this same format: –}}
@extends(‘layouts.dashboard’)
@section(‘title’, ‘Coming Soon’)
@section(‘content’)

<div class="stat-card text-center py-5">
    <i class="bi bi-hammer fs-1 d-block mb-3" style="color:#94a3b8;"></i>
    <h5 style="color:#0f172a;">Coming Soon</h5>
    <p style="color:#64748b;">This section is under construction.</p>
</div>
@endsection