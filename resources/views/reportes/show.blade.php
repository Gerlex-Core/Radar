@extends('layouts.feed')

@section('title', $reporte->titulo)

@section('content')
    {{-- Hero Image Section --}}
    @if($reporte->fotos_url && count($reporte->fotos_url))
    <section class="relative h-[40vh] w-full bg-slate-200 overflow-hidden">
        <img src="{{ Storage::url($reporte->fotos_url[0]) }}" class="w-full h-full object-cover" alt="{{ $reporte->titulo }}">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        
        {{-- Back button --}}
        <a href="{{ url()->previous() }}" class="absolute top-20 left-4 glass px-4 py-2 rounded-full shadow-lg flex items-center gap-2 text-slate-700 text-sm font-semibold hover:bg-white transition z-10">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
        
        {{-- Photo count indicator --}}
        @if(count($reporte->fotos_url) > 1)
        <button onclick="openGallery()" class="absolute bottom-4 right-4 glass px-4 py-2 rounded-full shadow-lg flex items-center gap-2 text-slate-700 text-sm font-semibold hover:bg-white transition">
            <i class="fa-solid fa-images"></i> {{ count($reporte->fotos_url) }} fotos
        </button>
        @endif
    </section>
    @else
    {{-- No image header --}}
    <section class="h-24 bg-gradient-to-r from-libre-green to-libre-greenLight">
        <a href="{{ url()->previous() }}" class="absolute top-20 left-4 glass px-4 py-2 rounded-full shadow-lg flex items-center gap-2 text-slate-700 text-sm font-semibold hover:bg-white transition z-10">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
    </section>
    @endif

    {{-- Main Content --}}
    <main class="max-w-2xl mx-auto px-4 -mt-8 relative z-10 pb-32">
        {{-- Report Card --}}
        <article class="bg-white rounded-3xl shadow-xl border border-gray-50 overflow-hidden">
            {{-- Header --}}
            <div class="p-6 pb-4">
                {{-- Status and Category --}}
                <div class="flex items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                        @if($reporte->estado === 'pendiente') bg-amber-100 text-amber-700
                        @elseif($reporte->estado === 'aprobado') bg-green-100 text-green-700
                        @else bg-red-100 text-red-700 @endif">
                        <i class="fa-solid @if($reporte->estado === 'pendiente') fa-clock @elseif($reporte->estado === 'aprobado') fa-check @else fa-triangle-exclamation @endif mr-1"></i>
                        {{ ucfirst($reporte->estado) }}
                    </span>
                    @if($reporte->categoria)
                    <span class="px-3 py-1 rounded-full text-xs font-bold" style="background: {{ $reporte->categoria->color ?? '#6366f1' }}15; color: {{ $reporte->categoria->color ?? '#6366f1' }}">
                        {{ $reporte->categoria->descripcion }}
                    </span>
                    @endif
                </div>
                
                {{-- Title --}}
                <h1 class="text-2xl font-bold text-slate-900 mb-2 leading-tight">{{ $reporte->titulo }}</h1>
                
                {{-- Meta --}}
                <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500">
                    <span class="flex items-center gap-1">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $reporte->fecha->format('d M, Y') }}
                    </span>
                    @if($reporte->zona)
                    <span class="flex items-center gap-1">
                        <i class="fa-solid fa-map-pin text-libre-yellow"></i>
                        {{ $reporte->zona->descripcion }}
                    </span>
                    @endif
                </div>
            </div>
            
            {{-- Divider --}}
            <div class="h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mx-6"></div>
            
            {{-- Description --}}
            <div class="p-6">
                <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-align-left text-libre-green"></i> Descripción
                </h3>
                <p class="text-slate-600 leading-relaxed whitespace-pre-wrap">{{ $reporte->descripcion }}</p>
            </div>
            
            {{-- Mini Map --}}
            @if($reporte->latitud && $reporte->longitud)
            <div class="px-6 pb-6">
                <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot text-libre-green"></i> Ubicación
                </h3>
                <div class="relative rounded-2xl overflow-hidden border border-gray-100 shadow-soft">
                    <div id="mini-map" class="h-48 w-full"></div>
                    
                    {{-- Coordinates overlay --}}
                    <div class="absolute bottom-3 left-3 glass px-3 py-1.5 rounded-lg text-xs font-mono text-slate-600">
                        {{ number_format($reporte->latitud, 4) }}, {{ number_format($reporte->longitud, 4) }}
                    </div>
                    
                    {{-- Open in Maps button --}}
                    <a href="https://www.google.com/maps?q={{ $reporte->latitud }},{{ $reporte->longitud }}" 
                       target="_blank"
                       class="absolute bottom-3 right-3 glass px-3 py-1.5 rounded-lg text-xs font-semibold text-libre-green hover:bg-white transition flex items-center gap-1">
                        <i class="fa-solid fa-external-link"></i> Abrir en Maps
                    </a>
                </div>
            </div>
            @endif
            
            {{-- Voting Section (only for approved reports) --}}
            @if($reporte->estado === 'aprobado')
            <div class="bg-slate-50 p-6">
                <h3 class="font-semibold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-heart text-red-500"></i> ¿Este reporte es relevante?
                </h3>
                
                @auth
                <div class="flex gap-3">
                    <button onclick="votar({{ $reporte->id }}, 1)" id="like-btn"
                            class="flex-1 vote-btn py-3 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition
                            {{ $userVote && $userVote->tipo === 1 ? 'bg-libre-green text-white' : 'bg-white text-slate-600 border border-gray-200 hover:border-libre-green hover:text-libre-green' }}">
                        <i class="fa-solid fa-thumbs-up"></i>
                        <span id="likes-count">{{ $reporte->likes_count }}</span> Me parece importante
                    </button>
                    <button onclick="votar({{ $reporte->id }}, -1)" id="dislike-btn"
                            class="vote-btn py-3 px-4 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition
                            {{ $userVote && $userVote->tipo === -1 ? 'bg-red-500 text-white' : 'bg-white text-slate-600 border border-gray-200 hover:border-red-500 hover:text-red-500' }}">
                        <i class="fa-solid fa-thumbs-down"></i>
                        <span id="dislikes-count">{{ $reporte->dislikes_count }}</span>
                    </button>
                </div>
                @else
                <div class="bg-white rounded-xl p-4 text-center border border-gray-100">
                    <p class="text-slate-600 text-sm">
                        <a href="{{ route('login') }}" class="text-libre-green font-semibold hover:underline">Inicia sesión</a> para votar.
                    </p>
                </div>
                @endauth
            </div>
            @endif
            
            {{-- Rejection Notice --}}
            @if($reporte->estado === 'rechazado' && $reporte->motivo_rechazo)
            <div class="bg-red-50 border-t border-red-100 p-6">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-ban text-red-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-red-800 mb-1">Motivo del rechazo</h4>
                        <p class="text-red-700 text-sm">{{ $reporte->motivo_rechazo }}</p>
                    </div>
                </div>
            </div>
            @endif
            
            {{-- Moderation Info --}}
            @if($reporte->moderador && $reporte->fecha_moderacion)
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                <p class="text-xs text-slate-500 flex items-center gap-2">
                    <i class="fa-solid fa-shield-check"></i>
                    Moderado el {{ $reporte->fecha_moderacion->format('d/m/Y H:i') }}
                </p>
            </div>
            @endif
        </article>
        
        {{-- Action Buttons (Owner only) --}}
        @if(auth()->check() && $reporte->user_id === auth()->id() && $reporte->estado === 'pendiente')
        <div class="mt-6 flex gap-3">
            <a href="{{ route('reportes.edit', $reporte) }}" 
               class="flex-1 bg-white text-slate-700 border border-gray-200 py-3 rounded-xl font-semibold text-center hover:bg-gray-50 transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-pen"></i> Editar
            </a>
            <form action="{{ route('reportes.destroy', $reporte) }}" method="POST" class="flex-1" onsubmit="return confirm('¿Eliminar este reporte?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-50 text-red-600 border border-red-100 py-3 rounded-xl font-semibold hover:bg-red-100 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-trash"></i> Eliminar
                </button>
            </form>
        </div>
        @endif
    </main>

    {{-- Image Gallery Modal --}}
    @if($reporte->fotos_url && count($reporte->fotos_url) > 1)
    <div id="gallery-modal" class="image-modal fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4">
        <button onclick="closeGallery()" class="absolute top-6 right-6 w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
        
        <div class="relative max-w-4xl w-full">
            <img id="gallery-image" src="" class="max-h-[80vh] mx-auto rounded-xl object-contain" alt="Foto">
            
            <button onclick="prevImage()" class="absolute left-0 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button onclick="nextImage()" class="absolute right-0 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
            
            <div id="gallery-counter" class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-black/50 px-4 py-2 rounded-full text-white text-sm font-medium"></div>
        </div>
    </div>
    @endif
