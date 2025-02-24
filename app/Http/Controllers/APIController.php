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

            $productos = DB::table('productos as p')
                ->join('precios as pr', 'pr.codigo_item', '=', 'p.cod_item')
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

    public function obtenerDepartamentos(Request $request): JsonResponse{
        try {
            DB::enableQueryLog();

            $datos = $request->input('q');
            //$idCliente = $request->input('id_cliente');

            $departamentos = DB::table('departamentos as d')
                ->select(
                    'd.id',
                    'd.nombre',
                );

            if($datos != null && isEmpty($datos)){
                $departamentos->where('d.nombre', 'like', '%' . $datos . '%');
            }

            $result = $departamentos->take(50)->get();
            $arr = [];

            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->id,
                    'name' => $value->nombre
                ];
            }

            return response()->json($arr, 200)->setStatusCode(200);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Error al obtener los departamentos',
                'message' => $e->getMessage()
            ], 500)->setStatusCode(500);
        }
    }

    public function obtenerMunicipios(Request $request): JsonResponse{
        try {
            DB::enableQueryLog();

            $datos = $request->input('q');
            $idDepto = $request->input('id_departamento');
            $municipios = DB::table('municipios as p')
                ->select(
                    'p.id',
                    'p.municipio',
                )
                ->where('p.departamento_id', $idDepto);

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
            $limit = 500; // Cantidad de registros por página
            $offset = ($page - 1) * $limit; // Offset

            $municipios = DB::table('clientes as c')
                ->where('c.estatus', '=', 'ACTIVO')
                ->select(
                    'c.nombre_comercial',
                    'c.codigo_cliente',
                    'c.nombre_actual',
                    'c.telefono',
                    'c.direccion',
                    'c.id',
                    'c.tipo_cliente',
                    'c.id_departamento',
                    'c.id_municipio',
                );


            if ($idRol == "2") {
                //or c.vendedor_asignado = 0
                $municipios->where('c.vendedor_asignado', $idVendedor);
                $municipios->orWhere('c.codigo_cliente', '999');
            }

            if($datos != null && isEmpty($datos)){
                $municipios->where('c.nombre_actual', 'like', '%' . $datos . '%');
            }
            //$municipios->where('c.codigo_cliente', 999);

            // ->offset($offset)->take($limit)
            $result = $municipios->get();
            $arr = [];

            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->id,
                    'name' => $value->nombre_actual,
                    'code' => $value->codigo_cliente,
                    'comercial' => $value->nombre_comercial,
                    'telefono' => $value->telefono != null ? $value->telefono : '-',
                    'direccion' => $value->direccion != null ? $value->direccion : '-',
                    'tipo_cliente' => $value->tipo_cliente != null ? $value->tipo_cliente : '-',
                    'departamento' => $value->id_departamento != null ? $value->id_departamento : '-',
                    'municipio' => $value->id_municipio != null ? $value->id_municipio : '-'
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


    public function obtenerVendedores(Request $request): JsonResponse{
        try {
            DB::enableQueryLog();

            $datos = $request->input('q');
            $page = $request->input('page', 1); // Página actual
            $limit = 50; // Cantidad de registros por página
            $offset = ($page - 1) * $limit; // Offset

            $vendedores = DB::table('vendedores as v')
                ->where('v.estatus', '=', 'ACTIVO')
                ->select(
                    'v.id',
                    'v.vendedor',
                );

            if($datos != null && isEmpty($datos)){
                $vendedores->where('v.vendedor', 'like', '%' . $datos . '%');
            }

            $result = $vendedores->offset($offset)->take($limit)->get();
            $arr = [];

            foreach ($result as $key => $value) {
                $arr[$key] = [
                    'id' => $value->id,
                    'name' => $value->vendedor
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
            $id_vendedor = '';
            $id_user_vendedor = '';

            $tipoVenta = $request->input('tipoVenta');
            //setear fecha con formato año-mes-dia
            $date = date('Y-m-d', strtotime($request->input('date')));
            $ddlDepartamentos = $request->input('ddlDepartamentos');
            $ddlMunicipios = $request->input('ddlMunicipios');
            $dueno = $request->input('dueno');
            $nombreComercial = $request->input('nombreComercial');
            $datos_adicionales = $request->input('datos_adicionales');
            $id_tipo_envio = $request->input('id_tipo_envio');
            // $sector1 = $request->input('sector1');
            // $sector2 = $request->input('sector2');
            $telefono = $request->input('telefono');
            $vendedor = $request->input('vendedor');
            $rol = $request->input('rol');
            $direccion = $request->input('direccion');
            $ddlClientes = $request->input('ddlClientes');
            $productos = json_decode($request->input('productos'), true);

            //VALIDAR CAMPOS CON VALIDATOR
            $validator = Validator::make($request->all(), [
                'codigo' => 'required',
                'date' => 'required',
                'ddlDepartamentos' => 'required',
                'ddlMunicipios' => 'required',
                'dueno' => 'required',
                'nombreComercial' => 'required',
                'direccion' => 'required',
                'telefono' => 'required',
                'vendedor' => 'required',
                'productos' => 'required',
                'tipoVenta' => 'required',
                'ddlClientes' => 'required',
                'id_tipo_envio' => 'required'
            ],[
                'codigo.required' => 'El código es obligatorio',
                'date.required' => 'La fecha es obligatoria',
                'ddlDepartamentos.required' => 'El departamento es obligatorio',
                'ddlMunicipios.required' => 'El municipio es obligatorio',
                'dueno.required' => 'El dueño es obligatorio',
                'nombreComercial.required' => 'El nombre comercial es obligatorio',
                'direccion.required' => 'La dirección es obligatoria',
                'telefono.required' => 'El teléfono es obligatorio',
                'vendedor.required' => 'El vendedor es obligatorio',
                'productos.required' => 'Los productos son obligatorios',
                'tipoVenta.required' => 'El tipo de venta es obligatorio',
                'ddlClientes.required' => 'El cliente es obligatorio',
                'id_tipo_envio.required' => 'El tipo de envio es obligatorio'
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

            $id_vendedor = $rol == 2 ? $vendedor : 0;

            $id_user_vendedor = $rol != 2 ? $vendedor : 0;
            DB::beginTransaction();

            $id = OrdenCompra::create([
                "fecha_orden" => $date,
                "id_vendedor" => $id_vendedor, //id usuario logueado;
                "id_user_venta" => $id_user_vendedor,
                "id_cliente" => $ddlClientes,
                "id_estado" => 1,
                "tipo_venta" => $tipoVenta,
                "codigo" => $codigo,
                "telefono" => $telefono,
                "nombre_comercial" => $nombreComercial,
                "dueno" => $dueno,
                "id_departamento" => $ddlDepartamentos,
                "id_municipio" => $ddlMunicipios,
                "id_tipo_envio" => $id_tipo_envio,
                "direccion" => $direccion,
                "datos_adicionales" => $datos_adicionales == null ? '' : $datos_adicionales,
                "sector1" => '',
                "sector2" => '',
                "total" => 0
            ])->id;

            foreach ($productos as $key => $value) {
                DB::table('detalleordencompra')->insert([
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
