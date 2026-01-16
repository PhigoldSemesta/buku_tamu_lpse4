<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem LPSE') - UKPBJ Karawang</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .sidebar-transition { 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        }

        .sidebar-text {
            white-space: nowrap;
            overflow: hidden;
            transition: opacity 0.2s ease-in-out;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb {
            background: rgba(16, 185, 129, 0.2);
            border-radius: 10px;
        }

        /* Responsivitas HP: Sidebar menjadi drawer */
        @media (max-width: 768px) {
            #main-sidebar {
                position: fixed;
                height: 100vh;
                left: -100%; /* Sembunyi di kiri */
            }
            #main-sidebar.show-sidebar {
                left: 0;
            }
            #sidebar-overlay {
                display: none;
            }
            #sidebar-overlay.show-overlay {
                display: block;
            }
        }
    </style>
</head>
<body class="bg-emerald-50 font-sans antialiased text-slate-800">

    {{-- OVERLAY UNTUK MOBILE --}}
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-30 transition-opacity sidebar-transition hidden md:hidden"></div>

    <div class="flex min-h-screen overflow-hidden relative">
        
        {{-- ASIDE / SIDEBAR --}}
        <aside id="main-sidebar" class="sidebar-transition w-64 bg-emerald-600 text-white flex-shrink-0 flex flex-col shadow-2xl z-40">
            <div class="p-6 h-20 flex items-center border-b border-emerald-500 bg-emerald-700">
                <div class="flex items-center min-w-max">
                    <i class="fas fa-book-open text-emerald-300 text-xl"></i>
                    <span class="sidebar-text ml-3 font-bold tracking-wider uppercase text-sm">LPSE Karawang</span>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-2 mt-2 overflow-y-auto">
                <div class="sidebar-text px-4 py-2 text-[10px] font-black text-emerald-200 uppercase tracking-widest opacity-70">Main Menu</div>
                
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white shadow-lg backdrop-blur-md border border-white/30' : 'text-emerald-100 hover:bg-emerald-500 hover:text-white group' }}">
                    <i class="fas fa-chart-pie w-5 group-hover:scale-110 transition-transform text-center"></i>
                    <span class="sidebar-text ml-4 font-medium text-sm">Dashboard</span>
                </a>

                <a href="{{ route('tamu.index') }}" 
                   class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('tamu.index') ? 'bg-white/20 text-white shadow-lg backdrop-blur-md border border-white/30' : 'text-emerald-100 hover:bg-emerald-500 hover:text-white group' }}">
                    <i class="fas fa-users w-5 group-hover:scale-110 transition-transform text-center"></i>
                    <span class="sidebar-text ml-4 font-bold text-sm">Data Tamu</span>
                </a>
                
                <a href="{{ route('tamu.laporan') }}" 
                   class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 group {{ request()->routeIs('tamu.laporan') ? 'bg-white/20 text-white shadow-lg backdrop-blur-md border border-white/30' : 'text-emerald-100 hover:bg-emerald-500 hover:text-white' }}">
                    <i class="fas fa-file-contract w-5 group-hover:scale-110 transition-transform text-center"></i>
                    <span class="sidebar-text ml-4 font-medium text-sm">Laporan</span>
                </a>

                @if(Auth::user()->role === 'administrator')
                <a href="{{ route('users.index') }}" 
                   class="flex items-center py-3 px-4 rounded-xl transition-all duration-300 group {{ request()->routeIs('users.index') || request()->routeIs('users.create') || request()->routeIs('users.edit') ? 'bg-white/20 text-white shadow-lg backdrop-blur-md border border-white/30' : 'text-emerald-100 hover:bg-emerald-500 hover:text-white' }}">
                    <i class="fas fa-user-cog w-5 group-hover:scale-110 transition-transform text-center"></i>
                    <span class="sidebar-text ml-4 font-medium text-sm">Manajemen User</span>
                </a>
                @endif

                <div class="pt-4 mt-4 border-t border-emerald-500/50">
                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                        @csrf
                        <button type="submit" class="w-full flex items-center py-3 px-4 rounded-xl bg-red-500/10 hover:bg-red-500 transition-all text-red-200 hover:text-white group">
                            <i class="fas fa-sign-out-alt w-5 group-hover:scale-110 transition-transform text-center"></i>
                            <span class="sidebar-text ml-4 font-bold text-sm">Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
            
            <div class="p-4 border-t border-emerald-500 bg-emerald-700/50">
                <p class="sidebar-text text-[10px] uppercase tracking-widest text-emerald-300 text-center font-bold">UKPBJ Kab. Karawang</p>
            </div>
        </aside>

        {{-- MAIN CONTENT AREA --}}
        <main class="flex-1 flex flex-col min-w-0">
            {{-- HEADER / NAVBAR --}}
            <header class="bg-white h-20 flex justify-between items-center px-4 md:px-10 border-b border-slate-200 shadow-sm sticky top-0 z-10">
                <div class="flex items-center gap-3 md:gap-6">
                    {{-- Toggle Button --}}
                    <button onclick="toggleSidebar()" class="w-10 h-10 md:w-11 md:h-11 flex items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all duration-300 shadow-sm border border-emerald-100">
                        <i class="fas fa-bars-staggered text-base md:text-lg"></i>
                    </button>
                    <div class="leading-none">
                        <h1 class="text-slate-800 font-black text-sm md:text-lg tracking-tight uppercase">E-Guest Book</h1>
                    </div>
                </div>

                {{-- PROFILE MENU DINAMIS --}}
                <a href="{{ route('users.profile') }}" class="group flex items-center gap-3 hover:bg-emerald-50 p-1 md:p-2 rounded-2xl transition-all duration-300 border border-transparent hover:border-emerald-100 outline-none">
                    <div class="text-right hidden lg:block leading-tight">
                        <p class="text-sm font-black text-slate-800 group-hover:text-emerald-700 transition-colors">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest italic">Lihat Profil</p>
                    </div>
                    
                    <div class="relative">
                        <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=10b981&color=fff&bold=true' }}" 
                             alt="User Avatar"
                             class="w-9 h-9 md:w-11 md:h-11 rounded-xl md:rounded-2xl border-2 border-white shadow-md group-hover:scale-105 transition-all object-cover">
                        <span class="absolute -bottom-1 -right-1 w-3 h-3 md:w-4 md:h-4 bg-emerald-500 border-2 border-white rounded-full"></span>
                    </div>
                </a>
            </header>

            {{-- CONTENT WRAPPER --}}
            <div class="p-4 md:p-10 overflow-y-auto bg-emerald-50/50 flex-1">
                <div class="max-w-7xl mx-auto h-full">
                    {{-- Alert Berhasil --}}
                    @if(session('success'))
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: "{{ session('success') }}",
                                timer: 3000,
                                showConfirmButton: false
                            });
                        </script>
                    @endif

                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const texts = document.querySelectorAll('.sidebar-text');
            const isMobile = window.innerWidth <= 768;

            if (isMobile) {
                // Logika Mobile: Slide In/Out
                sidebar.classList.toggle('show-sidebar');
                overlay.classList.toggle('show-overlay');
            } else {
                // Logika Desktop: Mini/Full Sidebar
                if (sidebar.classList.contains('w-64')) {
                    sidebar.classList.remove('w-64');
                    sidebar.classList.add('w-20');
                    texts.forEach(t => {
                        t.style.opacity = '0';
                        setTimeout(() => t.classList.add('hidden'), 200);
                    });
                } else {
                    sidebar.classList.remove('w-20');
                    sidebar.classList.add('w-64');
                    setTimeout(() => {
                        texts.forEach(t => {
                            t.classList.remove('hidden');
                            setTimeout(() => t.style.opacity = '1', 50);
                        });
                    }, 100);
                }
            }
        }

        // Tutup sidebar otomatis jika layar di-resize ke desktop saat sidebar mobile terbuka
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                document.getElementById('main-sidebar').classList.remove('show-sidebar');
                document.getElementById('sidebar-overlay').classList.remove('show-overlay');
            }
        });
    </script>

    <script>
        {{-- KODE CROPPER ANDA TIDAK DIUBAH --}}
        let cropper;
        const avatarInput = document.getElementById('avatar-input');
        const imageToCrop = document.getElementById('image-to-crop');
        const cropperWrapper = document.getElementById('cropper-wrapper');
        const cropInstruction = document.getElementById('crop-instruction');
        const previewWrapper = document.getElementById('preview-wrapper');
        const previewImg = document.getElementById('preview-img');
        const croppedAvatarInput = document.getElementById('cropped_avatar');

        if(avatarInput) {
            avatarInput.onchange = function() {
                const files = avatarInput.files;
                if (files && files.length > 0) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        cropperWrapper.classList.remove('hidden');
                        if(cropInstruction) cropInstruction.classList.remove('hidden');
                        if(previewWrapper) previewWrapper.classList.add('hidden');
                        
                        imageToCrop.src = event.target.result;
                        if (cropper) cropper.destroy();
                        
                        cropper = new Cropper(imageToCrop, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 1,
                            responsive: true,
                            restore: false,
                            guides: true,
                            center: true,
                            highlight: false,
                            cropBoxMovable: false,
                            cropBoxResizable: false,
                            toggleDragModeOnDblclick: false,
                        });
                    };
                    reader.readAsDataURL(files[0]);
                }
            };
        }

        const profileForm = document.getElementById('profileForm');
        if(profileForm) {
            profileForm.onsubmit = function(e) {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        width: 512,
                        height: 512,
                    });
                    croppedAvatarInput.value = canvas.toDataURL('image/jpeg', 0.9);
                }
            };
        }
    </script>
</body>
</html>