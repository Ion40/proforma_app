<?php

namespace App\Http\Controllers;

use App\Models\Vendedores;
use Illuminate\Http\Request;

class OrdenCompraController extends Controller
{
    public function index()
    {
        $vendedores =  Vendedores::join('users', 'vendedores.id_user', '=', 'users.id')
                ->select('vendedores.*') // Selecciona los campos necesarios
                ->where('users.id', auth()->user()->id)
                ->get();

        return view('orden_compra.index', compact('vendedores'));
    }


}
