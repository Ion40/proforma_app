<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendedores extends Model
{
    use HasFactory;

    protected $table = 'vendedores';

    protected $fillable = [
        'id',
        'vendedor',
        'estatus',
        "id_user"
    ];

}
