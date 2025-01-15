<?php
namespace App\Controllers;

require_once __DIR__ . '/../models/Proforma.php';
use App\Models\Proforma;

class ProformaController {
    public function mostrarFormulario() {
        //cargar la vista del formulario
        require_once __DIR__ . '/../views/form.php';
    }

    public function guardarProforma($data) {
        // Crear instancia del modelo
        $proforma = new Proforma();

        // Guardar los datos en la base de datos
        $proforma->guardar($data);

        // Redirigir o mostrar un mensaje de éxito
        echo "Proforma guardada correctamente.";
    }
}