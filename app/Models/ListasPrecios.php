<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListasPrecios extends Model
{
    use HasFactory;
    protected $table = 'listas_precios';
    protected $fillable = ['id', 'nombre_lista','nombre_corto'];
}
