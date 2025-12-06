<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Daftar - OmahCrypto</title>
        <meta name="description" content="Daftar akun OmahCrypto dan mulai perjalanan crypto Anda" />
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css'])
    </head>

    <body class="min-h-screen flex items-center justify-center py-12">
        <main class="w-[700px] px-4">
            <div class="relative rounded-2xl overflow-hidden bg-card p-8 border border-[hsl(var(--border))]">
                <!-- subtle grid overlay -->
                <div class="absolute inset-0 opacity-40" aria-hidden="true"></div>

                <div class="relative z-10">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <!-- Logo -->
                        <div class="flex justify-center mb-4">
                            <img src="/images/Logo Omah Crypto - Font.png" alt="OmahCrypto Logo" class="w-20 h-20 object-contain translate-y-5" />
                        </div>
                        <h1 class="text-3xl font-extrabold gradient-text">Omah Crypto</h1>
                        <p class="mt-2 text-sm text-muted-foreground">Bergabung dengan komunitas kami</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-foreground mb-2">Nama Lengkap</label>
                            <input 
                                id="name" 
                                type="text" 
                                name="name" 
                                value="{{ old('name') }}" 
                                required 
                                autofocus 
                                autocomplete="name"
                                class="w-full px-4 py-3 rounded-lg bg-background border border-[hsl(var(--border))] text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-[hsl(var(--neon-green))] focus:border-transparent transition-all"
                                placeholder="Nama Anda"
                            />
                            @error('name')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="mt-4">
                            <label for="email" class="block text-sm font-medium text-foreground mb-2">Email</label>
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autocomplete="username"
                                class="w-full px-4 py-3 rounded-lg bg-background border border-[hsl(var(--border))] text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-[hsl(var(--neon-green))] focus:border-transparent transition-all"
                                placeholder="nama@email.com"
                            />
                            @error('email')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mt-4">
                            <label for="password" class="block text-sm font-medium text-foreground mb-2">Password</label>
                            <input 
                                id="password" 
                                type="password" 
                                name="password" 
                                required 
                                autocomplete="new-password"
                                class="w-full px-4 py-3 rounded-lg bg-background border border-[hsl(var(--border))] text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-[hsl(var(--neon-green))] focus:border-transparent transition-all"
                                placeholder="Minimal 8 karakter"
                            />
                            @error('password')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mt-4">
                            <label for="password_confirmation" class="block text-sm font-medium text-foreground mb-2">Konfirmasi Password</label>
                            <input 
                                id="password_confirmation" 
                                type="password" 
                                name="password_confirmation" 
                                required 
                                autocomplete="new-password"
                                class="w-full px-4 py-3 rounded-lg bg-background border border-[hsl(var(--border))] text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-[hsl(var(--neon-green))] focus:border-transparent transition-all"
                                placeholder="Ulangi password"
                            />
                            @error('password_confirmation')
                                <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="mt-6">
                            <p class="text-xs text-muted-foreground text-center">
                                Dengan mendaftar, Anda menyetujui 
                                <a href="#" class="text-[hsl(var(--neon-green))] hover:brightness-110">Syarat & Ketentuan</a> 
                                dan 
                                <a href="#" class="text-[hsl(var(--neon-green))] hover:brightness-110">Kebijakan Privasi</a>
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="w-full mt-6 px-6 py-3 rounded-lg text-sm font-medium text-primary-foreground bg-[hsl(var(--primary))] hover:brightness-95 glow-green shadow-lg transition-all"
                        >
                            Daftar Sekarang
                        </button>

                        <!-- Login Link -->
                        <div class="mt-6 text-center">
                            <p class="text-sm text-muted-foreground">
                                Sudah punya akun? 
                                <a href="{{ route('login') }}" class="text-[hsl(var(--neon-green))] hover:brightness-110 font-medium transition-all">
                                    Masuk di sini
                                </a>
                            </p>
                        </div>
                    </form>

                    <!-- Back to Home -->
                    <div class="mt-8 text-center">
                        <a href="/" class="inline-flex items-center text-xs text-muted-foreground hover:text-foreground transition-all">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Kembali ke beranda
                        </a>
                    </div>
                </div>
            </div>

            <footer class="mt-6 text-center text-xs text-muted-foreground">
                © {{ date('Y') }} OmahCrypto by 
                <a href ="https://instagram.com/vuriko.studio"
                target="_blank"
                rel="noopener"
                class="text-green-400 hover:text-green-300 drop-shadow-[0_0_6px_rgba(34,197,94,0.8)] transition">Vuriko Studio
                </a> 
                — Semua hak dilindungi.
            </footer>
        </main>
    </body>
</html>