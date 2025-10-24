<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:users',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            // GUNAKAN FOLDER 'profile' (bukan 'profiles')
            $filename = 'user_' . time() . '_' . uniqid() . '.' . $request->foto->extension();
            $fotoPath = $request->file('foto')->storeAs('profile', $filename, 'public');
            
            // Debug info
            \Log::info('Foto diupload saat registrasi:', [
                'filename' => $filename,
                'path' => $fotoPath,
                'full_url' => asset('storage/' . $fotoPath)
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'foto' => $fotoPath,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));
        
        // Login user dan redirect ke dashboard
        Auth::login($user);

        // Redirect langsung ke dashboard
        return redirect()->route('dashboard');
    }
}