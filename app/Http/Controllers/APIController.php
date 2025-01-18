<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Productos;
use App\Models\ListasPrecios;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\isEmpty;

class APIController extends Controller
{
    public function obtenerListas(Request $request): JsonResponse{
        try {
            DB::enableQueryLog();
             $datos = $request->input('q');

            $listas = ListasPrecios::query();

            if($datos != null && isEmpty($datos)){
                $listas->where('nombre_lista', 'like', '%' . $datos . '%');
                $listas->orWhere('nombre_corto', 'like', '%' . $datos . '%');
            }

            $result = $listas->get();
            $arr = [];
            $lastQuery  = DB::getQueryLog();


            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->id,
                    'nombre' => $value->nombre_lista,
                ];
            }

            return response()->json($arr, 200)->setStatusCode(200);

            return response()->json($result, 200)->setStatusCode(200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error al obtener las listas',
                'message' => $e->getMessage()
            ], 500)->setStatusCode(500);
        }
    }

    public function obtenerProductos(Request $request): JsonResponse{
        try {
            DB::enableQueryLog();

            $datos = $request->input('q');
            $idLista = $request->input('idLista');

            $productos = DB::table('ordenescomprasdb.productos as p')
                ->join('ordenescomprasdb.precios as pr', 'pr.codigo_item', '=', 'p.cod_item')
                ->select(
                    'p.cod_item',
                    'p.descripcion',
                    'pr.precio_con_iva',
                    'pr.precio_sin_iva',
                    'pr.id_lista_precio'
                )
                ->where('pr.id_lista_precio', $idLista);

            if($datos != null && isEmpty($datos)){
                $productos->where(function ($query) use ($datos) {
                    $query->where('p.descripcion', 'like', '%' . $datos . '%') // Filtro por descripcion
                        ->orWhere('p.cod_item', 'like', '%' . $datos . '%'); // Filtro por cod_item
                });
            }

             $lastQuery  = DB::getQueryLog();


            $result = $productos->get();
            $arr = [];

            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->cod_item,
                    'nombre' => $value->descripcion,
                    'precio_unitario' => $value->precio_sin_iva
                ];
            }

            return response()->json($arr, 200)->setStatusCode(200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error al obtener los productos',
                'message' => $e->getMessage()
            ], 500)->setStatusCode(500);
        }
    }
}
