<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - University Dashboard</title>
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
            --light-bg: #f8fafc;
        }
        
        body {
            background: linear-gradient(135deg, #1a365d 0%, #2d3748 100%);
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
        }
        
        .register-container {
            max-width: 1200px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }
        
        .register-left {
            background: linear-gradient(135deg, rgba(26, 54, 93, 0.95) 0%, rgba(45, 55, 72, 0.95) 100%);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .register-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="%23d4af37" fill-opacity="0.05" points="0,0 1000,1000 0,1000"/></svg>');
            background-size: cover;
        }
        
        .register-right {
            background: white;
            padding: 50px 40px;
        }
        
        .university-logo {
            font-size: 3.5rem;
            color: var(--gold);
            margin-bottom: 1.5rem;
        }
        
        .register-title {
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--primary);
            font-size: 2.2rem;
        }
        
        .register-subtitle {
            color: #6c757d;
            margin-bottom: 35px;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .form-control {
            border-radius: 12px;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(49, 130, 206, 0.15);
        }
        
        .input-group-text {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: var(--primary);
        }
        
        .btn-register {
            background: linear-gradient(135deg, var(--accent) 0%, #2c5aa0 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            color: white;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(49, 130, 206, 0.4);
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin-top: 40px;
        }
        
        .feature-list li {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            font-size: 1rem;
        }
        
        .feature-list i {
            background: rgba(212, 175, 55, 0.2);
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--gold);
            font-size: 1.1rem;
        }
        
        .login-link {
            text-align: center;
            margin-top: 30px;
            color: #6c757d;
            font-size: 1rem;
        }
        
        .login-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .login-link a:hover {
            color: var(--primary);
        }
        
        .required-field::after {
            content: " *";
            color: #e53e3e;
        }

        .custom-file-label {
            border-radius: 12px;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            background: white;
        }
        
        .custom-file-input:focus ~ .custom-file-label {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(49, 130, 206, 0.15);
        }
        
        .welcome-text {
            position: relative;
            z-index: 2;
        }
        
        .section-title {
            color: var(--gold);
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .main-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .description {
            font-size: 1.1rem;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        
        .form-section {
            margin-bottom: 25px;
        }
        
        .form-section-title {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .alert-danger {
            border-radius: 12px;
            border: none;
            background: rgba(229, 62, 62, 0.1);
            color: #e53e3e;
            font-weight: 500;
        }
        
        .text-muted {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="row no-gutters">
                <!-- Left Side - University Information -->
                <div class="col-lg-6">
                    <div class="register-left">
                        <div class="welcome-text">
                            <div class="university-logo">
                                <i class="fas fa-university"></i>
                            </div>
                            
                            <div class="section-title">Bergabung Dengan</div>
                            <h1 class="main-title">University Dashboard</h1>
                            <p class="description">
                                Daftarkan diri Anda sebagai mahasiswa untuk mengakses semua fasilitas akademik dan sistem informasi terpadu universitas.
                            </p>
                            
                            <ul class="feature-list">
                                <li>
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>Akses penuh sistem akademik terpadu</span>
                                </li>
                                <li>
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Keamanan data dengan enkripsi tingkat tinggi</span>
                                </li>
                                <li>
                                    <i class="fas fa-chart-line"></i>
                                    <span>Dashboard analytics untuk monitoring akademik</span>
                                </li>
                                <li>
                                    <i class="fas fa-id-card"></i>
                                    <span>Kartu mahasiswa digital terintegrasi</span>
                                </li>
                                <li>
                                    <i class="fas fa-book"></i>
                                    <span>Akses perpustakaan digital dan e-learning</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Registration Form -->
                <div class="col-lg-6">
                    <div class="register-right">
                        <h3 class="register-title">Formulir Pendaftaran</h3>
                        <p class="register-subtitle">
                            Lengkapi data diri Anda dengan benar untuk proses registrasi mahasiswa baru
                        </p>
                        
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Perhatian!</strong> Terdapat kesalahan dalam pengisian form:
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="registerForm">
                            @csrf
                            
                            <!-- Data Pribadi Section -->
                            <div class="form-section">
                                <h6 class="form-section-title">
                                    <i class="fas fa-user-circle mr-2"></i>Data Pribadi
                                </h6>
                                
                                <div class="form-group">
                                    <label for="name" class="form-label required-field">Nama Lengkap</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name') }}" required 
                                               placeholder="Masukkan nama lengkap sesuai ijazah">
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="nim" class="form-label required-field">Nomor Induk Mahasiswa</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        </div>
                                        <input id="nim" type="text" class="form-control @error('nim') is-invalid @enderror" 
                                               name="nim" value="{{ old('nim') }}" required 
                                               placeholder="Masukkan NIM yang valid">
                                    </div>
                                    @error('nim')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tempat_lahir" class="form-label required-field">Tempat Lahir</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                                </div>
                                                <input id="tempat_lahir" type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                                       name="tempat_lahir" value="{{ old('tempat_lahir') }}" required 
                                                       placeholder="Kota kelahiran">
                                            </div>
                                            @error('tempat_lahir')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tanggal_lahir" class="form-label required-field">Tanggal Lahir</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                </div>
                                                <input id="tanggal_lahir" type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                                       name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                                            </div>
                                            @error('tanggal_lahir')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Foto Section -->
                            <div class="form-section">
                                <h6 class="form-section-title">
                                    <i class="fas fa-camera mr-2"></i>Foto Profil
                                </h6>
                                
                                <div class="form-group">
                                    <label for="foto" class="form-label">Upload Foto Formal</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('foto') is-invalid @enderror" 
                                               id="foto" name="foto" accept="image/jpg,image/png,image/jpeg">
                                        <label class="custom-file-label" for="foto">Pilih file foto...</label>
                                    </div>
                                    @error('foto')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Format: JPG, PNG, JPEG. Maksimal 2MB. Disarankan foto formal latar merah.
                                    </small>
                                </div>
                            </div>

                            <!-- Informasi Akun Section -->
                            <div class="form-section">
                                <h6 class="form-section-title">
                                    <i class="fas fa-lock mr-2"></i>Informasi Akun
                                </h6>
                                
                                <div class="form-group">
                                    <label for="email" class="form-label required-field">Email Universitas</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        </div>
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                               name="email" value="{{ old('email') }}" required 
                                               placeholder="email@student.university.ac.id">
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password" class="form-label required-field">Password</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                                                </div>
                                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                                       name="password" required 
                                                       placeholder="Minimal 8 karakter">
                                            </div>
                                            @error('password')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password_confirmation" class="form-label required-field">Konfirmasi Password</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                                </div>
                                                <input id="password_confirmation" type="password" class="form-control" 
                                                       name="password_confirmation" required 
                                                       placeholder="Ulangi password">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-register btn-block py-3" id="submitBtn">
                                    <i class="fas fa-user-graduate mr-2"></i> Daftar sebagai Mahasiswa
                                </button>
                            </div>
                        </form>
                        
                        <div class="login-link">
                            Sudah memiliki akun? 
                            <a href="{{ route('login') }}">
                                <strong>Masuk ke sistem di sini</strong>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Update file input label
            $('#foto').on('change', function(e) {
                const fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file foto...';
                $(this).next('.custom-file-label').text(fileName);
            });

            // Form submission
            $('#registerForm').on('submit', function() {
                $('#submitBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses Pendaftaran...').prop('disabled', true);
            });

            // File validation
            $('#foto').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validasi file size
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file maksimal 2MB. Silakan pilih file yang lebih kecil.');
                        $(this).val('');
                        $(this).next('.custom-file-label').text('Pilih file foto...');
                        return;
                    }
                    
                    // Validasi file type
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                    if (!validTypes.includes(file.type)) {
                        alert('Format file harus JPG, JPEG, atau PNG. Format lain tidak didukung.');
                        $(this).val('');
                        $(this).next('.custom-file-label').text('Pilih file foto...');
                        return;
                    }
                }
            });

            // Add loading state to button on click
            $('#submitBtn').click(function() {
                if ($('#registerForm')[0].checkValidity()) {
                    $(this).html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...').prop('disabled', true);
                }
            });
            / Form submission handler - FIXED VERSION
        $('#registerForm').on('submit', function(e) {
            // Only show loading if form is valid
            if (this.checkValidity()) {
                $('#submitBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses Pendaftaran...').prop('disabled', true);
            }
            // Let the form submit naturally, don't prevent default
        });

        // Reset button state if form has validation errors
        $('#registerForm').on('invalid-form', function() {
            $('#submitBtn').html('<i class="fas fa-user-graduate mr-2"></i>Daftar sebagai Mahasiswa').prop('disabled', false);
        });
    });
    </script>
</body>
</html>