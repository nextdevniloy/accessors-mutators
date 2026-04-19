<!-- resources/views/users/create.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }
        .card-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 16px 16px 0 0 !important;
            padding: 1.5rem 2rem;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-control {
            border-radius: 8px;
            border: 1.5px solid #e5e7eb;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }
        .form-control.is-invalid {
            border-color: #ef4444;
        }
        .input-group-text {
            background-color: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-right: none;
            color: #6b7280;
            border-radius: 8px 0 0 8px;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 8px 8px 0;
        }
        .input-group .form-control:focus {
            border-left: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-weight: 600;
            font-size: 15px;
            letter-spacing: 0.3px;
            transition: opacity 0.2s, transform 0.1s;
        }
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        .btn-secondary {
            border-radius: 8px;
            padding: 11px;
            font-weight: 500;
        }
        .section-divider {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9ca3af;
            margin: 1.5rem 0 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }
        .invalid-feedback {
            font-size: 12px;
        }
        .toggle-password {
            cursor: pointer;
            border: 1.5px solid #e5e7eb;
            border-left: none;
            background: #f9fafb;
            border-radius: 0 8px 8px 0;
            padding: 0 12px;
            color: #6b7280;
        }
        .toggle-password:hover {
            color: #4f46e5;
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 520px;">
    <div class="card">

        {{-- Header --}}
        <div class="card-header text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                     style="width:42px; height:42px;">
                    <i class="bi bi-person-plus-fill fs-5"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-600">Add New User</h5>
                    <small class="opacity-75">Fill in the details below</small>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="card-body p-4">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2 rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('user.store') }}" method="POST">
                @csrf

                {{-- Section: Account --}}
                <div class="section-divider">Account information</div>

                {{-- Username --}}
                <div class="mb-3">
                    <label class="form-label">
                        Username <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-at"></i></span>
                        <input
                            type="text"
                            name="user_name"
                            value="{{ old('user_name') }}"
                            placeholder="e.g. john_doe"
                            class="form-control @error('user_name') is-invalid @enderror"
                        />
                        @error('user_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label">
                        Email address <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="example@email.com"
                            class="form-control @error('email') is-invalid @enderror"
                        />
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label">
                        Password <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input
                            type="password"
                            name="password"
                            id="passwordInput"
                            placeholder="At least 6 characters"
                            class="form-control @error('password') is-invalid @enderror"
                        />
                        <button class="toggle-password" type="button" onclick="togglePassword()">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Section: Additional --}}
                <div class="section-divider">Additional information</div>

                {{-- Salary + DOB side by side --}}
                <div class="row g-3 mb-3">

                    {{-- Salary --}}
                    <div class="col-6">
                        <label class="form-label">
                            Monthly salary <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                            <input
                                type="number"
                                name="salary"
                                value="{{ old('salary') }}"
                                placeholder="0"
                                min="0"
                                class="form-control @error('salary') is-invalid @enderror"
                            />
                            @error('salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Date of Birth --}}
                    <div class="col-6">
                        <label class="form-label">
                            Date of birth <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                            <input
                                type="date"
                                name="dob"
                                value="{{ old('dob') }}"
                                class="form-control @error('dob') is-invalid @enderror"
                            />
                            @error('dob')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex gap-2 mt-4">
                    <button type="reset" class="btn btn-secondary w-25">
                        Clear
                    </button>
                    <button type="submit" class="btn btn-primary w-75">
                        <i class="bi bi-check2-circle me-2"></i> Save User
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon  = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

</body>
</html>