<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',       // ✅ CORREGIDO: De 'name' a 'nombre'
        'apellido',     // ✅ AÑADIDO: Campo 'apellido'
        'email',
        'password',
        'id_rol',       // ✅ AÑADIDO: Para mass assignment en el Seeder
        'activo',       // ✅ AÑADIDO: Para mass assignment en el Seeder
        'email_verified_at', // Para permitir el llenado en el Seeder
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ====================================================================
    // RELACIONES
    // ====================================================================

    /**
     * Obtiene el rol al que pertenece el usuario.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_rol');
    }

    /**
     * Obtiene el registro de estudiante (si existe).
     * Nota: Asumimos que la clave foránea en 'estudiantes' es 'user_id'.
     */
    public function estudiante()
    {
        return $this->hasOne(Estudiante::class, 'user_id');
    }


    // ====================================================================
    // ACCESORS (MÉTODOS)
    // ====================================================================

    /**
     * Get the user's initials from nombre and apellido.
     */
    public function initials(): string
    {
        // 1. Combina nombre y apellido
        $fullName = trim($this->nombre . ' ' . ($this->apellido ?? ''));

        if (empty($fullName)) {
            return '';
        }

        // 2. Utiliza la lógica de Str para obtener las iniciales (las dos primeras palabras)
        return Str::of($fullName)
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');
    }
}
