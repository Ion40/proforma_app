<?php

require_once 'app/controllers/ProformaController.php';

use App\Controllers\ProformaController;

// Verificar si se enviaron datos por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre_cliente' => $_POST['nombre_cliente'],
        'fecha' => $_POST['fecha'],
        'productos' => $_POST['productos']
    ];

    // Crear instancia del controlador
    $controller = new ProformaController();
    $controller->guardarProforma($data);
}
