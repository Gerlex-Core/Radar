<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModeracionController extends Controller
{
    /**
     * Listar reportes pendientes de moderación
     */
    public function index(Request $request)
    {
        $query = Reporte::with(['user', 'categoria', 'zona']);

        // Filtro por estado
        $estado = $request->get('estado', 'pendiente');
        if ($estado !== 'todos') {
            $query->where('estado', $estado);
        }

        // Filtro por categoría
        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }

        // Filtro por zona
        if ($request->filled('zona')) {
            $query->where('zona_id', $request->zona);
        }

        $reportes = $query->latest()->paginate(15);

        // Stats rápidos
        $stats = [
            'pendientes' => Reporte::pendientes()->count(),
            'aprobados_hoy' => Reporte::aprobados()->whereDate('fecha_moderacion', today())->count(),
            'rechazados_hoy' => Reporte::rechazados()->whereDate('fecha_moderacion', today())->count(),
        ];

        return view('moderacion.index', compact('reportes', 'stats', 'estado'));
    }

    /**
     * Mostrar detalle para moderación
     */
    public function show(Reporte $reporte)
    {
        $reporte->load(['user', 'categoria', 'zona', 'moderador']);
        
        // Historial de bitácora del reporte
        $historial = Bitacora::where('tabla_afectada', 'reportes')
            ->where('registro_id', $reporte->id)
            ->with('user')
            ->latest()
            ->get();

        return view('moderacion.show', compact('reporte', 'historial'));
    }

    /**
     * Aprobar reporte
     */
    public function aprobar(Request $request, Reporte $reporte)
    {
        if ($reporte->estado !== 'pendiente') {
            return back()->with('error', 'Este reporte ya fue procesado.');
        }

        $moderador = Auth::user();
        $reporte->aprobar($moderador);

        Bitacora::moderacion($reporte, 'APROBADO', $moderador);

        return redirect()->route('moderacion.index')
            ->with('success', "Reporte #{$reporte->id} aprobado correctamente.");
    }

    /**
     * Rechazar reporte
     */
    public function rechazar(Request $request, Reporte $reporte)
    {
        $request->validate([
            'motivo_rechazo' => 'required|string|max:1000',
        ]);

        if ($reporte->estado !== 'pendiente') {
            return back()->with('error', 'Este reporte ya fue procesado.');
        }

        $moderador = Auth::user();
        $reporte->rechazar($moderador, $request->motivo_rechazo);

        Bitacora::moderacion($reporte, 'RECHAZADO', $moderador);

        return redirect()->route('moderacion.index')
            ->with('success', "Reporte #{$reporte->id} rechazado.");
    }

    /**
     * Archivar reporte
     */
    public function archivar(Reporte $reporte)
    {
        $reporte->archivar();

        $moderador = Auth::user();
        Bitacora::moderacion($reporte, 'ARCHIVADO', $moderador);

        return back()->with('success', "Reporte #{$reporte->id} archivado.");
    }

    /**
     * Restaurar reporte a pendiente
     */
    public function restaurar(Reporte $reporte)
    {
        $reporte->update([
            'estado' => 'pendiente',
            'moderador_id' => null,
            'motivo_rechazo' => null,
            'fecha_moderacion' => null,
        ]);

        $moderador = Auth::user();
        Bitacora::moderacion($reporte, 'RESTAURADO A PENDIENTE', $moderador);

        return back()->with('success', "Reporte #{$reporte->id} restaurado a pendiente.");
    }
}
