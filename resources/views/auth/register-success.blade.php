<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil - Simple Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .success-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: linear-gradient(45deg, #28a745, #20c997);
            border-bottom: none;
            padding: 2rem 1rem;
        }
        
        .success-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            display: block;
            color: #28a745;
        }
        
        .data-list {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
        }
        
        .data-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
            padding: 0.5rem 0;
        }
        
        .data-item:last-child {
            margin-bottom: 0;
        }
        
        .data-icon {
            margin-right: 10px;
            color: #28a745;
            font-size: 1.2rem;
            width: 25px;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            background: linear-gradient(45deg, #218838, #1e9e80);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary {
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }
        
        .user-name {
            color: #28a745;
            font-weight: 700;
        }
        
        .recommendation {
            background-color: #e8f5e8;
            border-left: 4px solid #28a745;
            padding: 0.75rem 1rem;
            border-radius: 0 8px 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card success-card">
                    <div class="card-header text-white text-center">
                        <h1 class="mb-0">
                            <i class="fas fa-check-circle mr-2"></i> Registrasi Berhasil!
                        </h1>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-party-horn success-icon"></i>
                        </div>
                        
                        <h2 class="text-center text-success mb-3">Terima Kasih, <span class="user-name">{{ Auth::check() ? Auth::user()->name : 'User' }}</span>! 🎉</h2>
                        <p class="lead text-center text-muted mb-4">
                            Akun Anda sudah berhasil terdaftar di <strong>Simple Dashboard</strong>. 
                            Silakan lengkapi data profil Anda untuk pengalaman yang lebih baik.
                        </p>

                        <div class="data-list mb-4">
                            <h4 class="mb-3"><i class="fas fa-info-circle mr-2"></i> Data yang perlu dilengkapi:</h4>
                            <div class="data-item">
                                <span class="data-icon"><i class="fas fa-camera"></i></span>
                                <span>Foto profil</span>
                            </div>
                            <div class="data-item">
                                <span class="data-icon"><i class="fas fa-id-card"></i></span>
                                <span>Data NIM</span>
                            </div>
                            <div class="data-item">
                                <span class="data-icon"><i class="fas fa-calendar-alt"></i></span>
                                <span>Tempat dan tanggal lahir</span>
                            </div>
                            <div class="data-item">
                                <span class="data-icon"><i class="fas fa-phone"></i></span>
                                <span>Informasi kontak (email sudah terisi)</span>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-lg mr-3 mb-2">
                                <i class="fas fa-user-edit mr-2"></i> Lengkapi Profil Sekarang
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg mb-2">
                                <i class="fas fa-tachometer-alt mr-2"></i> Lewati ke Dashboard
                            </a>
                        </div>

                        <div class="recommendation mt-4">
                            <i class="fas fa-lightbulb mr-2"></i> 
                            <strong>Rekomendasi:</strong> Lengkapi profil terlebih dahulu untuk hasil terbaik
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>