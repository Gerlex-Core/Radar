<?php

namespace App\Http\Controllers;

use App\Models\ReporteLike;
use App\Models\Reporte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    /**
     * Votar like o dislike en un reporte
     */
    public function votar(Request $request, Reporte $reporte)
    {
        $request->validate([
            'tipo' => 'required|in:1,-1',
        ]);

        // Solo se puede votar en reportes aprobados
        if ($reporte->estado !== 'aprobado') {
            return response()->json(['error' => 'No se puede votar en este reporte.'], 403);
        }

        $userId = Auth::id();
        $tipo = (int) $request->tipo;

        // Verificar si ya votó
        $votoExistente = ReporteLike::where('reporte_id', $reporte->id)
            ->where('user_id', $userId)
            ->first();

        if ($votoExistente) {
            if ($votoExistente->tipo === $tipo) {
                // Si es el mismo voto, eliminarlo (toggle)
                $votoExistente->delete();
                $mensaje = 'Voto eliminado.';
            } else {
                // Si es diferente, actualizarlo
                $votoExistente->update(['tipo' => $tipo]);
                $mensaje = $tipo === 1 ? 'Cambiado a like.' : 'Cambiado a dislike.';
            }
        } else {
            // Crear nuevo voto
            ReporteLike::create([
                'reporte_id' => $reporte->id,
                'user_id' => $userId,
                'tipo' => $tipo,
            ]);
            $mensaje = $tipo === 1 ? 'Like registrado.' : 'Dislike registrado.';
        }

        // Obtener conteos actualizados
        $likes = $reporte->likes()->where('tipo', 1)->count();
        $dislikes = $reporte->likes()->where('tipo', -1)->count();
        $userVote = ReporteLike::where('reporte_id', $reporte->id)
            ->where('user_id', $userId)
            ->value('tipo');

        return response()->json([
            'success' => true,
            'mensaje' => $mensaje,
            'likes' => $likes,
            'dislikes' => $dislikes,
            'score' => $likes - $dislikes,
            'user_vote' => $userVote,
        ]);
    }

    /**
     * Quitar voto
     */
    public function quitar(Reporte $reporte)
    {
        $deleted = ReporteLike::quitarVoto($reporte->id, Auth::id());

        $likes = $reporte->likes()->where('tipo', 1)->count();
        $dislikes = $reporte->likes()->where('tipo', -1)->count();

        return response()->json([
            'success' => $deleted,
            'mensaje' => $deleted ? 'Voto eliminado.' : 'No había voto.',
            'likes' => $likes,
            'dislikes' => $dislikes,
            'score' => $likes - $dislikes,
            'user_vote' => null,
        ]);
    }
}
