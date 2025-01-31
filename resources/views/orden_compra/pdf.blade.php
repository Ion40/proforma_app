<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orden de Compra</title>
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: white;
        }

        .container {
            width: 21cm;
            max-width: 100%;
            margin: 0 auto;
            padding: 20px;
            position: relative;
        }

        .header {
            position: relative;
            text-align: center;
            margin-bottom: 20px;
        }

        .header img.logo-left,
        .header img.logo-right {
            position: absolute;
            top: 0;
            width: 80px;
            height: auto;
        }

        .header img.logo-left {
            left: 0;
        }

        .header img.logo-right {
            right: 0;
        }

        .header h2 {
            font-size: 18px;
            margin: 8px;
        }

        .header p {
            font-size: 12px;
            margin: 0;
        }

        .info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 20px;
        }

        .section {
            flex: 1;
        }

        .section p {
            margin: 5px 0;
            font-size: 14px;
        }

        .section span {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f4f4f4;
            font-size: 14px;
        }

        table td {
            font-size: 13px;
        }

       .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 0;
        }

        .totals {
            margin-left: auto;
        }

        .totals-table {
            border-collapse: collapse;
            width: auto;
        }

        .totals-table th, .totals-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: right;
        }

        .totals-table th {
            background-color: #f8f8f8;
        }

        /* Print-specific styles */
        @media print {
            body {
                background:#F7F7F7;
                margin: 0;
            }

            .info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 20px;
        }

        .section {
            flex: 1;
        }

        .section p {
            margin: 5px 0;
            font-size: 14px;
        }

        .section span {
            font-weight: bold;
        }

            .container {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 0;
            }

            table th,
            table td {
                font-size: 12px;
                padding: 5px;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body id="content">
    <div class="container">
        <!-- Header -->
        <div class="header">
            <img src="{{asset("/img/ibl.jpg")}}" alt="Logo Left" class="logo-left">
            <img src="{{asset("/img/vikingo.png")}}" width="80" alt="Logo Right" class="logo-right">
            <h2>IMPORTACIONES BLANDÓN L</h2>
            <h2>KARLA GENOVEVA BLANDÓN MATAMOROS</h2>
            <p>RUC: 0011211940019X</p>
            <p>Importador Mayorista de Productos y Accesorios Ferreteros</p>
            <p>Tel: 2223-9124 | 2268-5580 | Cel: 8537-6345</p>
            <p>De los semaforos de la Ceibita, 3c al Norte, mano izquierda</p>
            <p>Barrio Cuba, Managua</p>
            <h3>ORDEN DE COMPRA</h2>
        </div>

        <!-- Order Information -->
        <div class="info">
            <div class="section">
                <p id="fecha"><span>Fecha:</span> {{ date('d-m-Y', strtotime($ordenes[0]->fecha_orden)) }}</p>
                <p><span>Código cliente:</span> {{ $ordenes[0]->codigo }}</p>
                @if ($ordenes[0]->id_vendedor == 0)
                    <p><span>Vendedor:</span> {{ $ordenes[0]->user_venta}}</p>
                @else
                    <p><span>Vendedor:</span> {{ $ordenes[0]->vendedor_nombre }}</p>
                @endif
                <p><span>Departamento:</span> {{ $ordenes[0]->departamento }}</p>
                <p><span>Tipo/Venta:</span> {{ $ordenes[0]->tipo_venta }}</p>
            </div>

            <!-- Customer Info -->
            <div class="section">
                <p id="orden"><span>Orden n°:</span> {{ 'OC_' . $ordenes[0]->id_vendedor . '_' . $ordenes[0]->id_orden }}</p>
                <p><span>Nombre Comercial:</span> {{ $ordenes[0]->nombre_comercial }}</p>
                <p><span>Dueño:</span> {{ $ordenes[0]->dueno }}</p>
                <p><span>Municipio:</span> {{ $ordenes[0]->municipio_nombre }}</p>
                <p><span>Datos adicionales:</span> {{ $ordenes[0]->datos_adicionales }}</p>
            </div>
        </div>

        <!-- Product Table -->
        <table class="products">
            <thead>
                <tr>
                    <th></th>
                    <th>Cantidad</th>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>UM</th>
                    <th>PU</th>
                    <th>IVA</th>
                    <th>Descuento</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detalles as $detalle)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>{{ $detalle->cod_item }}</td>
                        <td>{{ $detalle->descripcion }}</td>
                        <td>{{ $detalle->um }}</td>
                        <td>{{ $detalle->precio_unitario }}</td>
                        <td>{{ $detalle->iva }}</td>
                        <td>{{ $detalle->descuento }}</td>
                        <td>{{ $detalle->total }}</td>
                    </tr>
                @endforeach
                <!-- Más filas según los productos -->
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">

                <tbody>
                    <tr>
                        <td>Subtotal</td>
                        <td>
                        @php
//suma de todos los subtotales
$subtotal = 0;
foreach ($detalles as $detalle) {
    $subtotal += $detalle->total;
}
echo number_format($subtotal, 2);
                        @endphp</td>
                    </tr>
                    <tr>
                        <td>Descuento</td>
                        <td>
                        @php
//suma de todos los descuentos
$descuento = 0;
foreach ($detalles as $detalle) {
    $descuento += $detalle->descuento;
}
echo number_format($descuento, 2);
                        @endphp
                        </td>
                    </tr>
                    <tr>
                        <td>IVA</td>
                        <td>
                        @php
//suma de todos los ivas
$iva = 0;
foreach ($detalles as $detalle) {
    $iva += $detalle->iva;
}
echo number_format($iva, 2);
                        @endphp
                        </td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td>
                        @php
//suma de todos los totales
$subtotal = 0;
$iva = 0;
$descuento = 0;
$total = 0;
foreach ($detalles as $detalle) {
    $subtotal += $detalle->total;
    $iva += $detalle->iva;
    $descuento += $detalle->descuento;
}
$total = $subtotal + $iva - $descuento;
echo number_format($total, 2);
                        @endphp
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <script src="{{asset("/js/html2canvas.min.js")}}"></script>
    <script src="{{asset("/js/jspdf.min.js")}}"></script>
    <script>
        (function () {
            const { jsPDF } = window.jspdf;
            const content = document.getElementById('content');
            let orden = document.getElementById('orden').innerText;
            let fecha = document.getElementById('fecha').innerText;
            let filename = `Orden_de_Compra_${orden}_${fecha}.pdf`;

                html2canvas(content, {
                    allowTaint: true, // Permite capturar elementos tainted
                    useCORS: true,    // Permite el uso de recursos externos (CORS)
                    scale: 2,         // Escala la imagen (puedes ajustar la escala)
                    logging: true,    // Activa los logs para depuración (opcional)
                    scrollX: 0,       // Evita el desplazamiento horizontal
                    scrollY: 0,       // Evita el desplazamiento vertical
                    width: document.documentElement.scrollWidth,  // Ajusta el ancho de la captura
                    height: document.documentElement.scrollHeight,
                onrendered: function (canvas) { // En lugar de .then(), usa onrendered
                    const doc = new jsPDF();
                    const imgData = canvas.toDataURL('image/png');
                    doc.addImage(imgData, 'PNG', 10, 10, 180, 0);
                    doc.save(filename);
                }
            });
        })();


    </script>
</body>

</html>
