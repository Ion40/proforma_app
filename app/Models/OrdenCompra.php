<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenCompra extends Model
{
    use HasFactory;

    protected $table = 'ordenescompra';

    protected $fillable = [
        "id_orden",
        "fecha_orden",
        "id_vendedor",
        "id_user_venta",
        "id_cliente",
        "id_estado",
        "tipo_venta",
        "codigo",
        "telefono",
        "nombre_comercial",
        "dueno",
        "id_departamento",
        "id_municipio",
        "direccion",
        "sector1",
        "sector2",
        "total_orden",
        "datos_adicionales",
        "id_tipo_envio"
    ];

}
