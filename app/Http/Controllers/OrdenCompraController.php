<?php

namespace App\Http\Controllers;

use App\Models\Vendedores;
use App\Models\OrdenCompra;
use App\Models\MetodoEnvio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class OrdenCompraController extends Controller
{
    public function index()
    {
        $metodoEnvio = MetodoEnvio::all();

        $vendedor =  Vendedores::join('users', 'vendedores.id_user', '=', 'users.id')
                ->select('vendedores.*'); // Selecciona los campos necesarios
                if (auth()->user()->id_rol != 1) {
                    $vendedor = $vendedor->where('users.id', auth()->user()->id);
                }
                $vendedores = $vendedor->get();

        return view('orden_compra.index', compact('vendedores', 'metodoEnvio'));
    }

    public function generarPDF($id)
    {
        $ordenes = OrdenCompra::where('id_orden', $id)
            ->leftJoin('vendedores', 'ordenescompra.id_vendedor', '=', 'vendedores.id')
            ->leftJoin('users', 'ordenescompra.id_user_venta', '=', 'users.id')
            ->join('departamentos', 'ordenescompra.id_departamento', '=', 'departamentos.id')
            ->join('municipios', 'ordenescompra.id_municipio', '=', 'municipios.id')
            ->select('ordenescompra.*', 'vendedores.vendedor as vendedor_nombre', 'municipios.municipio as municipio_nombre','vendedores.id as id_vendedor', 'departamentos.nombre as departamento', 'users.name as user_venta')
            ->get();


        $detalles = DB::table('detalleordencompra')
                    ->where('id_orden_compra', $id)
                    ->get();

         return view('orden_compra.pdf', compact('ordenes', 'detalles'));
    }

    public function ocLista()
    {
        DB::enableQueryLog();
        $ordenes = OrdenCompra::leftJoin('vendedores', 'ordenescompra.id_vendedor', '=', 'vendedores.id')
        ->leftJoin('users', 'ordenescompra.id_user_venta', '=', 'users.id')
        ->join('estados_oc', 'estados_oc.id_estado', '=', 'ordenescompra.id_estado',);
        if (auth()->user()->id_rol != 1) {
            $ordenes = $ordenes->where('vendedores.id_user', auth()->user()->id);
        }
        $ordenes = $ordenes->select('ordenescompra.*', 'vendedores.vendedor as vendedor_nombre','estados_oc.badge_estado as estado', 'users.name as user_venta')
        ->get();

        //dd(DB::getQueryLog());
        return view('orden_compra.oc_lista', compact('ordenes'));
    }

}
