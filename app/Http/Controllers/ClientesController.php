<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Stmt\TryCatch;

class ClientesController extends Controller
{
    public function index(){
        return view('clientes.index');
    }

    public function store(Request $request)
    {
        try {
            $data = $request->all();
            $validator = Validator::make($data, [
                "codigo" => "required",
                "nombre" => "required",
                "nombre_comercial" => "required",
                "departamento" => "required",
                "municipio" => "required",
                "id_vendedor" => "required",
                "tipo_cliente" => "required",
                "max_credito" => "required",
                "dias_credito" => "required",
                "direccion" => "required",
                "telefono" => "required"
            ],[
                "codigo.required" => "El codigo es obligatorio",
                "nombre.required" => "El nombre es obligatorio",
                "nombre_comercial.required" => "El nombre comercial es obligatorio",
                "departamento.required" => "El departamento es obligatorio",
                "municipio.required" => "El municipio es obligatorio",
                "id_vendedor.required" => "El vendedor es obligatorio",
                "tipo_cliente.required" => "El tipo de cliente es obligatorio",
                "max_credito.required" => "El credito maximo es obligatorio",
                "dias_credito.required" => "Los dias de credito es obligatorio",
                "direccion.required" => "La direccion es obligatorio",
                "telefono.required" => "El telefono es obligatorio"
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors(),
                    "message" => "Los campos marcados con color rojo son obligatorios"
                ], 400)->setStatusCode(400);
            }

            DB::beginTransaction();
            $mensaje = "";

            if ($data["option"] == "create") {
                $cliente = Clientes::create([
                    'codigo_cliente' => $data["codigo"],
                    'nombre_actual' => $data["nombre"],
                    'nombre_comercial' => $data["nombre_comercial"],
                    'vendedor_asignado' => $data["id_vendedor"],
                    'estatus' => 'ACTIVO',
                    'credito_maximo_aprobado' => $data["max_credito"],
                    'dias_maximo_credito' => $data["dias_credito"],
                    'tipo_cliente' => $data["tipo_cliente"],
                    'id_departamento' => $data["departamento"],
                    'id_municipio' => $data["municipio"],
                    'direccion' => $data["direccion"],
                    'sector1' => '',
                    'sector2' => '',
                    'telefono' => $data["telefono"],
                ]);
                $mensaje = "Cliente creado exitosamente";
            } else {
                $cliente = Clientes::find($data["id"]);
                $cliente->update([
                    'codigo_cliente' => $data["codigo"],
                    'nombre_actual' => $data["nombre"],
                    'nombre_comercial' => $data["nombre_comercial"],
                    'vendedor_asignado' => $data["id_vendedor"],
                    'credito_maximo_aprobado' => $data["max_credito"],
                    'dias_maximo_credito' => $data["dias_credito"],
                    'tipo_cliente' => $data["tipo_cliente"],
                    'id_departamento' => $data["departamento"],
                    'id_municipio' => $data["municipio"],
                    'direccion' => $data["direccion"],
                    'telefono' => $data["telefono"],
                ]);
                $mensaje = "Cliente actualizado exitosamente";
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'data' => $cliente,
                "message" => $mensaje
            ], 200)->setStatusCode(200);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
                "message" => "Error al crear el cliente"
            ], 500)->setStatusCode(500);
        }
    }

    public function obtenerClientesDT(){
        $result = Clientes::all();
        return response()->json(["data" => $result]);
    }

    public function obtenerClientesById($id)
    {
        $result = Clientes::find($id);
        return response()->json($result);
    }
}
