<?php

namespace App\Models;

require_once __DIR__ . '/../../core/Database.php';
use PDO;

class Proforma {
    private $db;

    public function __construct() {
        $this->db = (new \Database())->getConnection();
    }

    public function guardar($data) {
        $sql = "INSERT INTO proformas (nombre_cliente, fecha, productos) VALUES (:nombre_cliente, :fecha, :productos)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre_cliente', $data['nombre_cliente']);
        $stmt->bindParam(':fecha', $data['fecha']);
        $stmt->bindParam(':productos', json_encode($data['productos']));
        $stmt->execute();
    }
}