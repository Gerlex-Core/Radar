@extends('layouts.feed')

@section('title', 'Reportes Públicos')

@section('content')
    {{-- Map Section --}}
    <section class="relative h-[55vh] w-full bg-slate-200 overflow-hidden rounded-b-[2.5rem] shadow-lg z-0">
        <div id="map" class="h-full w-full z-0 grayscale-[30%]"></div>
        
        <div class="absolute bottom-0 left-0 right-0 h-32 map-gradient pointer-events-none z-[400]"></div>

        <div class="absolute top-24 left-1/2 -translate-x-1/2 z-[400]">
            <div class="glass px-4 py-2 rounded-full shadow-lg border border-white/50 flex items-center gap-2 animate-float">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                </span>
                <span class="text-xs font-bold text-slate-700">{{ $reportes->total() }} Reportes Activos</span>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <main class="max-w-2xl mx-auto px-4 -mt-12 relative z-10 pb-32">
        
        {{-- Category Filters --}}
        <div class="flex gap-3 overflow-x-auto hide-scrollbar pb-6 px-1 snap-x">
            <a href="{{ route('home', array_merge(request()->except('categoria', 'orden'), ['orden' => 'populares'])) }}" 
               class="snap-start category-chip {{ request('orden') == 'populares' ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/20' : 'bg-white text-slate-600 shadow-sm border border-gray-100 hover:bg-gray-50' }} px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition">
                🔥 Urgentes
            </a>
            @foreach($categorias as $cat)
            <a href="{{ route('home', array_merge(request()->except('categoria'), ['categoria' => $cat->id])) }}" 
               class="snap-start category-chip {{ request('categoria') == $cat->id ? 'bg-slate-900 text-white shadow-lg shadow-slate-900/20' : 'bg-white text-slate-600 shadow-sm border border-gray-100 hover:bg-gray-50' }} px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition">
                {{ $cat->descripcion }}
            </a>
            @endforeach
            @if(request('categoria') || request('zona') || request('orden'))
            <a href="{{ route('home') }}" 
               class="snap-start bg-red-50 text-red-600 border border-red-100 px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap hover:bg-red-100 transition">
                <i class="fa-solid fa-xmark mr-1"></i> Limpiar
            </a>
            @endif
        </div>

        {{-- Reports List --}}
        <div class="space-y-5">
            @forelse($reportes as $reporte)
            <article class="report-card bg-white rounded-3xl p-4 shadow-soft border border-gray-50 hover:shadow-lg cursor-pointer group" onclick="window.location='{{ route('reportes.show', $reporte) }}'">
                <div class="flex gap-4">
                    {{-- Image --}}
                    <div class="relative w-24 h-24 flex-shrink-0">
                        @if($reporte->fotos_url && count($reporte->fotos_url))
                            <img src="{{ Storage::url($reporte->fotos_url[0]) }}" class="w-full h-full object-cover rounded-2xl group-hover:scale-105 transition duration-500" alt="{{ $reporte->titulo }}">
                        @else
                            <div class="w-full h-full rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                                <i class="fa-solid fa-image text-slate-300 text-2xl"></i>
                            </div>
                        @endif
                        
                        {{-- Status badge --}}
                        <div class="absolute -bottom-2 -right-2 p-1.5 rounded-lg shadow-sm
                            @if($reporte->estado === 'pendiente') bg-amber-50 text-amber-600 border border-amber-100
                            @elseif($reporte->estado === 'aprobado') bg-green-50 text-green-600 border border-green-100
                            @else bg-red-50 text-red-600 border border-red-100 @endif">
                            @if($reporte->estado === 'pendiente')
                                <i class="fa-solid fa-clock text-sm"></i>
                            @elseif($reporte->estado === 'aprobado')
                                <i class="fa-solid fa-check text-sm"></i>
                            @else
                                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="flex-1 py-1">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-bold text-slate-800 text-lg leading-tight group-hover:text-libre-green transition line-clamp-2">
                                {{ Str::limit($reporte->titulo, 50) }}
                            </h3>
                            <span class="text-[0.65rem] font-bold px-2 py-1 rounded-full uppercase tracking-wide flex-shrink-0 ml-2
                                @if($reporte->estado === 'pendiente') text-amber-600 bg-amber-50
                                @elseif($reporte->estado === 'aprobado') text-green-600 bg-green-50
                                @else text-red-600 bg-red-50 @endif">
                                {{ ucfirst($reporte->estado) }}
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm leading-relaxed line-clamp-2">{{ Str::limit($reporte->descripcion, 80) }}</p>
                        
                        <div class="mt-3 flex items-center justify-between">
                            @if($reporte->zona)
                            <span class="text-xs font-semibold text-slate-400 flex items-center gap-1">
                                <i class="fa-solid fa-map-pin text-libre-yellow"></i> {{ $reporte->zona->descripcion }}
                            </span>
                            @else
                            <span class="text-xs font-semibold text-slate-400">{{ $reporte->fecha->format('d/m/Y') }}</span>
                            @endif
                            
                            <div class="flex items-center gap-3" onclick="event.stopPropagation()">
                                @auth
                                <button class="vote-btn text-slate-400 hover:text-libre-green text-sm flex items-center gap-1 transition {{ $reporte->likes->where('user_id', auth()->id())->where('tipo', 1)->count() ? 'voted' : '' }}"
                                        onclick="votar({{ $reporte->id }}, 1)" id="like-btn-{{ $reporte->id }}">
                                    <i class="fa-solid fa-arrow-up"></i> <span id="likes-{{ $reporte->id }}">{{ $reporte->likes_count }}</span>
                                </button>
                                @else
                                <span class="text-slate-400 text-sm flex items-center gap-1">
                                    <i class="fa-solid fa-arrow-up"></i> {{ $reporte->likes_count }}
                                </span>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </article>
            @empty
            {{-- Empty State --}}
            <div class="bg-white rounded-3xl p-8 shadow-soft border border-gray-50 text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-slate-100 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-search text-slate-400 text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-lg mb-2">No hay reportes</h3>
                <p class="text-slate-500 text-sm">No se encontraron reportes con los filtros seleccionados</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 text-libre-green hover:text-libre-greenLight font-semibold text-sm">
                    Ver todos los reportes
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
    // Init Map - La Guardia, Bolivia
    const map = L.map('map', {zoomControl: false}).setView([-17.886, -63.325], 13);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: ''
    }).addTo(map);

    // Report markers from database
    const reportes = @json($reportes->items());
    
    reportes.forEach(reporte => {
        if (reporte.latitud && reporte.longitud) {
            // Determine marker color based on status
            let color = '#ef4444'; // red for pending
            if (reporte.estado === 'aprobado') color = '#22c55e'; // green
            if (reporte.estado === 'rechazado') color = '#94a3b8'; // gray
            
            const icon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style='background-color:${color}; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 10px ${color}50;'></div>`,
                iconSize: [12, 12],
                iconAnchor: [6, 6]
            });
            
            const marker = L.marker([reporte.latitud, reporte.longitud], {icon: icon}).addTo(map);
            
            // Popup with report info
            marker.bindPopup(`
                <div style="min-width: 150px;">
                    <strong style="font-size: 14px;">${reporte.titulo.substring(0, 30)}...</strong>
                    <p style="font-size: 12px; color: #64748b; margin: 4px 0;">${reporte.descripcion.substring(0, 50)}...</p>
                    <a href="/reportes/${reporte.id}" style="font-size: 12px; color: #008B38; text-decoration: none;">Ver detalle →</a>
                </div>
            `);
        }
    });

    // If there are reports with coordinates, fit bounds
    const bounds = reportes
        .filter(r => r.latitud && r.longitud)
        .map(r => [r.latitud, r.longitud]);
    
    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [50, 50] });
    }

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
                document.getElementById(`likes-${reporteId}`).textContent = data.likes;
                
                const likeBtn = document.getElementById(`like-btn-${reporteId}`);
                likeBtn.classList.toggle('voted', data.user_vote === 1);
            }
        } catch (error) {
            console.error('Error al votar:', error);
        }
    }
    @endauth
</script>
@endpush
