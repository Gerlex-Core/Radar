@extends('layouts.feed')

@section('title', 'Feed de Reportes')

@section('content')
    {{-- Top Stats Banner --}}
    <section class="pt-20 px-4">
        <div class="max-w-2xl mx-auto">
            <div class="glass px-4 py-3 rounded-2xl shadow-lg border border-white/50 flex items-center justify-center gap-2 animate-float">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-libre-green opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-libre-green"></span>
                </span>
                <span class="text-sm font-bold text-slate-700">{{ $totalReportes }} Reportes Verificados</span>
            </div>
        </div>
    </section>

    {{-- Mini Mapa con Reportes Populares --}}
    <section class="px-4 mt-6">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden">
                <div class="p-4 pb-2 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-fire-flame-curved text-orange-500"></i> Reportes Más Populares
                    </h3>
                    <span class="text-xs text-slate-400 font-medium">
                        @if(isset($reportesPopulares) && $reportesPopulares->count() > 0)
                            {{ $reportesPopulares->count() }} en el mapa
                        @else
                            Mapa de La Guardia
                        @endif
                    </span>
                </div>
                <div id="mini-map" class="h-48 w-full rounded-b-3xl"></div>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <main class="max-w-2xl mx-auto px-4 pt-6 pb-32">

        {{-- Category Filters --}}
        <div class="flex gap-3 overflow-x-auto hide-scrollbar pb-6 px-1 snap-x">
            <a href="{{ route('dashboard') }}" 
               class="snap-start {{ !request('categoria') ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/20' : 'bg-white text-slate-600 shadow-sm border border-gray-100 hover:bg-gray-50' }} px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap active:scale-95 transition">
                <i class="fa-solid fa-fire mr-1"></i> Todos
            </a>
            @foreach($categorias as $cat)
            <a href="{{ route('dashboard', ['categoria' => $cat->id]) }}" 
               class="snap-start {{ request('categoria') == $cat->id ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/20' : 'bg-white text-slate-600 shadow-sm border border-gray-100 hover:bg-gray-50' }} px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap active:scale-95 transition">
                {{ $cat->descripcion }}
            </a>
            @endforeach
        </div>

        {{-- Feed de Reportes --}}
        <div class="space-y-5">
            @forelse($reportes as $reporte)
            <article class="bg-white rounded-3xl shadow-soft border border-gray-50 hover:shadow-lg transition duration-300 overflow-hidden">
                
                {{-- Post Header --}}
                <div class="p-4 pb-0">
                    <div class="flex items-center gap-3 mb-3">
                        {{-- Avatar --}}
                        <div class="h-10 w-10 bg-gradient-to-br from-libre-green to-libre-greenLight rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm">
                            {{ strtoupper(substr($reporte->user->nombre, 0, 1)) }}{{ strtoupper(substr($reporte->user->apellidoP, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-slate-800 text-sm">{{ $reporte->user->nombre }} {{ $reporte->user->apellidoP }}</p>
                            <div class="flex items-center gap-2 text-xs text-slate-400">
                                <span>{{ $reporte->fecha->diffForHumans() }}</span>
                                <span>•</span>
                                <span style="color: {{ $reporte->categoria->color ?? '#6366f1' }}">{{ $reporte->categoria->descripcion ?? 'Sin categoría' }}</span>
                            </div>
                        </div>
                        @if($reporte->zona)
                        <span class="text-xs font-semibold text-slate-400 flex items-center gap-1 bg-slate-50 px-2 py-1 rounded-full">
                            <i class="fa-solid fa-map-pin text-libre-yellow"></i> {{ $reporte->zona->descripcion }}
                        </span>
                        @endif
                    </div>

                    {{-- Title & Description --}}
                    <a href="{{ route('reportes.show', $reporte) }}" class="block group">
                        <h3 class="font-bold text-slate-800 text-lg leading-tight group-hover:text-libre-green transition mb-2">{{ $reporte->titulo }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-3">{{ Str::limit($reporte->descripcion, 200) }}</p>
                    </a>
                </div>

                {{-- Image --}}
                @if($reporte->fotos_url && count($reporte->fotos_url))
                <a href="{{ route('reportes.show', $reporte) }}" class="block">
                    <div class="relative w-full aspect-video bg-slate-100 overflow-hidden">
                        <img src="{{ Storage::url($reporte->fotos_url[0]) }}" 
                             alt="{{ $reporte->titulo }}" 
                             class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        @if(count($reporte->fotos_url) > 1)
                        <div class="absolute bottom-2 right-2 bg-black/60 text-white text-xs px-2 py-1 rounded-full backdrop-blur">
                            <i class="fa-solid fa-images mr-1"></i>+{{ count($reporte->fotos_url) - 1 }}
                        </div>
                        @endif
                    </div>
                </a>
                @endif

                {{-- Actions (Like/Dislike) --}}
                <div class="p-4 pt-3 border-t border-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            @auth
                            @php
                                $userVote = $reporte->likes->where('user_id', auth()->id())->first();
                            @endphp
                            <button onclick="votar({{ $reporte->id }}, 1)" 
                                    id="like-btn-{{ $reporte->id }}"
                                    class="vote-btn flex items-center gap-2 transition {{ $userVote && $userVote->tipo == 1 ? 'text-libre-green' : 'text-slate-400 hover:text-libre-green' }}">
                                <i class="fa-solid fa-arrow-up"></i>
                                <span id="likes-{{ $reporte->id }}" class="font-bold">{{ $reporte->likes_count }}</span>
                            </button>
                            <button onclick="votar({{ $reporte->id }}, -1)" 
                                    id="dislike-btn-{{ $reporte->id }}"
                                    class="vote-btn flex items-center gap-2 transition {{ $userVote && $userVote->tipo == -1 ? 'text-red-500' : 'text-slate-400 hover:text-red-500' }}">
                                <i class="fa-solid fa-arrow-down"></i>
                                <span id="dislikes-{{ $reporte->id }}" class="font-bold">{{ $reporte->dislikes_count }}</span>
                            </button>
                            @else
                            <span class="text-slate-400 text-sm flex items-center gap-3">
                                <span><i class="fa-solid fa-arrow-up mr-1"></i>{{ $reporte->likes_count }}</span>
                                <span><i class="fa-solid fa-arrow-down mr-1"></i>{{ $reporte->dislikes_count }}</span>
                            </span>
                            @endauth
                        </div>
                        
                        <a href="{{ route('reportes.show', $reporte) }}" class="text-sm font-semibold text-libre-green hover:text-libre-greenLight transition flex items-center gap-1">
                            Ver más <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            {{-- Empty State --}}
            <div class="bg-white rounded-3xl p-8 shadow-soft border border-gray-50 text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-slate-100 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-inbox text-slate-400 text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-lg mb-2">No hay reportes aún</h3>
                <p class="text-slate-500 text-sm mb-4">Sé el primero en reportar una incidencia</p>
                <a href="{{ route('reportes.create') }}" class="inline-flex items-center gap-2 bg-libre-green hover:bg-libre-greenLight text-white font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                    <i class="fa-solid fa-plus"></i> Crear Reporte
                </a>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($reportes->hasPages())
        <div class="mt-8 flex justify-center">
            <div class="glass rounded-full px-4 py-2 flex items-center gap-2">
                @if($reportes->onFirstPage())
                    <span class="w-8 h-8 flex items-center justify-center text-slate-300 rounded-full">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $reportes->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-white rounded-full transition">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                @endif
                
                <span class="px-3 text-sm font-semibold text-slate-700">
                    {{ $reportes->currentPage() }} / {{ $reportes->lastPage() }}
                </span>
                
                @if($reportes->hasMorePages())
                    <a href="{{ $reportes->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-white rounded-full transition">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                @else
                    <span class="w-8 h-8 flex items-center justify-center text-slate-300 rounded-full">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
        @endif
    </main>
@endsection

@push('scripts')
<script>
// Mini Mapa con Reportes Populares
(function() {
    const mapElement = document.getElementById('mini-map');
    if (!mapElement) return;
    
    const miniMap = L.map('mini-map', {
        zoomControl: false,
        scrollWheelZoom: false,
        doubleClickZoom: false,
        dragging: true,
        attributionControl: false
    }).setView([-17.886, -63.325], 13);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: ''
    }).addTo(miniMap);

    @if(isset($reportesPopulares) && $reportesPopulares->count() > 0)
    const reportesPopulares = @json($reportesPopulares);
    const bounds = [];

    reportesPopulares.forEach((reporte, index) => {
        if (reporte.latitud && reporte.longitud) {
            bounds.push([reporte.latitud, reporte.longitud]);
            
            // Crear icono personalizado con número de ranking
            const icon = L.divIcon({
                className: 'custom-popular-marker',
                html: `
                    <div style="
                        background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
                        width: 28px;
                        height: 28px;
                        border-radius: 50%;
                        border: 3px solid white;
                        box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        font-size: 11px;
                        font-weight: bold;
                        cursor: pointer;
                    ">${index + 1}</div>
                `,
                iconSize: [28, 28],
                iconAnchor: [14, 14],
                popupAnchor: [0, -14]
            });

            const marker = L.marker([reporte.latitud, reporte.longitud], { icon: icon }).addTo(miniMap);

            // Popup con vista previa
            const popupContent = `
                <div style="min-width: 180px; padding: 4px;">
                    <p style="font-weight: 700; font-size: 13px; color: #1e293b; margin: 0 0 8px 0; line-height: 1.3;">
                        ${reporte.titulo.substring(0, 45)}${reporte.titulo.length > 45 ? '...' : ''}
                    </p>
                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                        <span style="
                            display: flex;
                            align-items: center;
                            gap: 4px;
                            font-size: 11px;
                            color: #f97316;
                            font-weight: 600;
                        ">
                            <i class="fa-solid fa-fire"></i> ${reporte.likes_count || 0} likes
                        </span>
                    </div>
                    <a href="/reportes/${reporte.id}" style="
                        display: block;
                        background: linear-gradient(135deg, #008B38 0%, #00a040 100%);
                        color: white;
                        text-decoration: none;
                        padding: 8px 12px;
                        border-radius: 8px;
                        font-size: 12px;
                        font-weight: 600;
                        text-align: center;
                        transition: all 0.2s;
                    " onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                        Ver Reporte <i class="fa-solid fa-arrow-right" style="margin-left: 4px;"></i>
                    </a>
                </div>
            `;

            marker.bindPopup(popupContent, {
                closeButton: true,
                className: 'custom-popup'
            });
        }
    });

    // Ajustar bounds si hay reportes
    if (bounds.length > 1) {
        miniMap.fitBounds(bounds, { padding: [30, 30] });
    } else if (bounds.length === 1) {
        miniMap.setView(bounds[0], 14);
    }
    @endif
})();

@auth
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
            document.getElementById(`likes-${reporteId}`).textContent = data.likes;
            document.getElementById(`dislikes-${reporteId}`).textContent = data.dislikes;
            
            const likeBtn = document.getElementById(`like-btn-${reporteId}`);
            const dislikeBtn = document.getElementById(`dislike-btn-${reporteId}`);
            
            // Reset classes
            likeBtn.classList.remove('text-libre-green');
            dislikeBtn.classList.remove('text-red-500');
            likeBtn.classList.add('text-slate-400');
            dislikeBtn.classList.add('text-slate-400');
            
            // Apply active state
            if (data.user_vote === 1) {
                likeBtn.classList.remove('text-slate-400');
                likeBtn.classList.add('text-libre-green');
            } else if (data.user_vote === -1) {
                dislikeBtn.classList.remove('text-slate-400');
                dislikeBtn.classList.add('text-red-500');
            }
        }
    } catch (error) {
        console.error('Error al votar:', error);
    }
}
@endauth
</script>
@endpush
