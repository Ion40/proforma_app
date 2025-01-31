<x-app-layout>
    <div class="row">
        <div class="col-xl-12">
        <div class="mt-4 bg-gray">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h2 class="m-0 font-weight-bold">Usuarios</h2>
                            <a id="btnNuevoUsuario" href="javascript:void(0);" class="btn btn-dark">
                                <i class="fas fa-plus"></i> Nuevo Usuario
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Usuario</th>
                                            <th>Email</th>
                                            <th>Roles</th>
                                            <th>Estatus</th>
                                            <th>created_at</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->rol_nombre}}</td>
                                                <td>{{ $user->estatus }}</td>
                                                <td>{{ $user->created_at }}</td>
                                                <td>
                                                    @if ($user->estatus == 'ACTIVO')
                                                    <div class="dropdown">
                                                        <button class="btn btn-dark dropdown-toggle" type="button" id="drop{{$user->id}}" data-bs-toggle="dropdown"
                                                            data-bs-container="body" aria-expanded="false">
                                                            opciones
                                                        </button>
                                                            <ul class="dropdown-menu" aria-labelledby="drop{{$user->id}}">
                                                                <li><a data-id="{{$user->id}}" class="dropdown-item modificarCli" href="javascript:void(0);">Modificar</a></li>
                                                                <li><a class="dropdown-item text-danger bajaUser" data-id="{{$user->id}}" href="javascript:void(0);">Dar de baja</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        @else
                                                            <div class="dropdown">
                                                                <button class="btn btn-dark dropdown-toggle disabled" type="button"  data-bs-toggle="dropdown"
                                                                    data-bs-container="body" aria-expanded="false">
                                                                    opciones
                                                                </button>
                                                            </div>
                                                        @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- modal --}}
    <div class="modal fade" id="modalUsuario" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="formUsuario">
                        <div class="col-xl-6">
                            <div class="form-group">
                                <label for="name">Nombre</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <input type="hidden" class="form-control" id="id" name="id">
                                <span></span>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <span></span>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <span></span>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="form-group">
                                <label for="password_confirmation">Confirmar Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                <span></span>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="form-group">
                                <label for="password_confirmation">Roles</label>
                                <select name="" class="form-select" id="roles">
                                    <option value="" disabled selected>Seleccionar</option>
                                    @foreach ($roles as $rol)
                                        <option value="{{ $rol->id }}">{{ $rol->nombre_rol }}</option>
                                    @endforeach
                                </select>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-dark" id="btnGuardarUsuario">Guardar</button>
                </div>
            </div>
        </div>
    </div>
<script>
    const api_store_user = "{{ route('usuarios.store') }}";
    const api_baja_user = "{{ route('usuarios.bajaUser') }}";
    const url_get_user = "{{ route('usuarios.obtenerUserById', ':id') }}";
    // const api_municipios = "{{ route('obtenerMunicipios') }}";
    // const api_guardar = "{{ route('guardarOrdenCompra') }}";
</script>
<script type="module" src="{{ asset('/js/custom/usuarios.js') }}"></script>
</x-app-layout>
