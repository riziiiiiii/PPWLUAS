@extends('layouts.app')

@section('title', 'LabConnect - Daftar')

@section('content')
<div class="animate-fade min-h-[80vh] flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-2xl">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-card-header">
                <div class="text-center mb-6">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                            <i data-lucide="user-plus" class="w-8 h-8"></i>
                        </div>
                    </div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">Bergabung dengan LabConnect</h2>
                    <p class="text-slate-500">Buat akun untuk akses peralatan laboratorium universitas</p>
                </div>
            </div>

            <!-- Body -->
            <div class="auth-card-body">
                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Full Name -->
                        <div>
                            <label for="name" class="form-label">Nama Lengkap *</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name"
                                placeholder="Masukkan nama lengkap"
                                required
                                autofocus
                                class="form-input"
                                value="{{ old('name') }}"
                            >
                            @error('name')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="form-label">Email Universitas *</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                placeholder="mahasiswa@universitas.ac.id"
                                required
                                class="form-input"
                                value="{{ old('email') }}"
                            >
                            @error('email')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Faculty -->
                        <div>
                            <label for="faculty" class="form-label">Fakultas *</label>
                            <select 
                                id="faculty" 
                                name="faculty"
                                required
                                class="form-input"
                            >
                                <option value="" disabled selected>Pilih fakultas</option>
                                <option value="teknik" {{ old('faculty') == 'teknik' ? 'selected' : '' }}>Fakultas Teknik</option>
                                <option value="sains" {{ old('faculty') == 'sains' ? 'selected' : '' }}>Fakultas Sains</option>
                                <option value="kedokteran" {{ old('faculty') == 'kedokteran' ? 'selected' : '' }}>Fakultas Kedokteran</option>
                                <option value="pertanian" {{ old('faculty') == 'pertanian' ? 'selected' : '' }}>Fakultas Pertanian</option>
                                <option value="mipa" {{ old('faculty') == 'mipa' ? 'selected' : '' }}>Fakultas MIPA</option>
                                <option value="lainnya" {{ old('faculty') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('faculty')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Student ID -->
                        <div>
                            <label for="student_id" class="form-label">NIM / ID Mahasiswa *</label>
                            <input 
                                type="text" 
                                id="student_id" 
                                name="student_id"
                                placeholder="Masukkan NIM"
                                required
                                class="form-input"
                                value="{{ old('student_id') }}"
                            >
                            @error('student_id')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="form-label">Password *</label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    required
                                    class="form-input pr-12"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword('password')"
                                    class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                >
                                    <i id="password-icon" data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">
                                • Minimal 8 karakter<br>
                                • Kombinasi huruf dan angka<br>
                                • Tidak menggunakan informasi pribadi
                            </p>
                            @error('password')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation"
                                    placeholder="Ulangi password"
                                    required
                                    class="form-input pr-12"
                                >
                                <button 
                                    type="button" 
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                >
                                    <i id="password_confirmation-icon" data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <div id="password-match" class="mt-2 text-xs hidden">
                                <p class="text-emerald-600">✓ Password cocok</p>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                        <div class="flex items-start">
                            <input 
                                type="checkbox" 
                                id="terms" 
                                name="terms"
                                {{ old('terms') ? 'checked' : '' }}
                                required
                                class="w-5 h-5 mt-0.5 text-blue-600 border-slate-300 rounded focus:ring-blue-500"
                            >
                            <label for="terms" class="ml-3 text-sm text-slate-700">
                                <span class="font-semibold">Syarat & Ketentuan</span><br>
                                Saya menyetujui bahwa informasi yang saya berikan adalah benar dan akan menggunakan platform ini sesuai dengan 
                                <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">kebijakan penggunaan</a> 
                                yang berlaku.
                            </label>
                        </div>
                        @error('terms')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-primary">
                        Buat Akun Sekarang
                    </button>
                </form>

                <!-- Divider -->
                <div class="flex items-center my-8">
                    <div class="flex-1 h-px bg-slate-200"></div>
                    <span class="px-4 text-sm text-slate-400">atau daftar dengan</span>
                    <div class="flex-1 h-px bg-slate-200"></div>
                </div>
                
                <!-- Alternative Registration -->
               

                <!-- Login Link -->
                <div class="text-center mt-8 pt-6 border-t border-slate-100">
                    <p class="text-slate-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:text-blue-700 inline-flex items-center gap-1">
                            Masuk di sini
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-500">
                * Wajib diisi<br>
                Data Anda akan dilindungi sesuai dengan <a href="#" class="text-blue-600 hover:underline">Kebijakan Privasi</a>
            </p>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility
    function togglePassword(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '-icon');
        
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

    // Password confirmation validation
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const matchIndicator = document.getElementById('password-match');
    
    if (passwordInput && confirmInput) {
        function checkPasswordMatch() {
            if (confirmInput.value === '') {
                matchIndicator.classList.add('hidden');
                confirmInput.classList.remove('border-rose-300', 'border-emerald-300');
                confirmInput.classList.add('border-slate-200');
            } else if (passwordInput.value === confirmInput.value) {
                matchIndicator.classList.remove('hidden');
                confirmInput.classList.remove('border-rose-300', 'border-slate-200');
                confirmInput.classList.add('border-emerald-300');
            } else {
                matchIndicator.classList.add('hidden');
                confirmInput.classList.remove('border-emerald-300', 'border-slate-200');
                confirmInput.classList.add('border-rose-300');
            }
        }
        
        passwordInput.addEventListener('input', checkPasswordMatch);
        confirmInput.addEventListener('input', checkPasswordMatch);
    }

    // Form validation
    document.querySelector('form')?.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak cocok!');
            return false;
        }
        
        return true;
    });
</script>
@endsection