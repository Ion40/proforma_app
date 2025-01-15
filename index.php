<?php
//incluir el archivo de configuracion
require_once 'app/controllers/ProformaController.php';

use App\Controllers\ProformaController;

//instanciar la clase ProformaController
$proformaController = new ProformaController();

//Llamar al metodo para mostrar el formulario
$proformaController->mostrarFormulario();