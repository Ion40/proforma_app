<x-app-layout>
<div class="row">
    <div class="col-xl-12"></div>
        <div class="mt-4 bg-gray">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Vendedores</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Estatus</th>
                                            {{-- <th>Acciones</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($vendedores as $vendedor)
                                            <tr>
                                                <td>{{ $vendedor->id }}</td>
                                                <td>{{ $vendedor->vendedor }}</td>
                                                <td>{{$vendedor->estatus}}</td>
                                                {{-- <td>
                                                    <a href="{{ route('vendedores.edit', $vendedor->id) }}" class="btn btn-warning">Editar</a>
                                                    <a href="{{ route('vendedores.destroy', $vendedor->id) }}" class="btn btn-danger">Eliminar</a>
                                                </td> --}}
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
</x-app-layout>
