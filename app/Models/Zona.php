<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zona extends Model
{
    use HasFactory;

    protected $fillable = [
        'descripcion',
        'latitud',
        'longitud',
    ];

    protected function casts(): array
    {
        return [
            'latitud' => 'decimal:8',
            'longitud' => 'decimal:8',
        ];
    }

    // ==================== RELATIONSHIPS ====================
    
    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class);
    }

    public function administradores()
    {
        return $this->hasMany(Administrador::class, 'zona_encargada');
    }

    public function reportes()
    {
        return $this->hasMany(Reporte::class);
    }

    // ==================== ACCESSORS ====================
    
    public function getCoordenadasAttribute(): ?string
    {
        if ($this->latitud && $this->longitud) {
            return "{$this->latitud}, {$this->longitud}";
        }
        return null;
    }
}
