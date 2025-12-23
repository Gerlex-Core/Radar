<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Reporte extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'titulo',
        'descripcion',
        'estado',
        'fotos_url',
        'fecha',
        'latitud',
        'longitud',
        'user_id',
        'categoria_id',
        'zona_id',
        'moderador_id',
        'motivo_rechazo',
        'fecha_moderacion',
    ];

    protected function casts(): array
    {
        return [
            'fotos_url' => 'array',
            'fecha' => 'date',
            'latitud' => 'decimal:8',
            'longitud' => 'decimal:8',
            'fecha_moderacion' => 'datetime',
        ];
    }

    // ==================== RELATIONSHIPS ====================
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function zona()
    {
        return $this->belongsTo(Zona::class);
    }

    public function moderador()
    {
        return $this->belongsTo(User::class, 'moderador_id');
    }

    public function likes()
    {
        return $this->hasMany(ReporteLike::class);
    }

    // ==================== SCOPES ====================
    
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeAprobados($query)
    {
        return $query->where('estado', 'aprobado');
    }

    public function scopeRechazados($query)
    {
        return $query->where('estado', 'rechazado');
    }

    public function scopePublicos($query)
    {
        return $query->where('estado', 'aprobado');
    }

    // ==================== ACCESSORS ====================
    
    public function getLikesCountAttribute(): int
    {
        return $this->likes()->where('tipo', 1)->count();
    }

    public function getDislikesCountAttribute(): int
    {
        return $this->likes()->where('tipo', -1)->count();
    }

    public function getScoreAttribute(): int
    {
        return $this->likes_count - $this->dislikes_count;
    }

    public function getCoordenadasAttribute(): ?string
    {
        if ($this->latitud && $this->longitud) {
            return "{$this->latitud}, {$this->longitud}";
        }
        return null;
    }

    // ==================== METHODS ====================
    
    public function aprobar(User $moderador, ?string $comentario = null): bool
    {
        $this->update([
            'estado' => 'aprobado',
            'moderador_id' => $moderador->id,
            'fecha_moderacion' => now(),
        ]);
        return true;
    }

    public function rechazar(User $moderador, string $motivo): bool
    {
        $this->update([
            'estado' => 'rechazado',
            'moderador_id' => $moderador->id,
            'motivo_rechazo' => $motivo,
            'fecha_moderacion' => now(),
        ]);
        return true;
    }

    public function archivar(): bool
    {
        return $this->update(['estado' => 'archivado']);
    }
}
