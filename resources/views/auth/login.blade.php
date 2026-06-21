<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CarShare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        .login-container {
            height: 100vh;
        }

        /* --- BAGIAN KIRI (BIRU) --- */
        .left-panel {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            z-index: 1;
        }

        /* Animasi Background */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.1;
        }

        .bg-icon {
            position: absolute;
            font-size: 4rem;
            color: white;
            animation: float 15s infinite linear;
        }

        .bg-icon:nth-child(1) { top: 10%; left: -10%; animation-duration: 25s; }
        .bg-icon:nth-child(2) { top: 30%; left: -10%; animation-duration: 20s; animation-delay: 5s; font-size: 3rem;}
        .bg-icon:nth-child(3) { top: 70%; left: -10%; animation-duration: 30s; animation-delay: 2s; font-size: 5rem;}
        .bg-icon:nth-child(4) { top: 50%; left: -10%; animation-duration: 18s; animation-delay: 10s; }

        @keyframes float {
            0% { transform: translateX(-100px) rotate(0deg); }
            100% { transform: translateX(100vw) rotate(360deg); }
        }

        .brand-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* --- BAGIAN KANAN (FORM) --- */
        .right-panel {
            background-color: #f4f7f6; /* Abu-abu muda agar kartu putih pop-out */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-form-card {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            background-color: white;
            
            /* FITUR VISUAL: Border Curve & Shadow */
            border-radius: 25px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .form-control {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            margin-bottom: 0;
        }

        .form-control:focus {
            background-color: white;
            box-shadow: none;
            border-color: #0d6efd;
        }

        .btn-login {
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(13, 110, 253, 0.3);
        }

        /* Input Group Icon & Toggle */
        .input-group-custom {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .input-icon {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #6c757d;
            cursor: pointer; /* Agar terlihat bisa diklik */
            z-index: 10;
            padding: 5px; /* Memperluas area klik */
        }
        
        .input-icon:hover {
            color: #0d6efd;
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row m-0 login-container">
            
            <div class="col-md-7 left-panel">
                <div class="bg-animation">
                    <i class="fas fa-car bg-icon"></i>
                    <i class="fas fa-key bg-icon"></i>
                    <i class="fas fa-road bg-icon"></i>
                    <i class="fas fa-steering-wheel bg-icon"></i>
                </div>
                <div class="fade-in-up px-5">
                    <i class="fas fa-user-shield fa-3x mb-4"></i>
                    <h1 class="brand-title">Admin Portal</h1>
                    <p class="fs-5 opacity-75">
                        Pusat kendali manajemen Rental Mobil CarShare. 
                        Kelola data armada dan transaksi dengan aman dan mudah.
                    </p>
                </div>
            </div>

            <div class="col-md-5 right-panel">
                <div class="login-form-card fade-in-up">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fas fa-car-side text-primary fa-2x"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Selamat Datang</h3>
                        <p class="text-muted small">Silakan login untuk mengakses dashboard</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small shadow-sm rounded-3 border-0 bg-danger text-white mb-4">
                            <i class="fas fa-exclamation-circle me-2"></i> Email atau Password salah.
                        </div>
                    @endif

                    <form action="{{ route('admin.login') }}" method="POST">
                        @csrf
                        
                        <label class="form-label fw-bold small text-muted mb-1">Email Address</label>
                        <div class="input-group-custom">
                            <input type="email" name="email" class="form-control" placeholder="" required autofocus>
                            <span class="input-icon" style="cursor: default;">
                                <i class="fas fa-envelope"></i>
                            </span>
                        </div>

                        <label class="form-label fw-bold small text-muted mb-1">Password</label>
                        <div class="input-group-custom">
                            <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                            <span class="input-icon" onclick="togglePassword()">
                                <i class="fas fa-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-login mt-2">
                            Masuk Dashboard <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted" style="font-size: 0.75rem;">
                            &copy; 2026 CarShare Admin System
                        </small>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("passwordInput");
            var toggleIcon = document.getElementById("toggleIcon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
                toggleIcon.style.color = "#0d6efd"; // Ubah warna jadi biru saat terlihat
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
                toggleIcon.style.color = "#6c757d"; // Kembali abu-abu
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>