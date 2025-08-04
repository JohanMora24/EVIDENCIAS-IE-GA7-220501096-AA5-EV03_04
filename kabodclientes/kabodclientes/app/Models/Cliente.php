<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    // Nombre de la tabla existente
    protected $table = 'cliente';

    // Clave primaria personalizada
    protected $primaryKey = 'Id_Cliente';

    // No está usando incrementos automáticos ya que tú pasas el Id manualmente
    public $incrementing = false;

    // Si tu tabla no tiene columnas created_at / updated_at
    public $timestamps = false;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'Id_Cliente',
        'Nombre_Cliente',
        'Telefono_Cliente',
        'Email_Cliente',
        'Direccion_Cliente',
        'Id_Vendedor',
        'Contrasena',
    ];

    // Ocultar la contraseña en las respuestas
    protected $hidden = [
        'Contrasena',
    ];
}

