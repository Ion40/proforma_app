<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrdenCompraController extends Controller
{
    public function index()
    {
        return view('orden_compra.index');
    }


}
