<?php
require_once __DIR__ . "database.php";

class Producto {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerTodos() {
        $sql = "SELECT p.*, c.nombre as categoria, pr.nombre as proveedor 
                FROM productos p 
                INNER JOIN categorias c ON p.categoria_id = c.id
                INNER JOIN proveedores pr ON p.proveedor_id = pr.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function registrar($data) {
        $sql = "INSERT INTO productos (codigo, nombre, categoria_id, unidad_medida, stock_actual, stock_minimo, precio_compra, fecha_ingreso, fecha_vencimiento, proveedor_id, ubicacion, observacion, imagen) 
                VALUES (:codigo, :nombre, :categoria_id, :unidad_medida, :stock_actual, :stock_minimo, :precio_compra, :fecha_ingreso, :fecha_vencimiento, :proveedor_id, :ubicacion, :observacion, :imagen)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function actualizarStockFisico($id, $cantidad) {
        $sql = "UPDATE productos SET stock_actual = :cantidad WHERE id = :id";
        return $this->db->prepare($sql)->execute(['cantidad' => $cantidad, 'id' => $id]);
    }
}