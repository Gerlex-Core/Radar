<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    use HasFactory;

    protected $table = 'bitacora';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'accion',
        'tabla_afectada',
        'registro_id',
        'datos_anteriores',
        'datos_nuevos',
        'ip_address',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'datos_anteriores' => 'array',
            'datos_nuevos' => 'array',
            'created_at' => 'datetime',
        ];
    }

    // ==================== RELATIONSHIPS ====================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ==================== SCOPES ====================
    
    public function scopeRecientes($query, int $dias = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($dias));
    }

    public function scopeDeUsuario($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeDeTabla($query, string $tabla)
    {
        return $query->where('tabla_afectada', $tabla);
    }

    public function scopeDeAccion($query, string $accion)
    {
        return $query->where('accion', $accion);
    }

    // ==================== STATIC METHODS ====================
    
    public static function registrar(string $accion, string $descripcion, ?string $tabla = null, ?int $registroId = null, $datosAnteriores = null, $datosNuevos = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'accion' => $accion,
            'tabla_afectada' => $tabla,
            'registro_id' => $registroId,
            'datos_anteriores' => $datosAnteriores,
            'datos_nuevos' => $datosNuevos,
            'ip_address' => request()->ip() ?? '127.0.0.1',
            'descripcion' => $descripcion,
        ]);
    }

    public static function login(User $user): self
    {
        return self::registrar('LOGIN', "Usuario {$user->nombre_completo} inició sesión");
    }

    public static function logout(User $user): self
    {
        return self::registrar('LOGOUT', "Usuario {$user->nombre_completo} cerró sesión");
    }

    public static function registroUsuario(User $user): self
    {
        return self::registrar(
            'REGISTRO',
            "Nuevo usuario registrado: {$user->nombre_completo} ({$user->correo})",
            'users',
            $user->id
        );
    }

    public static function moderacion(Reporte $reporte, string $accion, User $moderador): self
    {
        return self::registrar(
            'MODERAR',
            "Reporte #{$reporte->id} {$accion} por {$moderador->nombre_completo}",
            'reportes',
            $reporte->id
        );
    }
}
