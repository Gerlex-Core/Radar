<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\Auditable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes, Auditable;

    protected $fillable = [
        'nombre',
        'apellidoP',
        'apellidoM',
        'correo',
        'password',
        'tipo_usuario',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    // ==================== ACCESSORS ====================
    
    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellidoP} {$this->apellidoM}");
    }

    public function getEmailAttribute(): string
    {
        return $this->correo;
    }

    // ==================== ROLE CHECKS ====================
    
    public function isAdmin(): bool
    {
        return $this->tipo_usuario === 'admin';
    }

    public function isModerador(): bool
    {
        return $this->tipo_usuario === 'moderador';
    }

    public function isCiudadano(): bool
    {
        return $this->tipo_usuario === 'ciudadano';
    }

    public function canModerate(): bool
    {
        return in_array($this->tipo_usuario, ['admin', 'moderador']);
    }

    // ==================== RELATIONSHIPS ====================
    
    public function ciudadano()
    {
        return $this->hasOne(Ciudadano::class);
    }

    public function administrador()
    {
        return $this->hasOne(Administrador::class);
    }

    public function reportes()
    {
        return $this->hasMany(Reporte::class);
    }

    public function reportesModerados()
    {
        return $this->hasMany(Reporte::class, 'moderador_id');
    }

    public function likes()
    {
        return $this->hasMany(ReporteLike::class);
    }

    public function bitacora()
    {
        return $this->hasMany(Bitacora::class);
    }

    // ==================== SCOPES ====================
    
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeAdmins($query)
    {
        return $query->where('tipo_usuario', 'admin');
    }

    public function scopeModeradores($query)
    {
        return $query->where('tipo_usuario', 'moderador');
    }

    public function scopeCiudadanos($query)
    {
        return $query->where('tipo_usuario', 'ciudadano');
    }
}