@endsection

@push('scripts')
<script>
    @if($reporte->latitud && $reporte->longitud)
    // Init Mini Map
    const miniMap = L.map('mini-map', {
        zoomControl: false,
        dragging: false,
        scrollWheelZoom: false
    }).setView([{{ $reporte->latitud }}, {{ $reporte->longitud }}], 16);
    
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: ''
    }).addTo(miniMap);

    // Add marker
    const icon = L.divIcon({
        className: 'custom-div-icon',
        html: "<div class='marker-pulse' style='background-color:#ef4444; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.3);'></div>",
        iconSize: [16, 16],
        iconAnchor: [8, 8]
    });
    L.marker([{{ $reporte->latitud }}, {{ $reporte->longitud }}], {icon: icon}).addTo(miniMap);
    @endif

    @auth
    // Vote function
    async function votar(reporteId, tipo) {
        try {
            const response = await fetch(`/reportes/${reporteId}/votar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ tipo })
            });
            
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('likes-count').textContent = data.likes;
                document.getElementById('dislikes-count').textContent = data.dislikes;
                
                const likeBtn = document.getElementById('like-btn');
                const dislikeBtn = document.getElementById('dislike-btn');
                
                // Update like button
                if (data.user_vote === 1) {
                    likeBtn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-gray-200');
                    likeBtn.classList.add('bg-libre-green', 'text-white');
                } else {
                    likeBtn.classList.add('bg-white', 'text-slate-600', 'border', 'border-gray-200');
                    likeBtn.classList.remove('bg-libre-green', 'text-white');
                }
                
                // Update dislike button
                if (data.user_vote === -1) {
                    dislikeBtn.classList.remove('bg-white', 'text-slate-600', 'border', 'border-gray-200');
                    dislikeBtn.classList.add('bg-red-500', 'text-white');
                } else {
                    dislikeBtn.classList.add('bg-white', 'text-slate-600', 'border', 'border-gray-200');
                    dislikeBtn.classList.remove('bg-red-500', 'text-white');
                }
            }
        } catch (error) {
            console.error('Error al votar:', error);
        }
    }
    @endauth

    @if($reporte->fotos_url && count($reporte->fotos_url) > 1)
    // Gallery
    const images = @json(array_map(fn($foto) => Storage::url($foto), $reporte->fotos_url));
    let currentImage = 0;

    function openGallery() {
        document.getElementById('gallery-modal').classList.add('active');
        showImage(0);
        document.body.style.overflow = 'hidden';
    }

    function closeGallery() {
        document.getElementById('gallery-modal').classList.remove('active');
        document.body.style.overflow = '';
    }

    function showImage(index) {
        currentImage = index;
        document.getElementById('gallery-image').src = images[index];
        document.getElementById('gallery-counter').textContent = `${index + 1} / ${images.length}`;
    }

    function prevImage() {
        showImage(currentImage > 0 ? currentImage - 1 : images.length - 1);
    }

    function nextImage() {
        showImage(currentImage < images.length - 1 ? currentImage + 1 : 0);
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (!document.getElementById('gallery-modal').classList.contains('active')) return;
        if (e.key === 'Escape') closeGallery();
        if (e.key === 'ArrowLeft') prevImage();
        if (e.key === 'ArrowRight') nextImage();
    });
    @endif
</script>
@endpush
