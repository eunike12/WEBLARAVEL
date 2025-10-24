<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Update last login
        $user->update([
            'last_login_at' => Carbon::now(),
            'login_count' => ($user->login_count ?? 0) + 1
        ]);

        // Format tanggal lahir
        $tanggal_lahir_formatted = $user->tanggal_lahir 
            ? Carbon::parse($user->tanggal_lahir)->format('d/m/Y')
            : 'Belum diisi';

        // Cek apakah foto exists
        $foto_exists = false;
        $foto_url = null;
        
        if ($user->foto) {
            $foto_exists = Storage::disk('public')->exists($user->foto);
            $foto_url = $foto_exists ? asset('storage/' . $user->foto) : null;
        }

        $stats = [
            'days_registered' => $user->created_at->diffInDays(Carbon::now()),
            'profile_completion' => $this->calculateProfileCompletion($user),
            'foto_exists' => $foto_exists,
            'foto_url' => $foto_url,
            'foto_path' => $user->foto
        ];

        return view('dashboard', compact('user', 'tanggal_lahir_formatted', 'stats'));
    }

    private function calculateProfileCompletion($user)
    {
        $totalFields = 5;
        $completedFields = 2; // name dan email selalu ada
        
        if (!empty($user->nim)) $completedFields++;
        if (!empty($user->tempat_lahir)) $completedFields++;
        if (!empty($user->tanggal_lahir)) $completedFields++;

        return round(($completedFields / $totalFields) * 100);
    }
}