<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Zona;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Feed principal - Lista de reportes aprobados (estilo Facebook)
     */
    public function index(Request $request)
    {
        $query = Reporte::aprobados()
            ->with(['categoria', 'zona', 'user', 'likes'])
            ->withCount([
                'likes as likes_count' => fn($q) => $q->where('tipo', 1),
                'likes as dislikes_count' => fn($q) => $q->where('tipo', -1),
            ]);

        // Filtros
        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }
        if ($request->filled('zona')) {
            $query->where('zona_id', $request->zona);
        }

        $query->latest();

        $reportes = $query->paginate(10);
        $categorias = Categoria::all();
        $zonas = Zona::all();
        $totalReportes = Reporte::aprobados()->count();

        // Reportes populares con coordenadas para el mini mapa
        $reportesPopulares = Reporte::aprobados()
            ->whereNotNull('latitud')
            ->whereNotNull('longitud')
            ->withCount(['likes as likes_count' => fn($q) => $q->where('tipo', 1)])
            ->orderByDesc('likes_count')
            ->take(15)
            ->get(['id', 'titulo', 'latitud', 'longitud', 'estado']);

        return view('dashboard.index', compact('reportes', 'categorias', 'zonas', 'totalReportes', 'reportesPopulares'));
    }

    /**
     * Perfil del usuario - Sus reportes
     */
    public function perfil()
    {
        $user = auth()->user();
        
        $stats = [
            'total' => $user->reportes()->count(),
            'pendientes' => $user->reportes()->pendientes()->count(),
            'aprobados' => $user->reportes()->aprobados()->count(),
            'rechazados' => $user->reportes()->rechazados()->count(),
        ];

        $reportes = $user->reportes()
            ->with(['categoria', 'zona'])
            ->withCount([
                'likes as likes_count' => fn($q) => $q->where('tipo', 1),
                'likes as dislikes_count' => fn($q) => $q->where('tipo', -1),
            ])
            ->latest()
            ->paginate(10);

        return view('dashboard.perfil', compact('user', 'stats', 'reportes'));
    }

    /**
     * Dashboard administrativo
     */
    public function admin()
    {
        // Estadísticas generales
        $stats = [
            'total_reportes' => Reporte::count(),
            'pendientes' => Reporte::pendientes()->count(),
            'aprobados' => Reporte::aprobados()->count(),
            'rechazados' => Reporte::rechazados()->count(),
            'total_usuarios' => User::ciudadanos()->count(),
            'usuarios_verificados' => User::ciudadanos()->whereNotNull('email_verified_at')->count(),
        ];

        // Reportes por mes (últimos 6 meses)
        $reportesPorMes = Reporte::select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mes"),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        // Reportes por categoría (filter in PHP for PostgreSQL compatibility)
        $reportesPorCategoria = Categoria::withCount('reportes')
            ->get()
            ->filter(fn($c) => $c->reportes_count > 0)
            ->sortByDesc('reportes_count')
            ->values();

        // Zonas más afectadas (filter in PHP for PostgreSQL compatibility)
        $zonasMasAfectadas = Zona::withCount(['reportes' => fn($q) => $q->aprobados()])
            ->get()
            ->filter(fn($z) => $z->reportes_count > 0)
            ->sortByDesc('reportes_count')
            ->take(10)
            ->values();

        // Reportes recientes
        $reportesRecientes = Reporte::with(['user', 'categoria', 'zona'])
            ->latest()
            ->take(10)
            ->get();

        // Actividad reciente (bitácora)
        $actividadReciente = Bitacora::with('user')
            ->latest()
            ->take(15)
            ->get();

        return view('dashboard.admin', compact(
            'stats',
            'reportesPorMes',
            'reportesPorCategoria',
            'zonasMasAfectadas',
            'reportesRecientes',
            'actividadReciente'
        ));
    }

    /**
     * Datos para gráficas (AJAX)
     */
    public function chartData(Request $request)
    {
        $tipo = $request->get('tipo', 'mensual');

        switch ($tipo) {
            case 'mensual':
                $data = Reporte::select(
                        DB::raw("TO_CHAR(created_at, 'YYYY-MM') as label"),
                        DB::raw('COUNT(*) as total'),
                        DB::raw("COUNT(*) FILTER (WHERE estado = 'aprobado') as aprobados"),
                        DB::raw("COUNT(*) FILTER (WHERE estado = 'rechazado') as rechazados")
                    )
                    ->where('created_at', '>=', now()->subMonths(12))
                    ->groupBy('label')
                    ->orderBy('label')
                    ->get();
                break;

            case 'categorias':
                $data = Categoria::withCount('reportes')
                    ->get()
                    ->map(fn($c) => [
                        'label' => $c->descripcion,
                        'total' => $c->reportes_count,
                        'color' => $c->color,
                    ]);
                break;

            case 'zonas':
                $data = Zona::withCount('reportes')
                    ->get()
                    ->filter(fn($z) => $z->reportes_count > 0)
                    ->sortByDesc('reportes_count')
                    ->take(15)
                    ->map(fn($z) => [
                        'label' => $z->descripcion,
                        'total' => $z->reportes_count,
                    ])
                    ->values();
                break;

            case 'estados':
                $data = collect([
                    ['label' => 'Pendientes', 'total' => Reporte::pendientes()->count(), 'color' => '#f59e0b'],
                    ['label' => 'Aprobados', 'total' => Reporte::aprobados()->count(), 'color' => '#10b981'],
                    ['label' => 'Rechazados', 'total' => Reporte::rechazados()->count(), 'color' => '#ef4444'],
                    ['label' => 'Archivados', 'total' => Reporte::where('estado', 'archivado')->count(), 'color' => '#6b7280'],
                ]);
                break;

            default:
                $data = [];
        }

        return response()->json($data);
    }
}
