@extends('layouts.feed')

@section('title', 'Mi Perfil')

@section('content')
    {{-- Profile Header Section --}}
    <section class="pt-20 px-4">
        <div class="max-w-2xl mx-auto">
            
            {{-- Profile Card --}}
            <div class="bg-white rounded-3xl shadow-soft border border-gray-50 overflow-hidden mb-6">
                {{-- Profile Header --}}
                <div class="p-6 pb-4">
                    <div class="flex items-center gap-4 mb-6">
                        {{-- Avatar --}}
                        <div class="relative">
                            <div class="absolute inset-0 bg-libre-yellow blur opacity-40 rounded-full"></div>
                            <div class="relative h-16 w-16 bg-gradient-to-br from-libre-green to-libre-greenLight rounded-full flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                                {{ strtoupper(substr($user->nombre, 0, 1)) }}{{ strtoupper(substr($user->apellidoP, 0, 1)) }}
                            </div>
                        </div>
                        <div>
                            <h1 class="text-2xl font-black text-slate-900">{{ $user->nombre }} {{ $user->apellidoP }}</h1>
                            <p class="text-slate-500 text-sm">{{ $user->correo }}</p>
                        </div>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-4 gap-3">
                        <div class="bg-slate-50 rounded-2xl p-4 text-center border border-slate-100">
                            <p class="text-2xl font-black text-slate-800">{{ $stats['total'] }}</p>
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total</p>
                        </div>
                        <div class="bg-amber-50 rounded-2xl p-4 text-center border border-amber-100">
                            <p class="text-2xl font-black text-amber-600">{{ $stats['pendientes'] }}</p>
                            <p class="text-xs font-semibold text-amber-600 uppercase tracking-wide">Pendientes</p>
                        </div>
                        <div class="bg-green-50 rounded-2xl p-4 text-center border border-green-100">
                            <p class="text-2xl font-black text-green-600">{{ $stats['aprobados'] }}</p>
                            <p class="text-xs font-semibold text-green-600 uppercase tracking-wide">Aprobados</p>
                        </div>
                        <div class="bg-red-50 rounded-2xl p-4 text-center border border-red-100">
                            <p class="text-2xl font-black text-red-600">{{ $stats['rechazados'] }}</p>
                            <p class="text-xs font-semibold text-red-600 uppercase tracking-wide">Rechazados</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Create Report CTA --}}
            <div class="relative bg-gradient-to-br from-libre-green to-libre-dark rounded-3xl p-6 shadow-xl shadow-green-900/20 text-white overflow-hidden mb-8">
                <i class="fa-solid fa-bullhorn absolute -right-4 -bottom-4 text-8xl text-white opacity-10 rotate-12"></i>
                
                <div class="relative z-10">
                    <h2 class="font-bold text-xl mb-2">¿Tienes algo que reportar?</h2>
                    <p class="text-green-50 text-sm mb-4 leading-relaxed opacity-90">Ayuda a mejorar tu comunidad reportando incidencias</p>
                    
                    <a href="{{ route('reportes.create') }}" class="w-full bg-white text-libre-dark font-bold py-3 rounded-xl hover:bg-libre-yellow transition shadow-lg text-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-plus"></i> Crear Reporte
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- User's Reports --}}
    <main class="max-w-2xl mx-auto px-4 pb-32">
        <h2 class="font-bold text-lg text-slate-800 mb-4">Mis Reportes</h2>
        
        <div class="space-y-4">
            @forelse($reportes as $reporte)
            <article class="bg-white rounded-3xl shadow-soft border border-gray-50 hover:shadow-lg transition p-4">
                <div class="flex gap-4">
                    {{-- Thumbnail --}}
                    <div class="relative w-24 h-24 flex-shrink-0">
                        @if($reporte->fotos_url && count($reporte->fotos_url))
                        <img src="{{ Storage::url($reporte->fotos_url[0]) }}" 
                             alt="{{ $reporte->titulo }}" 
                             class="w-full h-full object-cover rounded-2xl">
                        @else
                        <div class="w-full h-full rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                            <i class="fa-solid fa-file-lines text-slate-300 text-2xl"></i>
                        </div>
                        @endif
                        
                        {{-- Status Badge --}}
                        <div class="absolute -bottom-2 -right-2 p-1.5 rounded-lg shadow-sm
                            @if($reporte->estado === 'pendiente') bg-amber-50 text-amber-600 border border-amber-100
                            @elseif($reporte->estado === 'aprobado') bg-green-50 text-green-600 border border-green-100
                            @else bg-red-50 text-red-600 border border-red-100 @endif">
                            @if($reporte->estado === 'pendiente')
                                <i class="fa-solid fa-clock text-sm"></i>
                            @elseif($reporte->estado === 'aprobado')
                                <i class="fa-solid fa-check text-sm"></i>
                            @else
                                <i class="fa-solid fa-xmark text-sm"></i>
                            @endif
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start gap-2 mb-1">
                            <a href="{{ route('reportes.show', $reporte) }}" class="font-bold text-slate-800 text-lg leading-tight hover:text-libre-green transition line-clamp-2">
                                {{ Str::limit($reporte->titulo, 40) }}
                            </a>
                            <span class="text-[0.65rem] font-bold px-2 py-1 rounded-full uppercase tracking-wide flex-shrink-0
                                @if($reporte->estado === 'pendiente') text-amber-600 bg-amber-50
                                @elseif($reporte->estado === 'aprobado') text-green-600 bg-green-50
                                @else text-red-600 bg-red-50 @endif">
                                {{ ucfirst($reporte->estado) }}
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm line-clamp-2 mb-3">{{ Str::limit($reporte->descripcion, 100) }}</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3 text-xs text-slate-400">
                                <span style="color: {{ $reporte->categoria->color ?? '#6366f1' }}">
                                    {{ $reporte->categoria->descripcion ?? 'Sin categoría' }}
                                </span>
                                <span>{{ $reporte->fecha->format('d/m/Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($reporte->estado === 'aprobado')
                                <span class="text-xs text-slate-400">
                                    <span class="text-libre-green"><i class="fa-solid fa-arrow-up"></i> {{ $reporte->likes_count }}</span>
                                    <span class="text-red-500 ml-1"><i class="fa-solid fa-arrow-down"></i> {{ $reporte->dislikes_count }}</span>
                                </span>
                                @endif
                                
                                @if($reporte->estado === 'pendiente')
                                <a href="{{ route('reportes.edit', $reporte) }}" class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full flex items-center justify-center transition">
                                    <i class="fa-solid fa-pen text-xs"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                        
                        @if($reporte->estado === 'rechazado' && $reporte->motivo_rechazo)
                        <div class="mt-3 p-2 bg-red-50 border border-red-100 rounded-xl">
                            <p class="text-xs text-red-700"><strong>Motivo:</strong> {{ $reporte->motivo_rechazo }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </article>
            @empty
            {{-- Empty State --}}
            <div class="bg-white rounded-3xl p-8 shadow-soft border border-gray-50 text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-slate-100 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-pen-to-square text-slate-400 text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-lg mb-2">No tienes reportes aún</h3>
                <p class="text-slate-500 text-sm mb-4">Crea tu primer reporte para verlo aquí</p>
                <a href="{{ route('reportes.create') }}" class="inline-flex items-center gap-2 bg-libre-green hover:bg-libre-greenLight text-white font-semibold px-5 py-2.5 rounded-full transition shadow-sm">
                    <i class="fa-solid fa-plus"></i> Crear mi primer reporte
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
