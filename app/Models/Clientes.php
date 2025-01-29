<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'codigo_cliente',
        'nombre_actual',
        'nombre_comercial',
        'vendedor_asignado',
        'estatus',
        'credito_maximo_aprobado',
        'dias_maximo_credito',
        'tipo_cliente',
        'id_departamento',
        'id_municipio',
        'direccion',
        'sector1',
        'sector2',
        'telefono',
    ];

}
