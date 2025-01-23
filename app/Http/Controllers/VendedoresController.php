<?php

namespace App\Http\Controllers;

use App\Models\Vendedores;
use Illuminate\Http\Request;

class VendedoresController extends Controller
{
    public function index()
    {
        $vendedores = Vendedores::all();
        return view('vendedores.index', compact('vendedores'));
    }
}
