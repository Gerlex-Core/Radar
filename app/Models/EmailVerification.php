<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EmailVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'codigo',
        'token',
        'expires_at',
        'usado',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'usado' => 'boolean',
        ];
    }

    // ==================== SCOPES ====================
    
    public function scopeValidos($query)
    {
        return $query->where('usado', false)
                     ->where('expires_at', '>', now());
    }

    public function scopeDeEmail($query, string $email)
    {
        return $query->where('email', $email);
    }

    // ==================== METHODS ====================
    
    public function isValido(): bool
    {
        return !$this->usado && $this->expires_at->isFuture();
    }

    public function marcarUsado(): bool
    {
        return $this->update(['usado' => true]);
    }

    // ==================== STATIC METHODS ====================
    
    public static function generarCodigo(string $email, int $minutos = 15): self
    {
        // Invalidar códigos anteriores
        self::where('email', $email)->update(['usado' => true]);

        return self::create([
            'email' => $email,
            'codigo' => str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes($minutos),
        ]);
    }

    public static function verificar(string $email, string $codigo): ?self
    {
        $verification = self::validos()
            ->deEmail($email)
            ->where('codigo', $codigo)
            ->first();

        if ($verification) {
            $verification->marcarUsado();
        }

        return $verification;
    }

    public static function verificarPorToken(string $token): ?self
    {
        $verification = self::validos()
            ->where('token', $token)
            ->first();

        if ($verification) {
            $verification->marcarUsado();
        }

        return $verification;
    }
}
