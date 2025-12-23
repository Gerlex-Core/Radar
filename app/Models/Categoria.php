<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'descripcion',
        'icono',
        'color',
    ];

    // ==================== RELATIONSHIPS ====================
    
    public function reportes()
    {
        return $this->hasMany(Reporte::class);
    }

    // ==================== SCOPES ====================
    
    public function scopeConReportes($query)
    {
        return $query->has('reportes');
    }
}
