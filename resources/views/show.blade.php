<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .card-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 16px 16px 0 0 !important;
            padding: 1.5rem 2rem;
        }
        .avatar-lg {
            width: 64px; height: 64px; border-radius: 50%;
            background: rgba(255,255,255,0.25);
            color: white; font-size: 22px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .info-label {
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.07em;
            color: #9ca3af; margin-bottom: 3px;
        }
        .info-value {
            font-size: 15px; color: #111827; font-weight: 500;
        }
        .info-row {
            padding: 14px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .info-row:last-child { border-bottom: none; }
        .badge-salary {
            background-color: #ecfdf5; color: #059669;
            font-size: 15px; font-weight: 600;
            padding: 4px 12px; border-radius: 20px;
        }
        .btn-back {
            background: none; border: 1.5px solid #e5e7eb;
            border-radius: 8px; padding: 8px 18px;
            font-size: 14px; color: #6b7280;
            text-decoration: none; transition: all 0.2s;
        }
        .btn-back:hover { background: #f3f4f6; color: #374151; }
        .btn-edit-main {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none; border-radius: 8px;
            padding: 8px 20px; font-size: 14px;
            color: white; font-weight: 600;
            text-decoration: none; transition: opacity 0.2s;
        }
        .btn-edit-main:hover { opacity: 0.88; color: white; }
    </style>
</head>
<body>

<div class="container" style="max-width: 480px;">
    <div class="card">

        {{-- Header --}}
        <div class="card-header text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-lg">
                    {{ strtoupper(substr($user->user_name, 0, 2)) }}
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">{{ $user->user_name }}</h5>
                    <small class="opacity-75">{{ $user->email }}</small>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="card-body px-4 py-3">

            <div class="info-row">
                <div class="info-label">Username</div>
                <div class="info-value">
                    <i class="bi bi-at text-secondary me-1"></i>
                    {{ $user->user_name }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">
                    <i class="bi bi-envelope text-secondary me-1"></i>
                    {{ $user->email }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Monthly Salary</div>
                <div class="info-value">
                    <span class="badge-salary">
                        ${{ number_format($user->getRawOriginal('salary'), 2) }}
                    </span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Date of Birth</div>
                <div class="info-value">
                    <i class="bi bi-calendar3 text-secondary me-1"></i>
                    {{ \Carbon\Carbon::parse($user->dob)->format('d M, Y') }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label">Joined</div>
                <div class="info-value">
                    <i class="bi bi-clock text-secondary me-1"></i>
                    {{ $user->created_at->format('d M, Y') }}
                    <span class="text-secondary" style="font-size:13px;">
                        ({{ $user->created_at->diffForHumans() }})
                    </span>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('user.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
                <a href="{{ route('user.edit', $user->id) }}" class="btn-edit-main ms-auto">
                    <i class="bi bi-pencil me-1"></i> Edit User
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>