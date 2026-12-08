<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividads';

    protected $fillable = [
        'usuario_nombre',
        'area',
        'descripcion',
    ];

    /**
     * Registra una entrada en la bitácora de actividades desde controladores, observadores o seeders.
     */
    public static function registrar(string $area, string $descripcion, ?string $usuarioNombre = null): self
    {
        return self::create([
            'usuario_nombre' => $usuarioNombre ?: (Auth::user()?->name ?? 'Sistema'),
            'area'           => $area,
            'descripcion'    => $descripcion,
        ]);
    }
}
