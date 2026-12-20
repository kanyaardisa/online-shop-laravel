<!DOCTYPE html>
<html>
<head>
    <title>Login | ANYA STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card border-0 shadow-lg p-4" style="width: 400px; border-radius: 20px;">
            <div class="text-center mb-4">
                <h3 class="fw-bold">ANYA STORE</h3>
                <p class="text-muted small">Welcome back, please login</p>
            </div>

            {{-- ALERT JIKA SALAH EMAIL/PASSWORD --}}
            @if($errors->any())
                <div class="alert alert-danger border-0 small py-2">
                    Email atau password salah. Silakan coba lagi.
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="small fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control rounded-pill border-light p-2 shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control rounded-pill border-light p-2 shadow-sm" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 shadow">Login</button>
            </form>
            <div class="text-center mt-3">
                <a href="/" class="text-muted small text-decoration-none">← Back to Store</a>
            </div>
        </div>
    </div>
</body>
</html>