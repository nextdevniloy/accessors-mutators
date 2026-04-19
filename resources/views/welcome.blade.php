<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .page-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white; padding: 1.5rem 2rem;
            border-radius: 16px; margin-bottom: 1.5rem;
        }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.07); }
        .table thead th {
            background-color: #f8f7ff; color: #4f46e5;
            font-size: 12px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.06em;
            border-bottom: 2px solid #e5e7eb; padding: 14px 16px;
        }
        .table tbody td {
            padding: 13px 16px; font-size: 14px;
            vertical-align: middle; border-bottom: 1px solid #f3f4f6; color: #374151;
        }
        .table tbody tr:hover { background-color: #faf9ff; }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white; font-size: 13px; font-weight: 600;
            display: flex; align-items: center; justify-content: center;
        }
        .badge-salary {
            background-color: #ecfdf5; color: #059669;
            font-size: 13px; font-weight: 600;
            padding: 4px 10px; border-radius: 20px;
        }
        .btn-add {
            background: white; color: #4f46e5; border: none;
            border-radius: 8px; padding: 8px 18px;
            font-weight: 600; font-size: 14px;
            text-decoration: none; transition: opacity 0.2s;
        }
        .btn-add:hover { opacity: 0.85; color: #4f46e5; }
        .empty-state { text-align: center; padding: 3rem; color: #9ca3af; }
        .empty-state i { font-size: 48px; margin-bottom: 1rem; display: block; }
        .total-badge {
            background: rgba(255,255,255,0.2);
            border-radius: 20px; padding: 4px 14px; font-size: 13px;
        }
        .btn-action {
            width: 32px; height: 32px; border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 14px; border: none; cursor: pointer;
            text-decoration: none; transition: opacity 0.2s, transform 0.1s;
        }
        .btn-action:hover { opacity: 0.85; transform: translateY(-1px); }
        .btn-view   { background-color: #eff6ff; color: #3b82f6; }
        .btn-edit   { background-color: #fefce8; color: #ca8a04; }
        .btn-delete { background-color: #fef2f2; color: #ef4444; }
    </style>
</head>
<body>

<div class="container py-4" style="max-width: 960px;">

    {{-- Page Header --}}
    <div class="page-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                 style="width:44px; height:44px;">
                <i class="bi bi-people-fill fs-5"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">All Users</h5>
                <small class="opacity-75">
                    <span class="total-badge">{{ $users->count() }} total</span>
                </small>
            </div>
        </div>
        <a href="{{ route('user.create') }}" class="btn-add">
            <i class="bi bi-plus-circle me-1"></i> Add User
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-3">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="card">
        <div class="card-body p-0">
            @if($users->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p class="mb-1" style="color:#6b7280; font-weight:500;">No users found</p>
                    <small>Click "Add User" to create the first one.</small>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Salary</th>
                                <th>Date of Birth</th>
                                <th>Joined</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $user)
                                <tr>
                                    <td class="text-secondary">{{ $index + 1 }}</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar">
                                                {{ strtoupper(substr($user->user_name, 0, 2)) }}
                                            </div>
                                            <span>{{ $user->user_name }}</span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-envelope text-secondary me-1" style="font-size:12px;"></i>
                                        {{ $user->email }}
                                    </td>

                                    <td>
                                        <span class="badge-salary">
                                            {{ $user->salary }}
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-calendar3 text-secondary me-1" style="font-size:12px;"></i>
                                        {{ $user->dob }}
                                    </td>

                                    <td class="text-secondary">
                                        {{ $user->created_at->diffForHumans() }}
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            {{-- View --}}
                                            <a href="{{ route('user.show', $user->id) }}"
                                               class="btn-action btn-view" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            {{-- Edit --}}
                                            <a href="{{ route('user.edit', $user->id) }}"
                                               class="btn-action btn-edit" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            {{-- Delete --}}
                                            <form action="{{ route('user.destroy', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete {{ $user->user_name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>