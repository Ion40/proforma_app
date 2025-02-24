<style>
    /* Select2 con bordes redondeados de Bootstrap 5 */
    .select2-container .select2-selection {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        height: calc(2.25rem + 2px);
        padding: 0.375rem 0.75rem;
    }

    .select2-container .select2-selection--single .select2-selection__rendered {
        color: #495057;
        line-height: 1.5;
    }

    .select2-container .select2-selection--single {
        background-color: #fff;
    }

    .select2-container .select2-selection--single .select2-selection__arrow {
        height: calc(2.25rem + 2px);
    }

    .select2-container .select2-selection--multiple {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
        height: auto;
    }
    .select2-container  {
  z-index: 1050 !important; /* Asegura que esté por encima de otros elementos */
}
</style>

<x-app-layout>
    <div class="row">
						<div class="col-xl-12">
							<div class="mt-4 bg-gray">
    <div id="divForm">
        <div class="card">
            <h2 class="text-center card-header bg-dark text-white">Orden de Compra</h2>
            <div class="card-body">

                <!-- Encabezado -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <label for="ddlListaPrecios" class="form-label">Lista de Precios</label>
                        <select name="" class="form-control choices-productos" id="ddlListaPrecios" style="width: 100%;">
                            <option value="" disabled selected>Seleccionar</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="dia" class="form-label flatpickr-human">Fecha Pedido</label>
                       <input type="text" class="form-control flatpickr-minimum flatpickr-input form-control-sm" id="date" placeholder="Select date.." readonly="readonly">
                       <span></span>
                    </div>
                    <div class="col-md-3">
                        <label for="mes" class="form-label">Vendedor</label>
                        @if (Auth::user()->id_rol != 2)
                            <input type="hidden" id="vendedor" value="{{ Auth::user()->id }}">
                            <input type="text" class="form-control form-control-sm" placeholder="Vendedor" value="{{ Auth::user()->name }}"
                                readonly>
                        @else
                            <input type="hidden" id="vendedor" value="{{ $vendedores[0]->id }}">
                            <input type="text" class="form-control form-control-sm" placeholder="Vendedor" value="{{ $vendedores[0]->vendedor }}"
                                readonly>
                        @endif
                        <input type="hidden" id="rol" value="{{ Auth::user()->id_rol }}">
                        <span></span>
                    </div>
                    <div class="col-md-3">
                        <label id="tipoVenta" class="form-label">Tipo/Venta</label>
                        <span></span>
                        <br>
                        <!-- radio buttons -->
                        <div class="form-check form-check-inline">
                            <input class="form-check-input rbtn-orange" type="radio" name="tipoVenta" id="contado"
                                value="contado">
                            <label class="form-check-label" for="contado">Contado</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="tipoVenta" id="credito" value="credito">
                            <label class="form-check-label" for="credito">Credito</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-body">
                <div class="row mt-4">
                    <div class="col-md-4">
                        <label for="ddlClientes" class="form-label">Clientes</label>
                        <select name="" class="form-select form-control-select-sm choices-single" id="ddlClientes">
                            <option value="" disabled selected>Seleccionar</option>
                        </select>
                        <span></span>
                    </div>
                    <div class="col-md-3">
                        <label for="cod" class="form-label">Código</label>
                        <input type="text" id="codigo" class="form-control form-control-sm" placeholder="Código">
                        <span></span>
                    </div>
                    <div class="col-md-3">
                        <label for="numero" class="form-label">Tel: Cliente</label>
                        <input type="text" id="telefono" class="form-control form-control-sm" placeholder="Número">
                        <span></span>
                    </div>
                </div>

                <!-- Información del cliente -->
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label for="nombreComercial" class="form-label">Nombre Comercial</label>
                        <input type="text" id="nombreComercial" class="form-control form-control-sm"
                            placeholder="Nombre Comercial">
                            <span></span>
                    </div>
                    <div class="col-md-4">
                        <label for="dueno" class="form-label">Dueño</label>
                        <input type="text" id="dueno" class="form-control form-control-sm" placeholder="Dueño">
                        <span></span>
                    </div>
                    <div class="col-md-4">
                        <label for="tipo" class="form-label">Tipo de Envio</label>
                        <select name="" class="form-select form-control-select-sm" id="id_tipo_envio">
                            <option value="" disabled selected>Seleccionar</option>
                            @foreach ($metodoEnvio as $tipos)
                                <option value="{{ $tipos->id }}">{{ $tipos->metodo_envio }}</option>
                            @endforeach
                        </select>
                        {{-- <input type="text" id="tipo" class="form-control form-control-sm" placeholder="Dueño"> --}}
                        <span></span>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-3">
                        <label for="ddlDepartamento" class="form-label">Departamento</label>
                        <select name="" class="form-select form-control-select-sm choices-single" id="ddlDepartamento">
                            <option value="" disabled selected>Seleccionar</option>
                        </select>
                        <span></span>
                    </div>
                    <div class="col-md-3">
                        <label for="ddlMunicipios" class="form-label">Municipio</label>
                        <select name="" class="form-select form-control-select-sm choices-single" id="ddlMunicipios">
                            <option value="" disabled selected>Seleccionar</option>
                        </select>
                        <span></span>
                    </div>
                    <div class="col-md-6">
                        <label for="datos_adicionales" class="form-label">Datos Adicionales:</label>
                        <textarea name="" class="form-control form-control-sm" id="datos_adicionales"></textarea>
                        <span></span>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea name="" class="form-control form-control-sm" id="direccion"></textarea>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="divProductos" class="card mt-4">
        <div class="card-body">
            <div class="row mt-2">
                <div class="col-md-6">
                    <label for="ddlproductos" class="form-label">Productos</label>
                    <select name="" class="form-control choices-productos" id="ddlproductos" style="width: 100%;">
                        <option value="" disabled selected>Seleccionar</option>
                    </select>
                    <input type="hidden" id="prodPrecio" value="">
                </div>
                <div class="col-md-2 col-sm-12 col-xs-12">
                    <label for="cantidad" class="form-label">Precio Unitario</label>
                    <div class="input-group">
                        <input type="number" disabled min="1" class="form-control" id="precioTxt" placeholder="precio">
                    </div>
                    {{-- <button id="btnInertRow" class="btn btn-dark">Insertar Fila Vacía</button> --}}
                </div>
                <div class="col-md-2 col-sm-12 col-xs-12">
                    <label for="cantidad" class="form-label">Cantidad</label>
                    <div class="input-group">
                        <input type="number" min="1" class="form-control" id="cantidad" placeholder="cantidad">
                    </div>
                    {{-- <button id="btnInertRow" class="btn btn-dark">Insertar Fila Vacía</button> --}}
                </div>
            </div>
            <div class="row mt-1">
                <div class="col-md-2">
                    <label class="form-label">Aplica Descuento?</label>
                    <br>
                    <!-- radio buttons -->
                    <div class="form-check form-check-inline">
                        <input class="form-check-input rbtn-orange" type="radio" name="descuentoCheck" id="conDescuento" value="si">
                        <label class="form-check-label" for="conDescuento">Si</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="descuentoCheck" id="sinDescuento" value="no">
                        <label class="form-check-label" for="sinDescuento">No</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="descuento" class="form-label">% Descuento</label>
                    <input type="number" min="0" id="descuentoValue" class="form-control form-control-sm" placeholder="Número">
                </div>
                <div class="col-md-3 mt-4">
                    <button id="btnInertProd" class="btn btn-dark" type="button"><i class="align-middle me-1"
                            data-feather="shopping-cart"></i>
                        Insertar</button>
                </div>
            </div>

            <!-- Tabla de productos -->
            <div class="table-responsive mt-4" style="max-height: 210px; overflow-y: auto;">
                <table class="table table-striped mb-0 table-sm" id="tblProductos">
                    <thead>
                        <tr class="text-center">
                            <th>Cantidad</th>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th>UM</th>
                            <th>PU</th>
                            <th style="display: none">IVA (15%)</th>
                            <th>Descuento</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody id="clonParent">
                        {{-- <tr class="clonElement">
                            <td><input type="number" class="form-control form-control-sm" disabled placeholder="Cantidad"></td>
                            <td><input type="text" class="form-control form-control-sm" disabled placeholder="Código"></td>
                            <td><input type="text" class="form-control form-control-sm" disabled placeholder="Descripción"></td>
                            <td><input type="text" class="form-control form-control-sm" disabled placeholder="UM"></td>
                            <td><input type="number" class="form-control form-control-sm" disabled placeholder="Precio Unitario"
                                    step="0.01"></td>
                            <td><input type="number" class="form-control form-control-sm" disabled placeholder="IVA" step="0.01"></td>
                            <td><input type="number" class="form-control form-control-sm" disabled placeholder="Descuento" step="0.01">
                            </td>
                            <td><input type="number" class="form-control form-control-sm" disabled placeholder="Total" step="0.01"></td>
                        </tr> --}}
                    </tbody>
                </table>
            </div>

            <!-- Totales -->
            <div class="row mt-3 text-end">
                <div class="col"></div>
                    <div class="col-auto ms-0">
                        <!-- <label for="subtotal" class="form-label">Subtotal</label>
                        <input type="number" id="subtotal" class="form-control" placeholder="Subtotal" step="0.01"> -->
                        <!-- <input type="number" id="iva" class="form-control" placeholder="IVA" step="0.01">
                        <input type="number" id="totalFinal" class="form-control" placeholder="Total Final" step="0.01"> -->
                        <table>
                            <tr>
                                <th><label for="subtotal" class="form-label form-label-sm text-end">Subtotal </label></th>
                                <th></th>
                                <th></th>
                                <th colspan="2">
                                    <input type="number" disabled id="subtotal" class="form-control form-control-sm text-end" placeholder="0" step="0.01">
                                </th>
                            </tr>
                            <tr>
                                <th><label for="iva" class="form-label form-label-sm">IVA </label></th>
                                <th></th>
                                <th></th>
                                <th colspan="3">
                                    <input type="number" disabled id="iva" class="form-control form-control-sm text-end" placeholder="0" step="0.01">
                                </th>
                            </tr>
                            <tr>
                                <th><label for="descuento" class="form-label">Descuento</label></th>
                                <th></th>
                                <th></th>
                                <th colspan="2" class="left"> <input type="number" disabled id="descuento" class="form-control form-control-sm text-end" placeholder="0" step="0.01"></th>
                            </tr>
                            <tr>
                                <th><label for="Total" class="form-label form-label-sm">Total </label></th>
                                <th></th>
                                <th></th>
                                <th colspan="2">
                                    <input type="number" disabled id="Total" class="form-control form-control-sm text-end" placeholder="0" step="0.01">
                                </th>
                            </tr>
                        </table>
                    </div>
                </div>


            <!-- Botón Guardar -->
            <div class="col mt-3">
                <button id="btnGuardarProforma" class="btn btn-dark">
                   <i class="align-middle me-1" data-feather="save"></i>
                    Crear Orden de Compra</button>
            </div>
        </div>
    </div>
    </div>
</div>
</div>

<script>
    const api_productos = "{{ route('obtenerProductos') }}";
    const api_listas = "{{ route('obtenerListas') }}";
    const api_departamentos = "{{ route('obtenerDepartamentos') }}";
    const api_municipios = "{{ route('obtenerMunicipios') }}";
    const api_guardar = "{{ route('guardarOrdenCompra') }}";
    const api_get_clientes = "{{ route('obtenerClientes') }}";

    function openPDF(id_orden) {
         let api_pdf = `{{ route('proformas.generarPDF', ':id_orden') }}`;
        api_pdf = api_pdf.replace(':id_orden', id_orden);
        let params = `scrollbars=no,resizable=no,status=no,location=no,toolbar=no,menubar=no,width=0,height=0,left=-500,top=-500`;
        var newWindow = open(api_pdf, 'PDF', params);
        setTimeout(function () {
            newWindow.close();
            location.reload();
        }, 3000);
    }
</script>
<script type="module" src="{{asset("/js/custom/orden_compra.js")}}"></script>
</x-app-layout>
