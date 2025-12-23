<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="LIBRES - Plataforma de Reportes Ciudadanos para La Guardia">
    <title>@yield('title', 'LIBRES') | La Guardia</title>
    
    {{-- Vite Assets - Tailwind compilado localmente --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        /* Classes específicas del feed que no están en Tailwind */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .glass { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .map-gradient { background: linear-gradient(to top, rgba(248,250,252,1) 0%, rgba(248,250,252,0) 20%); }
        
        /* Report cards */
        .report-card { transition: all 0.3s ease; }
        .report-card:hover { transform: translateY(-2px); }
        
        /* Line clamp */
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        
        /* Category chips */
        .category-chip { transition: all 0.2s ease; }
        .category-chip:active { transform: scale(0.95); }
        
        /* Loading skeleton */
        .skeleton { background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%); background-size: 200% 100%; animation: skeleton-loading 1.5s infinite; }
        @keyframes skeleton-loading { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        
        /* Map marker pulse */
        .marker-pulse { animation: pulse-marker 2s infinite; }
        @keyframes pulse-marker { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }
        
        /* Vote buttons */
        .vote-btn { transition: all 0.2s ease; }
        .vote-btn:hover { transform: scale(1.05); }
        .vote-btn:active { transform: scale(0.95); }
        .vote-btn.voted { color: #008B38; }

        /* Leaflet custom fixes */
        .leaflet-popup-content-wrapper { border-radius: 12px !important; }
        .leaflet-popup-content { margin: 8px 12px !important; }
        
        /* Colores del tema para uso directo */
        .bg-libre-surface { background-color: #F8FAFC; }
        .bg-libre-green { background-color: #008B38; }
        .hover\:bg-libre-greenLight:hover { background-color: #00a643; }
        .text-libre-green { color: #008B38; }
        .text-libre-greenLight { color: #00a643; }
        .text-libre-yellow { color: #FACC15; }
        .selection\:bg-libre-yellow::selection { background-color: #FACC15; }
        .selection\:text-libre-dark::selection { color: #052e16; }
        .shadow-soft { box-shadow: 0 10px 40px -10px rgba(0, 139, 56, 0.15); }
    </style>
    
    @stack('styles')
</head>
<body class="bg-libre-surface text-slate-800 antialiased selection:bg-libre-yellow selection:text-libre-dark">

    {{-- Header --}}
    <header class="fixed top-0 w-full z-40 transition-all duration-300">
        <div class="absolute inset-0 glass border-b border-white/20 shadow-sm"></div>
        <div class="max-w-5xl mx-auto px-4 h-16 relative flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group cursor-pointer">
                <div class="relative">
                    <div class="absolute inset-0 bg-libre-yellow blur opacity-40 group-hover:opacity-70 transition duration-500 rounded-full"></div>
                    <div class="relative bg-white h-10 w-10 rounded-full flex items-center justify-center border border-gray-100 shadow-sm text-libre-green text-lg">
                        <i class="fa-solid fa-dove transform group-hover:-rotate-12 transition duration-300"></i>
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="font-black text-xl tracking-tighter text-slate-900 leading-none">LIBRES</span>
                    <span class="text-[0.65rem] font-bold text-libre-green uppercase tracking-widest">La Guardia</span>
                </div>
            </a>
            
            {{-- Navigation --}}
            <div class="flex items-center gap-2">
                @auth
                    {{-- Profile --}}
                    <a href="{{ route('perfil') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full h-9 w-9 flex items-center justify-center transition" title="Mi Perfil">
                        <i class="fa-regular fa-user"></i>
                    </a>
                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-gray-100 hover:bg-red-50 hover:text-red-500 text-gray-600 rounded-full h-9 w-9 flex items-center justify-center transition" title="Cerrar Sesión">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-libre-green hover:bg-libre-greenLight text-white font-semibold text-sm px-4 py-2 rounded-full transition shadow-sm">
                        Iniciar Sesión
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Toast Notifications --}}
    <div class="fixed top-20 right-4 z-50 flex flex-col gap-2">
        @if(session('success'))
        <div class="glass px-4 py-3 rounded-xl shadow-lg border border-green-100 flex items-center gap-3 animate-fade-in-down">
            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                <i class="fa-solid fa-check"></i>
            </div>
            <span class="text-sm font-medium text-slate-700">{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="glass px-4 py-3 rounded-xl shadow-lg border border-red-100 flex items-center gap-3 animate-fade-in-down">
            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <i class="fa-solid fa-xmark"></i>
            </div>
            <span class="text-sm font-medium text-slate-700">{{ session('error') }}</span>
        </div>
        @endif
    </div>

    {{-- Main Content --}}
    @yield('content')

    {{-- Floating Action Button (Mobile) --}}
    @auth
    <div class="fixed bottom-6 right-6 z-40">
        <a href="{{ route('reportes.create') }}" class="group relative flex items-center justify-center h-16 w-16 bg-slate-900 hover:bg-black text-white rounded-[1.2rem] shadow-2xl shadow-slate-900/40 transition-all duration-300 hover:scale-105 active:scale-95">
            <i class="fa-solid fa-plus text-2xl group-hover:rotate-90 transition duration-300"></i>
            <span class="absolute -top-1 -right-1 flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-libre-yellow opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-libre-yellow"></span>
            </span>
        </a>
    </div>
    @endauth

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>
