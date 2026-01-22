@extends('layouts.app')

@section('title', 'LabConnect - Login')

@section('content')
<div class="animate-fade min-h-[80vh] flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-card-header">
                <div class="text-center mb-6">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                            <i data-lucide="microscope" class="w-8 h-8"></i>
                        </div>
                    </div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">Selamat Datang Kembali</h2>
                    <p class="text-slate-500">Masuk ke akun LabConnect untuk melanjutkan</p>
                </div>
            </div>

            <!-- Body -->
            <div class="auth-card-body">
                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email"
                            placeholder="Masukkan email universitas"
                            required
                            autofocus
                            class="form-input"
                            value="{{ old('email') }}"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="form-label">Password</label>
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-medium" onclick="alert('Fitur lupa password dalam pengembangan')">
                                Lupa password?
                            </a>
                        </div>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password" 
                                name="password"
                                placeholder="Masukkan password"
                                required
                                class="form-input pr-12"
                            >
                            <button 
                                type="button" 
                                onclick="togglePassword()"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            >
                                <i id="password-icon" data-lucide="eye" class="w-5 h-5"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500"
                        >
                        <label for="remember" class="ml-2 text-sm text-slate-600">Ingat saya di perangkat ini</label>
                    </div>

                    <!-- Error Message -->
                    @if($errors->any())
                    <div class="bg-rose-50 border border-rose-200 rounded-xl p-4">
                        <div class="flex items-center gap-2 text-rose-600">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                            <p class="text-sm font-medium">Email atau password salah</p>
                        </div>
                    </div>
                    @endif

                    <!-- Submit Button -->
                    <button type="submit" class="btn-primary">
                        Masuk ke Akun
                    </button>
                </form>

                <!-- Divider -->
                <div class="flex items-center my-8">
                    <div class="flex-1 h-px bg-slate-200"></div>
                    <span class="px-4 text-sm text-slate-400">atau masuk dengan</span>
                    <div class="flex-1 h-px bg-slate-200"></div>
                </div>

               

                <!-- Register Link -->
                <div class="text-center mt-8 pt-6 border-t border-slate-100">
                    <p class="text-slate-600">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:text-blue-700 inline-flex items-center gap-1">
                            Daftar sekarang
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-500">
                Pastikan Anda menggunakan email universitas yang terdaftar<br>
                Hubungi admin jika mengalami masalah login
            </p>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('password-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            passwordInput.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        
        // Update icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    // Auto focus on email field if there's an error
    document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById('email');
        if (emailInput && '{{ $errors->any() }}') {
            emailInput.focus();
        }
    });
</script>
@endsection