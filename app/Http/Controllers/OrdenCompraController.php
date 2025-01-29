<?php

namespace App\Http\Controllers;

use App\Models\Vendedores;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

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

    public function generarPDF($id)
    {
        $ordenes = OrdenCompra::where('id_orden', $id)
            ->join('vendedores', 'ordenescompra.id_vendedor', '=', 'vendedores.id')
            ->join('departamentos', 'ordenescompra.id_departamento', '=', 'departamentos.id')
            ->join('municipios', 'ordenescompra.id_municipio', '=', 'municipios.id')
            ->select('ordenescompra.*', 'vendedores.vendedor as vendedor_nombre', 'municipios.municipio as municipio_nombre','vendedores.id as id_vendedor', 'departamentos.nombre as departamento')
            ->get();


        $detalles = DB::table('ordenescomprasdb.detalleordencompra')
                    ->where('id_orden_compra', $id)
                    ->get();

         return view('orden_compra.pdf', compact('ordenes', 'detalles'));
    }

    public function ocLista()
    {
        DB::enableQueryLog();
        $ordenes = OrdenCompra::join('vendedores', 'ordenescompra.id_vendedor', '=', 'vendedores.id')
        ->join('estados_oc', 'estados_oc.id_estado', '=', 'ordenescompra.id_estado',);
        if (auth()->user()->id_rol != 1) {
            $ordenes = $ordenes->where('vendedores.id_user', auth()->user()->id);
        }
        $ordenes = $ordenes->select('ordenescompra.*', 'vendedores.vendedor as vendedor_nombre','estados_oc.badge_estado as estado')
        ->get();

        //dd(DB::getQueryLog());
        return view('orden_compra.oc_lista', compact('ordenes'));
    }

}
