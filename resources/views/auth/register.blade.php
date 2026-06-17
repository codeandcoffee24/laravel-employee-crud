<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-warning text-center py-3">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill"></i> Register</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Name</label>
                            <input type="text" 
                                name="name" 
                                class="form-control @error('name') is-invalid @enderror" 
                                placeholder="John Doe" 
                                value="{{ old('name') }}">
                            @error('name')
                                <div class="invalid-feedback fw-medium small">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Email Address</label>
                            <input type="email" 
                                name="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                placeholder="john@example.com" 
                                value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback fw-medium small">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Password</label>
                            <input type="password" 
                                name="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                placeholder="••••••••">
                            @error('password')
                                <div class="invalid-feedback fw-medium small">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Confirm Password</label>
                            <input type="password" 
                                name="password_confirmation" 
                                class="form-control @error('password') is-invalid @enderror" 
                                placeholder="••••••••">
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold text-dark shadow-sm">Sign Up</button>
                    </form>
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-decoration-none text-dark small fw-medium">Already have an account? <span class="text-warning fw-bold">Login</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>