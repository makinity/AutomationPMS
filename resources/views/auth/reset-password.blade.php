<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reset Password | AutoPMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f9fc 0%, #edf2f9 100%);
        }
        .reset-card {
            max-width: 520px;
        }
        .btn-primary-custom {
            background-color: #3b3a3a;
            color: #fff;
            border: none;
        }
        .btn-primary-custom:hover {
            background-color: #2a2a2a;
            color: #fff;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-4">
    <div class="card border-0 shadow-lg rounded-4 reset-card w-100">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex bg-light rounded-circle p-3 mb-3">
                    <i class="fas fa-key fs-3 text-dark" aria-hidden="true"></i>
                </div>
                <h1 class="h3 fw-bold mb-2">Reset Your Password</h1>
                <p class="text-secondary mb-0">Set a new password for your PMS account.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif

            <form method="post" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="resetEmail">Official Gmail Address</label>
                    <input
                        id="resetEmail"
                        type="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
                        class="form-control rounded-3 @error('email') is-invalid @enderror"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="resetPassword">New Password</label>
                    <input
                        id="resetPassword"
                        type="password"
                        name="password"
                        class="form-control rounded-3 @error('password') is-invalid @enderror"
                        required
                        autocomplete="new-password"
                    >
                    <small class="text-muted">Use at least 8 characters with 1 uppercase letter and 1 number.</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold" for="resetPasswordConfirmation">Confirm Password</label>
                    <input
                        id="resetPasswordConfirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control rounded-3"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary-custom w-100 py-2 rounded-3 fw-semibold">Reset Password</button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('welcome') }}" class="text-decoration-none">Back to landing page</a>
            </div>
        </div>
    </div>
</body>
</html>
