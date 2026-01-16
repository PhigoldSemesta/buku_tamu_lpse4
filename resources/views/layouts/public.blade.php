<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - LPSE Karawang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #065f46 0%, #064e3b 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="p-4 md:p-8">
    <div class="max-w-2xl mx-auto">
        {{-- Logo Header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-[2rem] shadow-2xl mb-4 transform rotate-3">
                <i class="fas fa-id-card-alt text-emerald-600 text-3xl"></i>
            </div>
            <h1 class="text-2xl font-black text-white uppercase italic tracking-tighter">LPSE <span class="text-emerald-300">Karawang</span></h1>
        </div>

        @yield('content')

        <footer class="text-center text-emerald-400/50 text-[10px] mt-10 uppercase tracking-widest font-bold">
            &copy; 2026 &bull; Digital Guest Registration System
        </footer>
    </div>
</body>
</html>