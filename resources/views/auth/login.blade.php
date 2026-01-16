<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Guest Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,700;0,800;1,800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* Background Emerald Gelap dengan tekstur radial */
            background: radial-gradient(circle at center, #065f46 0%, #064e3b 100%);
            min-height: screen;
        }
        .glass-card {
            background: rgba(16, 185, 129, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .emerald-gradient-card {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    {{-- Overlay Pola Titik (Dot Pattern) --}}
    <div class="fixed inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(#fff 0.5px, transparent 0.5px); background-size: 30px 30px;"></div>

    <div class="w-full max-w-lg relative z-10">
        {{-- Header: Logo & Title --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-white rounded-[2rem] shadow-2xl mb-4 transform rotate-3">
                <i class="fas fa-id-card-alt text-emerald-600 text-4xl"></i>
            </div>
            <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">
                E-Guest<span class="text-emerald-300"> Book</span>
            </h1>
            <p class="text-emerald-100/60 text-xs font-bold uppercase tracking-[0.3em] mt-2">Sistem Manajemen Tamu</p>
        </div>

        {{-- Main Login Card --}}
        <div class="emerald-gradient-card rounded-[3rem] shadow-2xl border border-emerald-400/30 overflow-hidden">
            <div class="p-10 md:p-12">
                <div class="mb-8 text-white">
                    <h3 class="text-2xl font-black uppercase italic">Selamat Datang!</h3>
                    <p class="text-emerald-50/80 text-sm font-medium">Silakan login untuk mengakses dashboard.</p>
                </div>

                {{-- Alert Error --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-900/30 border border-emerald-400/50 backdrop-blur-sm">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-center gap-2 text-white text-xs font-bold">
                                <i class="fas fa-exclamation-triangle text-emerald-300"></i>
                                <p>{{ $error }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    {{-- Input Email --}}
                    <div class="space-y-2">
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-white/50 group-focus-within:text-white transition-colors"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full pl-12 pr-6 py-4 rounded-full bg-white text-emerald-900 font-bold outline-none ring-4 ring-transparent focus:ring-emerald-300/30 transition-all placeholder:text-emerald-900/30 shadow-inner"
                                placeholder="Alamat Email">
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div class="space-y-2">
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-white/50 group-focus-within:text-white transition-colors"></i>
                            </div>
                            <input type="password" name="password" required
                                class="w-full pl-12 pr-6 py-4 rounded-full bg-white text-emerald-900 font-bold outline-none ring-4 ring-transparent focus:ring-emerald-300/30 transition-all placeholder:text-emerald-900/30 shadow-inner"
                                placeholder="Kata Sandi">
                        </div>
                    </div>

                    <div class="flex justify-center">
                        <a href="#" class="text-xs font-black uppercase tracking-widest text-emerald-100 hover:text-white transition-colors">Lupa Kata Sandi?</a>
                    </div>

                    {{-- Tombol Login --}}
                    <button type="submit" 
                        class="w-full bg-emerald-900 hover:bg-black text-white font-black uppercase tracking-[0.2em] py-5 rounded-full shadow-xl transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3">
                        <i class="fas fa-user-check"></i>
                        Login
                    </button>
                </form>
            </div>
            
            {{-- Footer Card --}}
            <div class="bg-emerald-900/40 p-6 text-center border-t border-emerald-400/20 backdrop-blur-md">
                <p class="text-[10px] font-black text-emerald-100 uppercase tracking-widest">
                    &copy; 2026 {{ config('app.name') }} &bull; Guest System
                </p>
            </div>
        </div>
    </div>

</body>
</html>