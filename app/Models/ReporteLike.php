<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReporteLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporte_id',
        'user_id',
        'tipo',
    ];

    // ==================== RELATIONSHIPS ====================
    
    public function reporte()
    {
        return $this->belongsTo(Reporte::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ==================== METHODS ====================
    
    public function isLike(): bool
    {
        return $this->tipo === 1;
    }

    public function isDislike(): bool
    {
        return $this->tipo === -1;
    }

    // ==================== STATIC METHODS ====================
    
    public static function votar(int $reporteId, int $userId, int $tipo): self
    {
        return self::updateOrCreate(
            ['reporte_id' => $reporteId, 'user_id' => $userId],
            ['tipo' => $tipo]
        );
    }

    public static function quitarVoto(int $reporteId, int $userId): bool
    {
        return self::where('reporte_id', $reporteId)
            ->where('user_id', $userId)
            ->delete() > 0;
    }
}
