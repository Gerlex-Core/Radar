<?php

namespace App\Http\Controllers;

use App\Models\Reporte;
use App\Models\Categoria;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReporteController extends Controller
{
    /**
     * Listar reportes del usuario autenticado
     */
    public function index()
    {
        $reportes = Auth::user()->reportes()
            ->with(['categoria', 'zona'])
            ->latest()
            ->paginate(10);

        return view('reportes.index', compact('reportes'));
    }

    /**
     * Listar reportes públicos (aprobados)
     */
    public function publicos(Request $request)
    {
        $query = Reporte::aprobados()
            ->with(['categoria', 'zona'])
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
        if ($request->filled('orden')) {
            match ($request->orden) {
                'recientes' => $query->latest(),
                'antiguos' => $query->oldest(),
                'populares' => $query->orderByRaw('likes_count - dislikes_count DESC'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $reportes = $query->paginate(12);
        $categorias = Categoria::all();
        $zonas = Zona::all();

        return view('reportes.publicos', compact('reportes', 'categorias', 'zonas'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $categorias = Categoria::all();
        $zonas = Zona::all();
        return view('reportes.create', compact('categorias', 'zonas'));
    }

    /**
     * Guardar nuevo reporte
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:5000',
            'categoria_id' => 'required|exists:categorias,id',
            'zona_id' => 'nullable|exists:zonas,id',
            'fecha' => 'required|date|before_or_equal:today',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $fotosUrls = [];
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('images/report', 'public');
                $fotosUrls[] = $path;
            }
        }

        $reporte = Reporte::create([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'],
            'categoria_id' => $validated['categoria_id'],
            'zona_id' => $validated['zona_id'] ?? null,
            'fecha' => $validated['fecha'],
            'latitud' => $validated['latitud'] ?? null,
            'longitud' => $validated['longitud'] ?? null,
            'fotos_url' => $fotosUrls,
            'user_id' => Auth::id(),
            'estado' => 'pendiente',
        ]);

        return redirect()->route('reportes.index')
            ->with('success', 'Reporte enviado correctamente. Será revisado por un moderador.');
    }

    /**
     * Mostrar detalle de reporte
     */
    public function show(Reporte $reporte)
    {
        // Solo el propietario, admins o moderadores pueden ver reportes no aprobados
        if ($reporte->estado !== 'aprobado') {
            $user = Auth::user();
            if (!$user || ($reporte->user_id !== $user->id && !$user->canModerate())) {
                abort(404);
            }
        }

        $reporte->load(['categoria', 'zona', 'moderador']);
        
        // Verificar si el usuario actual votó
        $userVote = null;
        if (Auth::check()) {
            $userVote = $reporte->likes()->where('user_id', Auth::id())->first();
        }

        return view('reportes.show', compact('reporte', 'userVote'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Reporte $reporte)
    {
        // Solo el propietario puede editar y solo si está pendiente
        if ($reporte->user_id !== Auth::id() || $reporte->estado !== 'pendiente') {
            abort(403, 'No puedes editar este reporte.');
        }

        $categorias = Categoria::all();
        $zonas = Zona::all();
        return view('reportes.edit', compact('reporte', 'categorias', 'zonas'));
    }

    /**
     * Actualizar reporte
     */
    public function update(Request $request, Reporte $reporte)
    {
        if ($reporte->user_id !== Auth::id() || $reporte->estado !== 'pendiente') {
            abort(403, 'No puedes editar este reporte.');
        }

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:5000',
            'categoria_id' => 'required|exists:categorias,id',
            'zona_id' => 'nullable|exists:zonas,id',
            'fecha' => 'required|date|before_or_equal:today',
            'latitud' => 'nullable|numeric|between:-90,90',
            'longitud' => 'nullable|numeric|between:-180,180',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'eliminar_fotos' => 'nullable|array',
        ]);

        // Manejar eliminación de fotos
        $fotosActuales = $reporte->fotos_url ?? [];
        if ($request->filled('eliminar_fotos')) {
            foreach ($request->eliminar_fotos as $index) {
                if (isset($fotosActuales[$index])) {
                    Storage::disk('public')->delete($fotosActuales[$index]);
                    unset($fotosActuales[$index]);
                }
            }
            $fotosActuales = array_values($fotosActuales);
        }

        // Agregar nuevas fotos
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('images/report', 'public');
                $fotosActuales[] = $path;
            }
        }

        $reporte->update([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'],
            'categoria_id' => $validated['categoria_id'],
            'zona_id' => $validated['zona_id'] ?? null,
            'fecha' => $validated['fecha'],
            'latitud' => $validated['latitud'] ?? null,
            'longitud' => $validated['longitud'] ?? null,
            'fotos_url' => $fotosActuales,
        ]);

        return redirect()->route('reportes.show', $reporte)
            ->with('success', 'Reporte actualizado correctamente.');
    }

    /**
     * Eliminar reporte (soft delete)
     */
    public function destroy(Reporte $reporte)
    {
        $user = Auth::user();
        
        // Solo el propietario o admins pueden eliminar
        if ($reporte->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $reporte->delete();

        return redirect()->route('reportes.index')
            ->with('success', 'Reporte eliminado correctamente.');
    }
}
