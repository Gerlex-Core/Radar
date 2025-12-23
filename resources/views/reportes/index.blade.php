@extends('layouts.feed')

@section('title', 'Mis Reportes')

@section('content')
    {{-- Header --}}
    <section class="pt-20 px-4">
        <div class="max-w-2xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-black text-slate-900">Mis Reportes</h1>
                    <p class="text-slate-500 text-sm">Gestiona tus reportes de incidencias</p>
                </div>
                <a href="{{ route('reportes.create') }}" class="bg-libre-green hover:bg-libre-greenLight text-white font-semibold text-sm px-4 py-2.5 rounded-full transition shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Nuevo
                </a>
            </div>
        </div>
    </section>

    {{-- Reports List --}}
    <main class="max-w-2xl mx-auto px-4 pb-32">
        @if($reportes->count())
        <div class="space-y-4">
            @foreach($reportes as $reporte)
            <article class="bg-white rounded-3xl shadow-soft border border-gray-50 hover:shadow-lg transition p-4">
                <div class="flex gap-4">
                    {{-- Thumbnail --}}
                    <div class="relative w-20 h-20 flex-shrink-0">
                        @if($reporte->fotos_url && count($reporte->fotos_url))
                        <img src="{{ Storage::url($reporte->fotos_url[0]) }}" 
                             alt="{{ $reporte->titulo }}" 
                             class="w-full h-full object-cover rounded-2xl">
                        @else
                        <div class="w-full h-full rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                            <i class="fa-solid fa-file-lines text-slate-300 text-xl"></i>
                        </div>
                        @endif
                        
                        {{-- Status Badge --}}
                        <div class="absolute -bottom-1 -right-1 p-1 rounded-lg shadow-sm text-xs
                            @if($reporte->estado === 'pendiente') bg-amber-50 text-amber-600 border border-amber-100
                            @elseif($reporte->estado === 'aprobado') bg-green-50 text-green-600 border border-green-100
                            @else bg-red-50 text-red-600 border border-red-100 @endif">
                            @if($reporte->estado === 'pendiente')
                                <i class="fa-solid fa-clock"></i>
                            @elseif($reporte->estado === 'aprobado')
                                <i class="fa-solid fa-check"></i>
                            @else
                                <i class="fa-solid fa-xmark"></i>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start gap-2 mb-1">
                            <a href="{{ route('reportes.show', $reporte) }}" class="font-bold text-slate-800 leading-tight hover:text-libre-green transition line-clamp-1">
                                {{ Str::limit($reporte->titulo, 35) }}
                            </a>
                            <span class="text-[0.6rem] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide flex-shrink-0
                                @if($reporte->estado === 'pendiente') text-amber-600 bg-amber-50
                                @elseif($reporte->estado === 'aprobado') text-green-600 bg-green-50
                                @else text-red-600 bg-red-50 @endif">
                                {{ ucfirst($reporte->estado) }}
                            </span>
                        </div>
                        
                        <div class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                            <span style="color: {{ $reporte->categoria->color ?? '#6366f1' }}">
                                {{ $reporte->categoria->descripcion ?? 'Sin categoría' }}
                            </span>
                            <span>•</span>
                            <span>{{ $reporte->fecha->format('d/m/Y') }}</span>
                            @if($reporte->zona)
                            <span>•</span>
                            <span>{{ $reporte->zona->descripcion }}</span>
                            @endif
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <a href="{{ route('reportes.show', $reporte) }}" class="text-xs font-semibold text-libre-green hover:text-libre-greenLight transition">
                                Ver detalles
                            </a>
                            @if($reporte->estado === 'pendiente')
                            <span class="text-slate-300">•</span>
                            <a href="{{ route('reportes.edit', $reporte) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 transition">
                                Editar
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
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
        @else
        {{-- Empty State --}}
        <div class="bg-white rounded-3xl p-8 shadow-soft border border-gray-50 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-slate-100 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-pen-to-square text-slate-400 text-2xl"></i>
            </div>
            <h3 class="font-bold text-slate-800 text-lg mb-2">No tienes reportes</h3>
            <p class="text-slate-500 text-sm mb-4">Comienza reportando una incidencia</p>
            <a href="{{ route('reportes.create') }}" class="inline-flex items-center gap-2 bg-libre-green hover:bg-libre-greenLight text-white font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                <i class="fa-solid fa-plus"></i> Crear mi primer reporte
            </a>
        </div>
        @endif
    </main>
@endsection
