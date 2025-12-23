@extends('layouts.app')

@section('title', 'Moderación')

@section('content')
<div class="page-header animate-fade-in">
    <h1 class="page-title">Panel de Moderación</h1>
    <p class="page-subtitle">Revisa y modera los reportes de los ciudadanos</p>
</div>

{{-- Stats rápidos --}}
<div class="grid grid-cols-3 mb-8">
    <div class="stat-card glass-card animate-fade-in-up" style="background: linear-gradient(135deg, rgba(250, 204, 21, 0.15), rgba(250, 204, 21, 0.05)); border-color: rgba(250, 204, 21, 0.3);">
        <div class="stat-value text-gold">{{ $stats['pendientes'] }}</div>
        <div class="stat-label">Pendientes</div>
    </div>
    <div class="stat-card glass-card animate-fade-in-up delay-100" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05)); border-color: rgba(16, 185, 129, 0.3);">
        <div class="stat-value" style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $stats['aprobados_hoy'] }}</div>
        <div class="stat-label">Aprobados Hoy</div>
    </div>
    <div class="stat-card glass-card animate-fade-in-up delay-200" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05)); border-color: rgba(239, 68, 68, 0.3);">
        <div class="stat-value" style="background: linear-gradient(135deg, #ef4444, #dc2626); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $stats['rechazados_hoy'] }}</div>
        <div class="stat-label">Rechazados Hoy</div>
    </div>
</div>

{{-- Filtros --}}
<div class="card glass-card mb-6 animate-fade-in-up delay-100">
    <form action="{{ route('moderacion.index') }}" method="GET" class="flex items-end gap-4 flex-wrap">
        <div class="form-group mb-0">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-control">
                <option value="pendiente" {{ $estado == 'pendiente' ? 'selected' : '' }}>Pendientes</option>
                <option value="aprobado" {{ $estado == 'aprobado' ? 'selected' : '' }}>Aprobados</option>
                <option value="rechazado" {{ $estado == 'rechazado' ? 'selected' : '' }}>Rechazados</option>
                <option value="todos" {{ $estado == 'todos' ? 'selected' : '' }}>Todos</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
            </svg>
            Filtrar
        </button>
    </form>
</div>

{{-- Lista de reportes --}}
<div class="card glass-card animate-fade-in-up delay-200">
    @if($reportes->count())
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportes as $reporte)
                <tr>
                    <td class="text-muted">#{{ $reporte->id }}</td>
                    <td>
                        <a href="{{ route('moderacion.show', $reporte) }}" class="font-medium">
                            {{ Str::limit($reporte->titulo, 35) }}
                        </a>
                    </td>
                    <td>
                        <span style="color: {{ $reporte->categoria->color ?? '#6366f1' }};">
                            {{ $reporte->categoria->descripcion ?? 'Sin categoría' }}
                        </span>
                    </td>
                    <td><span class="badge badge-{{ $reporte->estado }}">{{ $reporte->estado }}</span></td>
                    <td class="text-muted">{{ $reporte->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('moderacion.show', $reporte) }}" class="btn btn-secondary btn-sm">Ver</a>
                            @if($reporte->estado === 'pendiente')
                                <form action="{{ route('moderacion.aprobar', $reporte) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm"><x-icons name="check" size="14" /></button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-6">
            {{ $reportes->withQueryString()->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon"><x-icons name="check-circle" size="64" class="text-success" /></div>
            <h3 class="empty-state-title">¡Todo al día!</h3>
            <p class="empty-state-text">No hay reportes {{ $estado !== 'todos' ? $estado . 's' : '' }} por revisar</p>
        </div>
    @endif
</div>
@endsection
