@extends('layouts.app')

@section('title', 'Moderar Reporte')

@section('content')
<div class="container-lg">
    <div class="mb-6">
        <a href="{{ route('moderacion.index') }}" class="link-muted">← Volver a moderación</a>
    </div>
    
    <div class="grid grid-cols-3" style="gap: 1.5rem;">
        {{-- Contenido del reporte --}}
        <div style="grid-column: span 2;">
            <div class="card glass-card animate-fade-in-up">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="badge badge-{{ $reporte->estado }}">{{ $reporte->estado }}</span>
                        <h1 class="text-2xl font-bold mt-2">{{ $reporte->titulo }}</h1>
                        <div class="text-muted text-sm mt-2">
                            <span style="color: {{ $reporte->categoria->color ?? '#6366f1' }};">{{ $reporte->categoria->descripcion ?? 'Sin categoría' }}</span>
                            • {{ $reporte->fecha->format('d/m/Y') }}
                            @if($reporte->zona) • <span class="inline-flex items-center gap-1"><x-icons name="map-pin" size="14" /> {{ $reporte->zona->descripcion }}</span> @endif
                        </div>
                    </div>
                    <span class="text-muted">ID: #{{ $reporte->id }}</span>
                </div>
                
                @if($reporte->fotos_url && count($reporte->fotos_url))
                <div class="image-gallery mb-6">
                    @foreach($reporte->fotos_url as $foto)
                        <img src="{{ Storage::url($foto) }}" alt="Foto del reporte" onclick="window.open('{{ Storage::url($foto) }}', '_blank')">
                    @endforeach
                </div>
                @endif
                
                <div class="mb-6">
                    <h3 class="font-semibold mb-3">Descripción</h3>
                    <p class="text-secondary" style="line-height: 1.7; white-space: pre-wrap;">{{ $reporte->descripcion }}</p>
                </div>
                
                @if($reporte->latitud && $reporte->longitud)
                <div>
                    <h3 class="font-semibold mb-2">Ubicación</h3>
                    <p class="text-muted">
                        {{ $reporte->latitud }}, {{ $reporte->longitud }}
                        <a href="https://www.google.com/maps?q={{ $reporte->latitud }},{{ $reporte->longitud }}" target="_blank" class="link ml-2">Ver mapa ↗</a>
                    </p>
                </div>
                @endif
            </div>
            
            {{-- Historial --}}
            <div class="card glass-card mt-6 animate-fade-in-up delay-100">
                <h3 class="card-title">Historial de Acciones</h3>
                @if($historial->count())
                    @foreach($historial as $log)
                    <div class="list-item flex-col items-start gap-1">
                        <div class="flex justify-between items-start w-full">
                            <span class="font-medium">{{ $log->accion }}</span>
                            <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <p class="text-muted text-sm mb-0">{{ $log->descripcion }}</p>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted">Sin historial</p>
                @endif
            </div>
        </div>
        
        {{-- Panel de acciones --}}
        <div>
            <div class="card glass-card animate-fade-in-up delay-200">
                <h3 class="card-title">Acciones</h3>
                
                @if($reporte->estado === 'pendiente')
                    {{-- Aprobar --}}
                    <form action="{{ route('moderacion.aprobar', $reporte) }}" method="POST" class="mb-4">
                        @csrf
                        <button type="submit" class="btn btn-primary w-full justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Aprobar Reporte
                        </button>
                    </form>
                    
                    {{-- Rechazar --}}
                    <form action="{{ route('moderacion.rechazar', $reporte) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Motivo del rechazo *</label>
                            <textarea 
                                name="motivo_rechazo" 
                                class="form-control" 
                                placeholder="Explica por qué se rechaza este reporte..."
                                required
                            ></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-full justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                            Rechazar
                        </button>
                    </form>
                @else
                    <p class="text-muted mb-4">
                        Este reporte fue <strong>{{ $reporte->estado }}</strong>
                        @if($reporte->moderador)
                            por {{ $reporte->moderador->nombre_completo }}
                        @endif
                        @if($reporte->fecha_moderacion)
                            el {{ $reporte->fecha_moderacion->format('d/m/Y H:i') }}
                        @endif
                    </p>
                    
                    @if($reporte->estado === 'rechazado' && $reporte->motivo_rechazo)
                    <div class="rejection-box mb-4">
                        <small><strong>Motivo:</strong></small>
                        <p class="text-sm">{{ $reporte->motivo_rechazo }}</p>
                    </div>
                    @endif
                    
                    <form action="{{ route('moderacion.restaurar', $reporte) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary w-full justify-center">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="1 4 1 10 7 10"></polyline>
                                <path d="M3.51 15a9 9 0 102.13-9.36L1 10"></path>
                            </svg>
                            Restaurar a Pendiente
                        </button>
                    </form>
                @endif
            </div>
            
            {{-- Info del autor --}}
            <div class="card glass-card mt-4 animate-fade-in-up delay-300">
                <h3 class="card-title">Autor</h3>
                <p class="font-medium mb-1">{{ $reporte->user->nombre_completo }}</p>
                <p class="text-muted text-sm">{{ $reporte->user->correo }}</p>
                <p class="text-muted text-sm mt-2">
                    Registrado: {{ $reporte->user->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
