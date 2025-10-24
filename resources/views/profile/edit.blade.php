@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Notifications -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Terdapat kesalahan dalam pengisian form. Silakan periksa kembali.
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0"><i class="fas fa-user-edit mr-2"></i> Edit Profil</h4>
                </div>

                <div class="card-body p-4">
                    <!-- Profile Header -->
                    <div class="text-center mb-4">
                        <div class="position-relative d-inline-block">
                            @if($user->foto)
                                <img src="{{ asset('storage/' . $user->foto) }}" 
                                     class="rounded-circle border"
                                     width="150" 
                                     height="150"
                                     style="object-fit: cover;"
                                     alt="Foto Profil"
                                     id="profileImage">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 150px; height: 150px;"
                                     id="profileImagePlaceholder">
                                    <i class="fas fa-user text-muted" style="font-size: 3rem;"></i>
                                </div>
                            @endif
                        </div>
                        <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>

                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Form Edit Profil -->
                            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
                                @csrf
                                <!-- TIDAK ADA @method('PATCH') -->

                                <div class="form-group">
                                    <label for="foto" class="font-weight-bold">Foto Profil</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/jpg,image/png,image/jpeg">
                                        <label class="custom-file-label" for="foto" id="fileLabel">Pilih file...</label>
                                    </div>
                                    <small class="form-text text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
                                    @error('foto')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="font-weight-bold">Nama Lengkap</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nim" class="font-weight-bold">NIM</label>
                                            <input type="text" class="form-control @error('nim') is-invalid @enderror" 
                                                   id="nim" name="nim" value="{{ old('nim', $user->nim) }}" required>
                                            @error('nim')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tempat_lahir" class="font-weight-bold">Tempat Lahir</label>
                                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                                   id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" required>
                                            @error('tempat_lahir')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tanggal_lahir" class="font-weight-bold">Tanggal Lahir</label>
                                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                                   id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" required>
                                            @error('tanggal_lahir')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="email" class="font-weight-bold">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg btn-block" id="submitBtn">
                                    <i class="fas fa-save mr-2"></i> Update Profil
                                </button>
                            </form>
                        </div>

                        <div class="col-lg-4">
                            <!-- Change Password -->
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="card-title font-weight-bold mb-3">
                                        <i class="fas fa-key mr-2"></i>Ganti Password
                                    </h6>
                                    
                                    <form method="POST" action="{{ route('profile.update.password') }}" id="passwordForm">
                                        @csrf
                                        <!-- TIDAK ADA @method('PATCH') -->

                                        <div class="form-group">
                                            <label for="current_password">Password Saat Ini</label>
                                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                                   id="current_password" name="current_password" required>
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="password">Password Baru</label>
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" name="password" required>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                                            <input type="password" class="form-control" 
                                                   id="password_confirmation" name="password_confirmation" required>
                                        </div>

                                        <button type="submit" class="btn btn-warning btn-block" id="passwordBtn">
                                            <i class="fas fa-key mr-2"></i> Ganti Password
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Quick Stats -->
                            <div class="card bg-primary text-white mt-3 border-0">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Statistik Profil</h6>
                                    <div class="row text-center mt-3">
                                        <div class="col-6 border-right border-white">
                                            <h5 class="mb-1 font-weight-bold">{{ $user->created_at->diffInDays(now()) }}</h5>
                                            <small>Hari Bergabung</small>
                                        </div>
                                        <div class="col-6">
                                            <h5 class="mb-1 font-weight-bold">{{ $user->login_count ?? 1 }}</h5>
                                            <small>Total Login</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control {
        border-radius: 8px;
        padding: 0.75rem;
        border: 1px solid #e1e5ee;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
    }
    
    .btn-warning {
        background: linear-gradient(45deg, #ffc107, #fd7e14);
        border: none;
        color: white;
        font-weight: 600;
    }
    
    .btn-warning:hover {
        background: linear-gradient(45deg, #e0a800, #e55a00);
        color: white;
        transform: translateY(-1px);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // File input label update
        $('#foto').on('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file...';
            $('#fileLabel').text(fileName);
            
            // Preview image
            previewImage(this);
        });

        // Image preview function
        function previewImage(input) {
            const profileImage = document.getElementById('profileImage');
            const profileImagePlaceholder = document.getElementById('profileImagePlaceholder');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    // Jika ada placeholder, sembunyikan
                    if (profileImagePlaceholder) {
                        profileImagePlaceholder.style.display = 'none';
                    }
                    
                    // Jika belum ada image element, buat baru
                    if (!profileImage) {
                        const newImg = document.createElement('img');
                        newImg.id = 'profileImage';
                        newImg.className = 'rounded-circle border';
                        newImg.style.width = '150px';
                        newImg.style.height = '150px';
                        newImg.style.objectFit = 'cover';
                        newImg.alt = 'Foto Profil Preview';
                        newImg.src = e.target.result;
                        
                        document.querySelector('.position-relative').appendChild(newImg);
                    } else {
                        // Jika sudah ada, update src
                        profileImage.src = e.target.result;
                    }
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Form submission loading
        $('#profileForm').on('submit', function() {
            $('#submitBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...').prop('disabled', true);
        });

        $('#passwordForm').on('submit', function() {
            $('#passwordBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...').prop('disabled', true);
        });

        // File validation
        $('#foto').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi file size
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    $(this).val('');
                    $('#fileLabel').text('Pilih file...');
                    return;
                }
                
                // Validasi file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    alert('Format file harus JPG, JPEG, atau PNG');
                    $(this).val('');
                    $('#fileLabel').text('Pilih file...');
                    return;
                }
            }
        });
    });
</script>
@endsection