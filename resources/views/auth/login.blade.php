<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ekspedisi Jilan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(135deg, #172b4d 0%, #5e72e4 100%);
            min-height: 100vh;
        }
        .login-card {
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #172b4d 0%, #5e72e4 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .btn-login {
            background: linear-gradient(135deg, #5e72e4 0%, #324cdd 100%);
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(94,114,228,0.3);
        }
        .form-control:focus {
            border-color: #5e72e4;
            box-shadow: 0 0 0 0.2rem rgba(94,114,228,0.25);
        }
    </style>
</head>
<body>
    <div class="container d-flex align-items-center min-vh-100">
        <div class="row justify-content-center w-100">
            <div class="col-md-5">
                <div class="login-card">
                    <div class="login-header">
                        <i class="fas fa-truck-fast fa-3x mb-3"></i>
                        <h3>Ekspedisi Jilan</h3>
                        <p>Solusi Pengiriman Terpercaya</p>
                    </div>
                    <div class="p-4">
                        @if($errors->any())
                            <div class="alert alert-danger rounded-4">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control rounded-pill" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control rounded-pill" required>
                            </div>
                            <button type="submit" class="btn btn-login text-white mt-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted">
                                Demo Akses:<br>
                                <strong>Manager:</strong> manager@ekspedisi.com / password<br>
                                <strong>Admin Stok:</strong> admin@ekspedisi.com / password<br>
                                <strong>Customer:</strong> customer@ekspedisi.com / password
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
