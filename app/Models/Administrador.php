<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    use HasFactory;

    protected $table = 'administradores';

    protected $fillable = [
        'user_id',
        'zona_encargada',
        'cargo',
    ];

    // ==================== RELATIONSHIPS ====================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function zona()
    {
        return $this->belongsTo(Zona::class, 'zona_encargada');
    }

    // ==================== ACCESSORS ====================
    
    public function getNombreCompletoAttribute(): string
    {
        return $this->user->nombre_completo;
    }
}
