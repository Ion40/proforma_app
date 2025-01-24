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
            ->join('municipios', 'ordenescompra.id_municipio', '=', 'municipios.id')
            ->select('ordenescompra.*', 'vendedores.vendedor as vendedor_nombre', 'municipios.municipio as municipio_nombre')
            ->get();


        $detalles = DB::table('ordenescomprasdb.detalleordencompra')
                    ->where('id_orden_compra', $id)
                    ->get();

         return view('orden_compra.pdf', compact('ordenes', 'detalles'));
        //  $pdf = PDF::loadView('orden_compra.pdf', compact('ordenes', 'detalles'));
        //  return $pdf->stream('orden-compra.pdf');
         //return $pdf->download('orden_compra.pdf');
    }

}
