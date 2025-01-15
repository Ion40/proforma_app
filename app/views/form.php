<?php $base_url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orden de Pedido</title>
    <link href="<?= $base_url; ?>/assets/css/app.css" rel="stylesheet">
    <link href="<?= $base_url; ?>/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base_url; ?>/assets/css/datatables.min.css" rel="stylesheet">
    <link href="<?= $base_url; ?>/assets/css/datepicker3.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4 bg-gray">
    <div class="card">
        <h2 class="text-center card-header bg-dark text-white">Orden de Pedido de Cliente</h2>
        <div class="card-body">

            <!-- Encabezado -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <label for="dia" class="form-label ">Fecha Pedido</label>
                    <input type="text" id="date" class="form-control form-control-sm" placeholder="Fecha">
                </div>
                <div class="col-md-5">
                    <label for="mes" class="form-label">Vendedor</label>
                    <input type="text" id="mes" class="form-control form-control-sm" placeholder="Vendedor">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipo/Venta</label>
                    <br>
                    <!-- radio buttons -->
                    <div class="form-check form-check-inline">
                        <input class="form-check-input rbtn-orange" type="radio" name="tipoVenta" id="contado" value="contado">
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
                <div class="col-md-3">
                    <label for="cod" class="form-label">Código</label>
                    <input type="text" id="cod" class="form-control form-control-sm" placeholder="Código">
                </div>
                <div class="col-md-3">
                    <label for="numero" class="form-label">Tel: Cliente</label>
                    <input type="text" id="numero" class="form-control form-control-sm" placeholder="Número">
                </div>
             </div>

            <!-- Información del cliente -->
            <div class="row mt-2">
                <div class="col-md-5">
                    <label for="nombreComercial" class="form-label">Nombre Comercial</label>
                    <input type="text" id="nombreComercial" class="form-control form-control-sm" placeholder="Nombre Comercial">
                </div>
                <div class="col-md-4">
                    <label for="dueno" class="form-label">Dueño</label>
                    <input type="text" id="dueno" class="form-control form-control-sm" placeholder="Dueño">
                </div>
                <div class="col-md-3">
                    <label for="municipio" class="form-label">Municipio</label>
                    <select name="" class="form-select form-control-select-sm" id="">
                        <option value="" disabled selected>Seleccionar</option>
                        <option value="1">Municipio 1</option>
                        <option value="2">Municipio 2</option>
                        <option value="3">Municipio 3</option>
                        <option value="4">Municipio 4</option>
                    </select>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <label for="direccion" class="form-label">Dirección</label>
                    <textarea name="" class="form-control form-control-sm" id=""></textarea>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-6">
                    <label for="sector" class="form-label">Sector 1:</label>
                    <input type="text" id="sector" class="form-control form-control-sm" placeholder="Sector">
                </div>
                <div class="col-md-6">
                    <label for="sector" class="form-label">Sector 2:</label>
                    <input type="text" id="sector" class="form-control form-control-sm" placeholder="Sector">
                </div>
            </div>
        </div>
        </div>
    <div class="card mt-4">
        <div class="card-body">
            <div class="row mt-2">
                <div class="col-md-6">
                    <label for="municipio" class="form-label">Productos</label>
                    <select name="" class="form-select form-control-sm" id="">
                        <option value="" disabled selected>Seleccionar</option>
                        <option value="1">Producto 1</option>
                        <option value="2">Producto 2</option>
                        <option value="3">Producto 3</option>
                        <option value="4">Producto 4</option>
                    </select>
                </div>
                <div class="col-md-3 mt-4">
                    <button id="btnInertProd" class="btn btn-dark">Insertar</button>
                    <button id="btnInertRow" class="btn btn-dark">Insertar Fila Vacía</button> 
                </div>
            </div>

            <!-- Tabla de productos -->
            <div class="table-responsive mt-4">
                <table class="table table-bordered">
                    <thead>
                    <tr class="text-center">
                        <th>Cantidad</th>
                        <th>Código</th>
                        <th>Descripción</th>
                        <th>UM</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody id="clonParent">
                    <tr class="clonElement">
                        <td><input type="number" class="form-control form-control-sm" placeholder="Cantidad"></td>
                        <td><input type="text" class="form-control form-control-sm" disabled placeholder="Código"></td>
                        <td><input type="text" class="form-control form-control-sm" disabled placeholder="Descripción"></td>
                        <td><input type="text" class="form-control form-control-sm" disabled placeholder="UM"></td>
                        <td><input type="number" class="form-control form-control-sm" disabled placeholder="Precio Unitario" step="0.01"></td>
                        <td><input type="number" class="form-control form-control-sm" disabled placeholder="Total" step="0.01"></td>
                    </tr>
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
                                <th><label for="subtotal" class="form-label">Descuento</label></th>
                                <th></th>
                                <th></th>
                                <th colspan="2" class="left"> <input type="number" disabled id="descuento" class="form-control form-control-sm" placeholder="Descuento" step="0.01"></th>
                            </tr>    
                            <tr>
                                <th><label for="subtotal" class="form-label form-label-sm">Subtotal </label></th>   
                                <th></th>
                                <th></th>
                                <th colspan="2"> 
                                    <input type="number" disabled id="subtotal" class="form-control form-control-sm" placeholder="Subtotal" step="0.01">
                                </th>
                            </tr>
                            <tr>
                                <th><label for="subtotal" class="form-label form-label-sm">IVA </label></th>   
                                <th></th>
                                <th></th>
                                <th colspan="3"> 
                                    <input type="number" disabled id="subtotal" class="form-control form-control-sm" placeholder="Subtotal" step="0.01">
                                </th>
                            </tr>
                            <tr>
                                <th><label for="subtotal" class="form-label form-label-sm">Total </label></th>   
                                <th></th>
                                <th></th>
                                <th colspan="2"> 
                                    <input type="number" disabled id="subtotal" class="form-control form-control-sm" placeholder="Subtotal" step="0.01">
                                </th>
                            </tr>
                        </table>
                    </div>
                </div>
                

            <!-- Botón Guardar -->
            <div class="col mt-3">
                <button id="btnGuardarProforma" class="btn btn-dark">Crear Orden de Pedido</button>
            </div>
        </div>
    </div>    
    </div>
</div>


<script src="<?= $base_url; ?>/assets/js/jquery-3.7.1.min.js"></script>
<script src="<?= $base_url; ?>/assets/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base_url; ?>/assets/js/datatables.min.js"></script>
<script src="<?= $base_url; ?>/assets/js/bootstrap-datepicker.js"></script>
<script src="<?= $base_url; ?>/assets/js/proforma.js"></script>
<script>
    $(document).ready(function() {
        $('#date').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });
    });
</script>
</body>
</html>
