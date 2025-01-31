<?php

namespace App\Http\Controllers;

use App\Models\Roles;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UsuariosController extends Controller
{
    public function index()
    {
        $users = User::join('roles', 'users.id_rol', '=', 'roles.id')
                ->select('users.*', 'roles.nombre_rol as rol_nombre') // Selecciona los campos necesarios
                ->get();
        $roles = Roles::all();
        return view('usuarios.index', compact('users', 'roles'));
    }

    public function store()
    {
        try {
            $data = request()->all();
            if ($data["option"] == "create") {
                //VALIDAR CAMPOS CON VALIDATOR
                $validator = Validator::make($data, [
                    'name' => 'required',
                    'email' => 'required',
                    'password' => 'required',
                    'password_confirmation' => 'required|same:password',
                    'roles' => 'required',
                ], [
                    'name.required' => 'El nombre es obligatorio',
                    'email.required' => 'El email es obligatorio',
                    'password.required' => 'El password es obligatorio',
                    'password_confirmation.required' => 'El password es obligatorio',
                    'password_confirmation.same' => 'Los passwords no coinciden',
                    'roles.required' => 'El rol es obligatorio',
                ]);
            } else  {
                //VALIDAR CAMPOS CON VALIDATOR
                $validator = Validator::make($data, [
                    'name' => 'required',
                    'email' => 'required',
                    'roles' => 'required',
                ], [
                    'name.required' => 'El nombre es obligatorio',
                    'email.required' => 'El email es obligatorio',
                    'roles.required' => 'El rol es obligatorio',
                ]);
            }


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
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'id_rol' => $data['roles'],
                ])->id;

                //SI EL ROL ES VENDEDOR GUARDAR UN NUEVO VENDEDOR EN LA TABLA VENDEDORES CON EL ID DEL USUARIO CREADO
                if ($data['roles'] == 2) {
                    $vendedor = DB::table('vendedores')->insert([
                        'id_user' => $user,
                        'vendedor' => $data['name'],
                        'estatus' => 'ACTIVO',
                    ]);
                }
                $mensaje = "'Usuario creado correctamente'";
             } else {
                $user = User::find($data["id"]);
                $user->update([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'id_rol' => $data['roles'],
                ]);
                //SI EL ROL ES VENDEDOR GUARDAR UN NUEVO VENDEDOR EN LA TABLA VENDEDORES CON EL ID DEL USUARIO CREADO
                if ($data['roles'] == 2) {
                    $vendedor = DB::table('vendedores')->where('id_user', $data["id"])->update([
                        'vendedor' => $data['name'],
                    ]);
                }
                $mensaje = "'Usuario modificado correctamente'";
             }
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => $mensaje,
            ], 200)->setStatusCode(200);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
                "message" => "Error al crear el usuario"
            ], 500)->setStatusCode(500);
        }
    }

    public function bajaUser(Request $request)
    {
        try {
            DB::beginTransaction();
            $user = User::find($request->id);
            $user->estatus = 'INACTIVO';
            $user->save();

            $vendedor = DB::table('vendedores')->where('id_user', $request->id)->update([
                'estatus' => 'INACTIVO',
            ]);

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Usuario dado de baja correctamente',
            ], 200)->setStatusCode(200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
                "message" => "Error al dar de baja el usuario"
            ], 500)->setStatusCode(500);
        }
    }

    public function obtenerUserById($id)
    {
        $result = User::find($id);
        return response()->json($result);
    }
}
