<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Productos;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;
use App\Models\ListasPrecios;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\isEmpty;
use Illuminate\Support\Facades\Validator;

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
                    'pr.id_lista_precio',
                    'p.unidad_empaque'
                )
                ->where('pr.id_lista_precio', $idLista);

            if($datos != null && isEmpty($datos)){
                $productos->where(function ($query) use ($datos) {
                    $query->where('p.descripcion', 'like', '%' . $datos . '%') // Filtro por descripcion
                        ->orWhere('p.cod_item', 'like', '%' . $datos . '%'); // Filtro por cod_item
                });
            }

             $lastQuery  = DB::getQueryLog();


            $result = $productos->take(50)->get();
            $arr = [];

            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->cod_item,
                    'nombre' => $value->descripcion,
                    'precio' => $value->precio_sin_iva,
                    'um' => $value->unidad_empaque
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

    public function obtenerMunicipios(Request $request): JsonResponse{
        try {
            DB::enableQueryLog();

            $datos = $request->input('q');

            $municipios = DB::table('ordenescomprasdb.municipios as p')
                ->select(
                    'p.id',
                    'p.municipio',
                );

            if($datos != null && isEmpty($datos)){
                $municipios->where('p.municipio', 'like', '%' . $datos . '%');
            }

            $result = $municipios->take(50)->get();
            $arr = [];

            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->id,
                    'municipio' => $value->municipio
                ];
            }

            return response()->json($arr, 200)->setStatusCode(200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error al obtener los municipios',
                'message' => $e->getMessage()
            ], 500)->setStatusCode(500);
        }
    }

    public function obtenerClientes(Request $request): JsonResponse{
        try {
            DB::enableQueryLog();

            $datos = $request->input('q');
            $idVendedor = $request->input('idVendedor');
            $idRol = $request->input('idRol');
            $page = $request->input('page', 1); // Página actual
            $limit = 50; // Cantidad de registros por página
            $offset = ($page - 1) * $limit; // Offset

            $municipios = DB::table('ordenescomprasdb.clientes as c')
                ->select(
                    'c.nombre_comercial',
                    'c.nombre_actual',
                    'c.telefono',
                    'c.direccion',
                    'c.id',
                    'sector1',
                    'sector2'
                );


             if ($idRol == 2) {
                 $municipios->where('c.vendedor_asignado', $idVendedor);
             }

            if($datos != null && isEmpty($datos)){
                $municipios->andWhere('c.nombre_actual', 'like', '%' . $datos . '%');
            }

            $result = $municipios->offset($offset)->take($limit)->get();
            $arr = [];

            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->id,
                    'name' => $value->nombre_actual,
                    'comercial' => $value->nombre_comercial,
                    'telefono' => $value->telefono != null ? $value->telefono : '-',
                    'direccion' => $value->direccion != null ? $value->direccion : '-',
                    'sector1' => $value->sector1 != null ? $value->sector1 : '-',
                    'sector2' => $value->sector2 != null ? $value->sector2 : '-'
                ];
            }

            return response()->json($arr, 200)->setStatusCode(200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error al obtener los clientes',
                'message' => $e->getMessage()
            ], 500)->setStatusCode(500);
        }
    }

    public function guardarOrdenCompra(Request $request): JsonResponse{
        try {
            $codigo = $request->input('codigo');
            $tipoVenta = $request->input('tipoVenta');
            $date = $request->input('date');
            $ddlMunicipios = $request->input('ddlMunicipios');
            $dueno = $request->input('dueno');
            $nombreComercial = $request->input('nombreComercial');
            $sector1 = $request->input('sector1');
            $sector2 = $request->input('sector2');
            $telefono = $request->input('telefono');
            $vendedor = $request->input('vendedor');
            $direccion = $request->input('direccion');
            $ddlClientes = $request->input('ddlClientes');
            $productos = json_decode($request->input('productos'), true);

            //VALIDAR CAMPOS CON VALIDATOR
            $validator = Validator::make($request->all(), [
                'codigo' => 'required',
                'date' => 'required',
                'ddlMunicipios' => 'required',
                'dueno' => 'required',
                'nombreComercial' => 'required',
                'direccion' => 'required',
                'telefono' => 'required',
                'vendedor' => 'required',
                'productos' => 'required',
                'tipoVenta' => 'required',
                'ddlClientes' => 'required'
            ],[
                'codigo.required' => 'El código es obligatorio',
                'date.required' => 'La fecha es obligatoria',
                'ddlMunicipios.required' => 'El municipio es obligatorio',
                'dueno.required' => 'El dueño es obligatorio',
                'nombreComercial.required' => 'El nombre comercial es obligatorio',
                'direccion.required' => 'La dirección es obligatoria',
                'telefono.required' => 'El teléfono es obligatorio',
                'vendedor.required' => 'El vendedor es obligatorio',
                'productos.required' => 'Los productos son obligatorios',
                'tipoVenta.required' => 'El tipo de venta es obligatorio',
                'ddlClientes.required' => 'El cliente es obligatorio'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => 'Los campos marcados con color rojo son obligatorios',
                    'message' => $validator->errors()
                ], 500)->setStatusCode(500);
            }

            //Validar datos de productos
            if(count($productos) == 0){
                return response()->json([
                    'error' => 'Debe agregar productos a la orden de compra',
                    'message' => $validator->errors(),
                ], 500)->setStatusCode(500);

            }

            DB::beginTransaction();

            $id = OrdenCompra::create([
                "fecha_orden" => $date,
                "id_vendedor" => $vendedor, //id usuario logueado;
                "id_cliente" => $ddlClientes,
                "id_estado" => 1,
                "tipo_venta" => $tipoVenta,
                "codigo" => $codigo,
                "telefono" => $telefono,
                "nombre_comercial" => $nombreComercial,
                "dueno" => $dueno,
                "id_municipio" => $ddlMunicipios,
                "direccion" => $direccion,
                "sector1" => $sector1,
                "sector2" => $sector2,
                "total" => 0
            ])->id;

            foreach ($productos as $key => $value) {
                DB::table('ordenescomprasdb.detalleordencompra')->insert([
                    'id_orden_compra' => $id,
                    'cod_item' => $value['codigo'],
                    'descripcion' => $value["descripcion"],
                    'cantidad' => $value["cantidad"],
                    'um' => $value["um"],
                    'precio_unitario' => $value["precio"],
                    'iva' => $value["IVA"],
                    'descuento' => $value["descuento"],
                    'total' => $value["total"],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => 'Orden de compra guardada correctamente',
                'id_orden' => $id
            ], 200)->setStatusCode(200);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error al guardar la orden de compra',
                'message' => $e->getMessage()
            ], 500)->setStatusCode(500);
        }
    }
}
