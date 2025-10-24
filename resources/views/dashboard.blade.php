@extends('layouts.app')

@section('content')
<div class="container">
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

    <!-- Dashboard Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="h2 font-weight-bold mb-2">Selamat Datang! 🎓</h1>
                            <p class="mb-0 lead">Halo <strong>{{ $user->name }}</strong>, selamat datang di University Dashboard</p>
                        </div>
                        <div class="col-md-4 text-md-right">
                            <span class="badge badge-university badge-pill px-3 py-2">
                                <i class="fas fa-user-graduate mr-1"></i>Status: Mahasiswa Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Stats -->
        <div class="col-lg-8">
            <!-- Stats Cards -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card stats-card h-100">
                        <div class="card-body text-center">
                            <div class="stats-icon icon-primary mb-3">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <h5 class="font-weight-bold">Nomor Induk Mahasiswa</h5>
                            <p class="text-muted mb-2">Identitas Akademik</p>
                            <h4 class="text-primary font-weight-bold">{{ $user->nim ?? 'Belum diisi' }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card stats-card h-100">
                        <div class="card-body text-center">
                            <div class="stats-icon icon-success mb-3">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <h5 class="font-weight-bold">Data Pribadi</h5>
                            <p class="text-muted mb-2">Informasi Mahasiswa</p>
                            <h6 class="text-success font-weight-bold">{{ $user->tempat_lahir ?? 'Belum diisi' }}, {{ $tanggal_lahir_formatted }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card stats-card h-100">
                        <div class="card-body text-center">
                            <div class="stats-icon icon-info mb-3">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h5 class="font-weight-bold">Kontak Resmi</h5>
                            <p class="text-muted mb-2">Email Universitas</p>
                            <h6 class="text-info font-weight-bold">{{ $user->email }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card stats-card h-100">
                        <div class="card-body text-center">
                            <div class="stats-icon icon-warning mb-3">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h5 class="font-weight-bold">Masa Studi</h5>
                            <p class="text-muted mb-2">Terdaftar Sejak</p>
                            <h6 class="text-warning font-weight-bold">{{ $user->created_at->format('d F Y') }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Right Column - Profile -->
<div class="col-lg-4">
    <div class="card profile-card">
        <div class="profile-header text-center text-white py-4">
            @if($user->foto)
                <img src="{{ asset('storage/' . $user->foto) }}?v={{ time() }}" 
                     alt="Foto Profil" 
                     class="rounded-circle border border-4 border-white mb-3 shadow"
                     width="120" 
                     height="120"
                     style="object-fit: cover;"
                     onerror="this.onerror=null; this.style.display='none'; document.getElementById('profilePlaceholder').style.display='flex';">
                <div class="bg-light rounded-circle d-none align-items-center justify-content-center mb-3 border border-4 border-white shadow"
                     style="width: 120px; height: 120px;" 
                     id="profilePlaceholder">
                    <i class="fas fa-user-graduate text-primary" style="font-size: 2.5rem;"></i>
                </div>
            @else
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 border border-4 border-white shadow"
                     style="width: 120px; height: 120px;">
                    <i class="fas fa-user-graduate text-primary" style="font-size: 2.5rem;"></i>
                </div>
            @endif
            <h4 class="mb-1 font-weight-bold">{{ $user->name }}</h4>
            <p class="mb-0 opacity-75">{{ $user->nim ?? 'Mahasiswa' }}</p>
            <small class="text-warning">
                <i class="fas fa-star mr-1"></i>University Member
            </small>
        </div>
        
        <div class="card-body">
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <small class="text-muted">NIM</small>
                    <div class="font-weight-bold">{{ $user->nim ?? 'Belum diisi' }}</div>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-birthday-cake"></i>
                </div>
                <div>
                    <small class="text-muted">Tempat, Tanggal Lahir</small>
                    <div class="font-weight-bold">{{ $user->tempat_lahir ?? 'Belum diisi' }}, {{ $tanggal_lahir_formatted }}</div>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <small class="text-muted">Email</small>
                    <div class="font-weight-bold">{{ $user->email }}</div>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <small class="text-muted">Bergabung</small>
                    <div class="font-weight-bold">{{ $user->created_at->format('d/m/Y') }}</div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-block btn-gradient mb-2">
                    <i class="fas fa-edit mr-2"></i>Edit Profil
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-home mr-2"></i>Halaman Utama
                </a>
            </div>
        </div>
    </div>
</div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%) !important;
    }
    
    .bg-gradient-university {
        background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%) !important;
    }
    
    .stats-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .stats-icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto;
    }
    
    .icon-primary { background: rgba(67, 97, 238, 0.1); color: #4361ee; }
    .icon-success { background: rgba(40, 167, 69, 0.1); color: #28a745; }
    .icon-info { background: rgba(23, 162, 184, 0.1); color: #17a2b8; }
    .icon-warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    
    .profile-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .profile-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    }
    
    .info-item {
        display: flex;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #eee;
    }
    
    .info-item:last-child {
        border-bottom: none;
    }
    
    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        background: rgba(67, 97, 238, 0.1);
        color: #4361ee;
    }
    
    .btn-gradient {
        background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%);
        border: none;
        color: white;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(49, 130, 206, 0.4);
        color: white;
    }
</style>
@endsection