<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ciudadano extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'zona_id',
        'telefono',
    ];

    // ==================== RELATIONSHIPS ====================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function zona()
    {
        return $this->belongsTo(Zona::class);
    }

    // ==================== ACCESSORS ====================
    
    public function getNombreCompletoAttribute(): string
    {
        return $this->user->nombre_completo;
    }

    public function getCorreoAttribute(): string
    {
        return $this->user->correo;
    }
}
