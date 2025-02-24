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
            font-size: 12px;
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
            font-size: 10px;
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
        <div>
            <!-- Header -->
            <div class="header">
                <img src="{{asset("/img/ibl.jpg")}}" alt="Logo Left" class="logo-left">
                <img src="{{asset("/img/vikingo.png")}}" width="80" alt="Logo Right" class="logo-right">
                <h2>IMPORTACIONES BLANDÓN L</h2>
                <h2>KARLA GENOVEVA BLANDÓN MATAMOROS</h2>
                <p>RUC: 0011111940019X</p>
                <p>Importador Mayorista de Productos y Accesorios Ferreteros</p>
                <p>Tel: 2223-9124 | 2268-5580 | Cel: 8537-6345</p>
                <p>De los semaforos de la Ceibita, 3c al Norte, mano izquierda</p>
                <p>Barrio Cuba, Managua</p>
                <h3>ORDEN DE COMPRA</h3>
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
                    {{-- <p><span>Datos adicionales:</span> {{ $ordenes[0]->datos_adicionales }}</p> --}}
                    <p><span>Dirección:</span> {{ $ordenes[0]->direccion }}</p>
                </div>
            </div>
        </div>
        <!-- Product Table -->
        <table id="productos" class="products">
            <thead>
                <tr>
                    <th>N°</th>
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
    <script src="{{asset("/js/jspdf.plugin.autotable.min.js")}}"></script>
    <script>
        (function () {
            const { jsPDF } = window.jspdf;
            const content = document.getElementById('content');
            let orden = document.getElementById('orden').innerText;
            let fecha = document.getElementById('fecha').innerText;
            let filename = `Orden_de_Compra_${orden}_${fecha}.pdf`;

            setTimeout(() => {
                html2canvas(content, {
                    allowTaint: true,
                    useCORS: true,
                    scale: 2,
                    scrollX: 0,
                    scrollY: 0,
                    width: content.scrollWidth,
                    height: content.scrollHeight,
                    onrendered: function (canvas) {
                        const imgData = canvas.toDataURL("image/png");
                        const imgWidth = 216; // Ancho Legal en mm
                        const pageHeight = 356; // Alto Legal en mm
                        const marginBottom = 10; // Margen inferior antes del salto de página
                        const adjustedPageHeight = pageHeight - marginBottom; // Ajustamos altura usable
                        const imgHeight = (canvas.height * imgWidth) / canvas.width; // Escalar la imagen proporcionalmente
                        let heightLeft = imgHeight;
                        let position = 0;

                        const doc = new jsPDF("p", "mm", [216, 356]); // PDF en tamaño Legal

                        // Agregar la primera imagen
                        doc.addImage(imgData, "PNG", 10, position + 10, imgWidth - 20, imgHeight);
                        heightLeft -= adjustedPageHeight;

                        // Si el contenido es mayor al tamaño de una página, agregar más páginas
                        while (heightLeft > 0) {
                            position -= adjustedPageHeight;
                            doc.addPage();
                            doc.addImage(imgData, "PNG", 10, position + 10, imgWidth - 20, imgHeight);
                            heightLeft -= adjustedPageHeight;
                        }

                        doc.save(filename);
                    }
                });
            },800);
        })();


    </script>
</body>

</html>
