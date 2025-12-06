<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>OmahCrypto - Rumah Anda Menguasai Dunia Kripto</title>
        <meta name="description" content="Belajar cryptocurrency dan blockchain dari dasar hingga mahir dengan kurikulum terstruktur, mentor ahli, dan komunitas suportif di OmahCrypto." />
        <meta name="author" content="OmahCrypto" />
        <meta name="keywords" content="crypto, cryptocurrency, bitcoin, blockchain, edukasi crypto, belajar crypto, trading crypto, Indonesia" />

        <meta property="og:title" content="OmahCrypto - Rumah Anda Menguasai Dunia Kripto" />
        <meta property="og:description" content="Platform edukasi cryptocurrency terlengkap di Indonesia. Belajar dari dasar hingga mahir." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://lovable.dev/opengraph-image-p98pqg.png" />

        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:site" content="@OmahCrypto" />
        <meta name="twitter:image" content="https://lovable.dev/opengraph-image-p98pqg.png" />
    
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css'])
    </head>

    <body class="min-h-screen flex items-center justify-center">
        <main class="w-full max-w-6xl px-6 lg:px-0">
            <section class="relative rounded-2xl overflow-hidden bg-card p-8 lg:p-16" aria-labelledby="hero-title">
                <!-- subtle grid overlay using existing background -->
                <div class="absolute inset-0 opacity-40" aria-hidden="true"></div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <h1 id="hero-title" class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight gradient-text">Omah Crypto</h1>
                        <p class="mt-4 text-lg text-muted-foreground max-w-xl">OmahCrypto adalah kelas & forum crypto yang menyediakan sinyal trading, market outlook berkala, mentoring 1:1, dan ruang diskusi studi kasus — semua dirancang untuk membantu Anda membuat keputusan trading yang lebih percaya diri.</p>

                        <div class="mt-8 flex flex-col sm:flex-row gap-4">
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-md text-sm font-medium text-primary-foreground bg-[hsl(var(--primary))] hover:brightness-95 glow-green shadow-lg">Masuk</a>
                            @endif

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-md text-sm font-medium text-foreground bg-transparent border border-[hsl(var(--neon-green))] hover:bg-[hsl(var(--neon-green)/0.06)]">Daftar</a>
                            @endif
                        </div>

                        <ul class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-muted-foreground">
                            <li class="flex items-start gap-3">
                                <span class="w-3 h-3 rounded-full bg-[hsl(var(--neon-green))] glow-green inline-block mt-1" aria-hidden="true"></span>
                                <div>
                                    <div class="font-medium text-foreground">Sinyal Trading & Alerts</div>
                                    <div class="text-xs text-muted-foreground">Sinyal harian dan notifikasi peluang pasar.</div>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-3 h-3 rounded-full bg-[hsl(var(--neon-blue))] glow-blue inline-block mt-1" aria-hidden="true"></span>
                                <div>
                                    <div class="font-medium text-foreground">Market Outlook</div>
                                    <div class="text-xs text-muted-foreground">Analisis mingguan & skenario pasar dari mentor kami.</div>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-3 h-3 rounded-full bg-[hsl(var(--neon-green))] glow-green inline-block mt-1" aria-hidden="true"></span>
                                <div>
                                    <div class="font-medium text-foreground">Mentoring 1:1</div>
                                    <div class="text-xs text-muted-foreground">Sesi pribadi untuk strategi, risiko, dan psikologi trading.</div>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-3 h-3 rounded-full bg-[hsl(var(--neon-blue))] glow-blue inline-block mt-1" aria-hidden="true"></span>
                                <div>
                                    <div class="font-medium text-foreground">Forum & Diskusi</div>
                                    <div class="text-xs text-muted-foreground">Komunitas, studi kasus, dan review sinyal bersama.</div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="w-96 rounded-xl bg-[linear-gradient(135deg,hsl(var(--neon-green)/0.04),transparent)] border border-[hsl(var(--border))] p-6 backdrop-blur-sm ml-4">
                        <h3 class="text-sm font-semibold text-foreground tracking-wide">Apa yang Anda dapatkan</h3>

                        <div class="mt-5 space-y-4">

                            <!-- Item -->
                            <div class="flex items-start justify-between">
                                <div class="space-y-0.5">
                                    <div class="text-sm font-medium text-foreground">Sinyal Trading (Real-time)</div>
                                    <div class="text-xs text-muted-foreground leading-tight">Notifikasi saat muncul setup high-probability.</div>
                                </div>
                                <span class="text-[11px] font-semibold text-neon-green whitespace-nowrap">HARIAN</span>
                            </div>

                            <!-- Item -->
                            <div class="flex items-start justify-between">
                                <div class="space-y-0.5">
                                    <div class="text-sm font-medium text-foreground">Market Outlook</div>
                                    <div class="text-xs text-muted-foreground leading-tight">Analisis mingguan & skenario alternatif.</div>
                                </div>
                                <span class="text-[11px] font-semibold text-neon-blue whitespace-nowrap">MINGGUAN</span>
                            </div>

                            <!-- Item -->
                            <div class="flex items-start justify-between">
                                <div class="space-y-0.5">
                                    <div class="text-sm font-medium text-foreground">Mentoring 1:1</div>
                                    <div class="text-xs text-muted-foreground leading-tight">Sesi strategi, risk management & review portofolio.</div>
                                </div>
                                <span class="text-[11px] text-muted-foreground whitespace-nowrap">BY REQUEST</span>
                            </div>

                            <!-- Item -->
                            <div class="flex items-start justify-between">
                                <div class="space-y-0.5">
                                    <div class="text-sm font-medium text-foreground">Forum & Diskusi</div>
                                    <div class="text-xs text-muted-foreground leading-tight">Studi kasus, ide trade & Q&A bersama mentor.</div>
                                </div>
                                <span class="text-[11px] text-muted-foreground whitespace-nowrap">AKTIF</span>
                            </div>

                        </div>

                        <div class="mt-6">
                            <a href="{{ route('register') }}" class="inline-block w-full text-center px-4 py-2 rounded-md text-sm font-medium bg-[hsl(var(--neon-green))] text-primary-foreground glow-green">
                                Mulai Bergabung
                            </a>
                        </div>
                    </div>
                </div>
                <footer class="mt-8 text-xs text-muted-foreground">
                    © {{ date('Y') }} Omah Crypto by 
                    <a href="https://instagram.com/vuriko.studio" 
                    target="_blank" 
                    rel="noopener"
                    class="text-green-400 hover:text-green-300 drop-shadow-[0_0_6px_rgba(34,197,94,0.8)] transition">
                        Vuriko Studio
                    </a>
                    — Semua hak dilindungi.
                </footer>
            </section>
        </main>
    </body>
</html>
