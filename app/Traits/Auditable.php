<?php

namespace App\Traits;

use App\Models\Bitacora;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Auditable
{
    protected static function bootAuditable()
    {
        static::created(function ($model) {
            static::logAction($model, 'CREATE');
        });

        static::updated(function ($model) {
            static::logAction($model, 'UPDATE', $model->getOriginal());
        });

        static::deleted(function ($model) {
            static::logAction($model, 'DELETE');
        });
    }

    protected static function logAction($model, string $accion, array $datosAnteriores = null)
    {
        $tabla = $model->getTable();
        $descripcion = static::generateDescription($model, $accion);

        Bitacora::create([
            'user_id' => Auth::id(),
            'accion' => $accion,
            'tabla_afectada' => $tabla,
            'registro_id' => $model->id ?? null,
            'datos_anteriores' => $datosAnteriores ? json_encode($datosAnteriores) : null,
            'datos_nuevos' => $accion !== 'DELETE' ? json_encode($model->toArray()) : null,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'descripcion' => $descripcion,
        ]);
    }

    protected static function generateDescription($model, string $accion): string
    {
        $tabla = $model->getTable();
        $usuario = Auth::user();
        $nombreUsuario = $usuario ? $usuario->nombre_completo : 'Sistema';

        switch ($accion) {
            case 'CREATE':
                return "{$nombreUsuario} creó un registro en {$tabla} (ID: {$model->id})";
            case 'UPDATE':
                return "{$nombreUsuario} actualizó un registro en {$tabla} (ID: {$model->id})";
            case 'DELETE':
                return "{$nombreUsuario} eliminó un registro en {$tabla} (ID: {$model->id})";
            default:
                return "{$nombreUsuario} realizó {$accion} en {$tabla}";
        }
    }

    public static function logCustomAction(string $accion, string $descripcion, $registroId = null, $datosAnteriores = null, $datosNuevos = null)
    {
        Bitacora::create([
            'user_id' => Auth::id(),
            'accion' => $accion,
            'tabla_afectada' => (new static)->getTable(),
            'registro_id' => $registroId,
            'datos_anteriores' => $datosAnteriores ? json_encode($datosAnteriores) : null,
            'datos_nuevos' => $datosNuevos ? json_encode($datosNuevos) : null,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'descripcion' => $descripcion,
        ]);
    }
}
