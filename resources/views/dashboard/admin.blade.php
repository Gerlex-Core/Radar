@extends('layouts.app')

@section('title', 'Panel Administrativo')

@section('charts')
@endsection

@section('content')
<div class="page-header animate-fade-in">
    <h1 class="page-title">Panel Administrativo</h1>
    <p class="page-subtitle">Vista general del sistema de reportes</p>
</div>

{{-- Estadísticas principales --}}
<div class="grid grid-cols-3 mb-8">
    <div class="stat-card glass-card animate-fade-in-up">
        <div class="stat-value">{{ $stats['total_reportes'] }}</div>
        <div class="stat-label">Total Reportes</div>
    </div>
    <div class="stat-card glass-card animate-fade-in-up delay-100" style="background: linear-gradient(135deg, rgba(250, 204, 21, 0.15), rgba(250, 204, 21, 0.05)); border-color: rgba(250, 204, 21, 0.3);">
        <div class="stat-value text-gold">{{ $stats['pendientes'] }}</div>
        <div class="stat-label">Pendientes de Revisión</div>
    </div>
    <div class="stat-card glass-card animate-fade-in-up delay-200" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05)); border-color: rgba(16, 185, 129, 0.3);">
        <div class="stat-value" style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $stats['total_usuarios'] }}</div>
        <div class="stat-label">Ciudadanos Registrados</div>
    </div>
</div>

{{-- Gráficas --}}
<div class="grid grid-cols-2 mb-8">
    {{-- Reportes por mes --}}
    <div class="card glass-card animate-fade-in-up delay-100">
        <h3 class="card-title">Reportes por Mes</h3>
        <canvas id="chartMensual" height="200"></canvas>
    </div>
    
    {{-- Reportes por estado --}}
    <div class="card glass-card animate-fade-in-up delay-200">
        <h3 class="card-title">Distribución por Estado</h3>
        <canvas id="chartEstados" height="200"></canvas>
    </div>
</div>

<div class="grid grid-cols-2 mb-8">
    {{-- Reportes por categoría --}}
    <div class="card glass-card animate-fade-in-up delay-100">
        <h3 class="card-title">Por Categoría</h3>
        <canvas id="chartCategorias" height="200"></canvas>
    </div>
    
    {{-- Zonas más afectadas --}}
    <div class="card glass-card animate-fade-in-up delay-200">
        <h3 class="card-title">Zonas Más Afectadas</h3>
        @if($zonasMasAfectadas->count())
            <div class="scroll-y">
                @foreach($zonasMasAfectadas as $zona)
                <div class="list-item">
                    <span>{{ $zona->descripcion }}</span>
                    <span class="badge badge-aprobado">{{ $zona->reportes_count }} reportes</span>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center p-8">Sin datos</p>
        @endif
    </div>
</div>

{{-- Actividad reciente y reportes --}}
<div class="grid grid-cols-2">
    {{-- Reportes recientes --}}
    <div class="card glass-card animate-fade-in-up delay-100">
        <h3 class="card-title">Últimos Reportes</h3>
        <div class="scroll-y">
            @foreach($reportesRecientes as $reporte)
            <div class="list-item flex-col items-start gap-1">
                <div class="flex justify-between items-start w-full">
                    <div>
                        <a href="{{ route('moderacion.show', $reporte) }}" class="font-medium text-primary">
                            {{ Str::limit($reporte->titulo, 35) }}
                        </a>
                        <div class="text-sm text-muted">
                            {{ $reporte->categoria->descripcion ?? 'Sin categoría' }} • {{ $reporte->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <span class="badge badge-{{ $reporte->estado }}">{{ $reporte->estado }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    {{-- Bitácora --}}
    <div class="card glass-card animate-fade-in-up delay-200">
        <h3 class="card-title">Actividad Reciente</h3>
        <div class="scroll-y">
            @foreach($actividadReciente as $log)
            <div class="list-item flex-col items-start gap-1">
                <div class="flex justify-between items-start w-full">
                    <div>
                        <span class="font-medium">{{ $log->accion }}</span>
                        <span class="text-muted text-sm ml-2">{{ $log->tabla_afectada }}</span>
                    </div>
                    <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                </div>
                <p class="text-muted text-sm mb-0">
                    {{ Str::limit($log->descripcion, 60) }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartColors = {
        green: getComputedStyle(document.documentElement).getPropertyValue('--libres-green').trim() || '#008B38',
        gold: getComputedStyle(document.documentElement).getPropertyValue('--libres-gold').trim() || '#FACC15',
        gridColor: 'rgba(148, 163, 184, 0.1)',
        textColor: getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#94a3b8'
    };
    
    // Datos para las gráficas
    const reportesPorMes = @json($reportesPorMes);
    const reportesPorCategoria = @json($reportesPorCategoria);
    
    // Gráfica mensual
    new Chart(document.getElementById('chartMensual'), {
        type: 'line',
        data: {
            labels: reportesPorMes.map(r => r.mes),
            datasets: [{
                label: 'Reportes',
                data: reportesPorMes.map(r => r.total),
                borderColor: chartColors.green,
                backgroundColor: 'rgba(0, 139, 56, 0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: chartColors.gridColor }, ticks: { color: chartColors.textColor } },
                y: { grid: { color: chartColors.gridColor }, ticks: { color: chartColors.textColor } }
            }
        }
    });
    
    // Gráfica de estados
    new Chart(document.getElementById('chartEstados'), {
        type: 'doughnut',
        data: {
            labels: ['Pendientes', 'Aprobados', 'Rechazados'],
            datasets: [{
                data: [{{ $stats['pendientes'] }}, {{ $stats['aprobados'] }}, {{ $stats['rechazados'] }}],
                backgroundColor: [chartColors.gold, chartColors.green, '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { color: chartColors.textColor } } }
        }
    });
    
    // Gráfica de categorías
    new Chart(document.getElementById('chartCategorias'), {
        type: 'bar',
        data: {
            labels: reportesPorCategoria.map(c => c.descripcion),
            datasets: [{
                label: 'Reportes',
                data: reportesPorCategoria.map(c => c.reportes_count),
                backgroundColor: reportesPorCategoria.map(c => c.color || chartColors.green),
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: chartColors.textColor } },
                y: { grid: { color: chartColors.gridColor }, ticks: { color: chartColors.textColor } }
            }
        }
    });
});
</script>
@endpush
@endsection
