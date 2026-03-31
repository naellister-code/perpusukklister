<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami | BookVerse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { backdrop-filter: blur(20px); background: rgba(255,255,255,0.8); }
        .gradient-text { background: linear-gradient(135deg, #059669, #0891b2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .floating-animation { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-emerald-50 to-teal-50 min-h-screen overflow-x-hidden">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50">
    <div class="glass border-b border-white/40">
        <div class="max-w-7xl mx-auto px-10 h-20 flex items-center justify-between">
            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-cyan-500">
                    <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
                </div>
                <span class="text-xl font-extrabold text-emerald-700">
                    Book<span class="text-cyan-600">Verse</span>
                </span>
            </div>

            <!-- MENU -->
            <ul class="hidden md:flex gap-10 font-medium">
                <li><a href="{{ route('landing') }}" class="text-slate-600 hover:text-emerald-600 transition">Home</a></li>
                <li><a href="{{ route('books.index') }}" class="text-slate-600 hover:text-emerald-600 transition">Koleksi</a></li>
                <li><a href="{{ route('about') }}" class="text-emerald-700 font-semibold">Tentang Kami</a></li>
                <li><a href="{{ route('contact') }}" class="text-slate-600 hover:text-emerald-600 transition">Kontak</a></li>
            </ul>

            <!-- ACTION -->
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}"
                       class="px-6 py-2.5 rounded-2xl border border-emerald-600 text-emerald-600 font-semibold hover:bg-emerald-50 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-6 py-2.5 rounded-2xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition shadow-lg">
                        Daftar
                    </a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-6 py-2.5 rounded-2xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition shadow-lg">
                        Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="pt-40 pb-20">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <span class="inline-flex items-center gap-2 mb-6 px-6 py-3 rounded-full bg-gradient-to-r from-emerald-100 to-teal-100 text-emerald-700 text-sm font-semibold shadow-lg">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                The Future of Digital Reading
            </span>

            <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 mb-6 leading-tight">
                Welcome to
                <span class="gradient-text block">BookVerse</span>
            </h1>

            <p class="text-xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                Kami bukan sekadar perpustakaan digital biasa. Kami adalah 
                <span class="font-semibold text-emerald-600">universe</span> tempat 
                <span class="font-semibold text-emerald-600">setiap buku adalah petualangan baru</span>.
            </p>
        </div>
    </div>
</section>

<!-- STORY SECTION -->
<section class="py-20 bg-gradient-to-b from-white to-emerald-50">
    <div class="max-w-6xl mx-auto px-8">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-4xl font-bold text-slate-900 mb-6">
                    Our Story Begins with 
                    <span class="gradient-text">A Simple Dream</span>
                </h2>
                
                <div class="space-y-6 text-lg text-slate-600 leading-relaxed">
                    <p>
                        Bayangkan dunia di mana setiap orang punya akses ke universe of books terbesar, 
                        kapan aja, di mana aja. That's the vibe we're bringing with 
                        <span class="font-semibold text-emerald-600">BookVerse</span>.
                    </p>
                    
                    <p>
                        We believe <span class="font-semibold">knowledge is a right</span>, bukan privilege. 
                        Every page you read here is a step towards your glow-up journey.
                    </p>
                    
                    <p>
                        Dengan tech terdepan dan curated content yang fire, kami deliver reading experience 
                        yang nggak cuma informatif, tapi juga 
                        <span class="font-semibold text-teal-600">hits different</span>.
                    </p>
                </div>
            </div>
            
            <div class="relative">
                <div class="floating-animation">
                    <div class="bg-gradient-to-br from-emerald-400 to-teal-500 rounded-3xl p-8 shadow-2xl">
                        <div class="bg-white rounded-2xl p-6">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                                    <i data-lucide="heart" class="w-6 h-6 text-emerald-600"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900">Passion for Knowledge</h3>
                                    <p class="text-sm text-slate-600">Vibes & Good Reads</p>
                                </div>
                            </div>
                            <p class="text-slate-600 text-sm">
                                "Every book is a portal to new worlds. We're opening millions of portals for you. ✨"
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VALUES SECTION -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">
                Our Core Values
            </h2>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">
                What makes us different? It's all about the vibe we bring 🔥
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="glass rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mb-6">
                    <i data-lucide="infinity" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-4">Unlimited Access</h3>
                <p class="text-slate-600 leading-relaxed">
                    We're breaking barriers. Quality knowledge should be accessible to everyone, 
                    anytime, anywhere. No cap! 🌍
                </p>
            </div>

            <div class="glass rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6">
                    <i data-lucide="zap" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-4">Always Innovating</h3>
                <p class="text-slate-600 leading-relaxed">
                    Tech evolves, so do we. Every feature is designed to give you 
                    a reading experience that's more personal and lowkey addictive. 📱✨
                </p>
            </div>

            <div class="glass rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                    <i data-lucide="users" class="w-8 h-8 text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-4">Community Vibes</h3>
                <p class="text-slate-600 leading-relaxed">
                    We're building more than a library - we're creating a global squad 
                    where everyone inspires each other and shares the knowledge. 🤝💡
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="py-20">
    <div class="max-w-4xl mx-auto px-8 text-center">
        <h2 class="text-4xl font-bold text-slate-900 mb-6">
            Ready to Start Your Reading Journey?
        </h2>
        <p class="text-xl text-slate-600 mb-8 max-w-2xl mx-auto">
            Join thousands of readers who've already discovered their next obsession 📖💫
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('books.index') }}"
               class="px-8 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold rounded-2xl 
                      hover:from-emerald-700 hover:to-teal-700 transition-all duration-300 shadow-xl hover:shadow-2xl 
                      hover:-translate-y-1">
                Explore Collection
            </a>
            <a href="{{ route('register') }}"
               class="px-8 py-4 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-2xl 
                      hover:bg-emerald-50 transition-all duration-300">
                Join Now
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-slate-900 text-slate-400 py-12">
    <div class="max-w-7xl mx-auto px-8 text-center">
        <div class="flex items-center justify-center gap-3 mb-4">
            <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-gradient-to-br from-emerald-500 to-cyan-500">
                <i data-lucide="book-open" class="w-4 h-4 text-white"></i>
            </div>
            <span class="text-lg font-bold text-white">BookVerse</span>
        </div>
        <p class="text-slate-500">
            © 2026 BookVerse. Made with 💚 for book lovers everywhere.
        </p>
    </div>
</footer>

<script>
    lucide.createIcons();
</script>
</body>
</html>
