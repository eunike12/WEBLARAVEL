<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Dashboard - Home</title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a365d;
            --secondary: #2d3748;
            --accent: #3182ce;
            --gold: #d4af37;
        }
        
        body {
            background: linear-gradient(135deg, #1a365d 0%, #2d3748 100%);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 0;
        }
        
        .hero-section {
            background: linear-gradient(135deg, rgba(26, 54, 93, 0.95) 0%, rgba(45, 55, 72, 0.95) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="%23d4af37" fill-opacity="0.03" points="0,1000 1000,0 1000,1000"/></svg>');
            background-size: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .university-logo {
            font-size: 4rem;
            color: var(--gold);
            margin-bottom: 2rem;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 3rem;
            line-height: 1.6;
        }
        
        .feature-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 2rem;
            height: 100%;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--gold) 0%, #b8941f 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
        }
        
        .btn-hero {
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            margin: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, #2c5aa0 100%);
            border: none;
        }
        
        .btn-outline-light {
            border: 2px solid white;
            color: white;
        }
        
        .btn-primary:hover, .btn-outline-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .welcome-alert {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            color: white;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="hero-content text-center text-white">
                        <div class="university-logo">
                            <i class="fas fa-university"></i>
                        </div>
                        
                        <h1 class="hero-title">
                            UNIVERSITY DASHBOARD
                        </h1>
                        
                        <p class="hero-subtitle">
                        Pusat kendali akademik yang canggih bagi komunitas mahasiswa.<br>
                        Dilengkapi sistem verifikasi identitas berstandar tinggi untuk pengalaman yang personal dan terlindungi.
                        </p>

                        @guest
                        <div class="row mb-5">
                            <div class="col-md-4 mb-4">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <h5 class="font-weight-bold text-white">Akademik Terpadu</h5>
                                    <p class="text-light">Kelola data akademik dan profil mahasiswa secara terintegrasi</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h5 class="font-weight-bold text-white">Keamanan Tinggi</h5>
                                    <p class="text-light">Autentikasi aman dengan enkripsi data dan proteksi maksimal</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <h5 class="font-weight-bold text-white">Dashboard Modern</h5>
                                    <p class="text-light">Interface modern dengan fitur analytics dan reporting</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-center align-items-center">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-hero">
                                <i class="fas fa-user-graduate mr-2"></i>Register
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-hero">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login 
                            </a>
                        </div>
                        @else
                        <div class="alert welcome-alert border-0">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
                                <div class="text-left">
                                    <h4 class="alert-heading mb-1 text-white">Selamat Datang Kembali!</h4>
                                    <p class="mb-0 text-light">Hai <strong>{{ Auth::user()->name }}</strong>, selamat datang di University Dashboard</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-hero">
                                <i class="fas fa-tachometer-alt mr-2"></i>Akses Dashboard
                            </a>
                        </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p class="mb-0">
                <i class="fas fa-graduation-cap text-warning mr-2"></i>
                &copy; 2024 University Dashboard. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- jQuery and Bootstrap 4 JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>