<?php
session_start();
require_once "database.php";

header('Content-Type: application/json');

if (isset($_GET['action']) && $_GET['action'] == 'consumo') {
    $producto_id = intval($_POST['producto_id']);
    $cantidad = intval($_POST['cantidad']);
    $responsable = htmlspecialchars($_POST['responsable'], ENT_QUOTES, 'UTF-8');
    $observaciones = htmlspecialchars($_POST['observaciones'], ENT_QUOTES, 'UTF-8');
    $fecha = $_POST['fecha'];

    if (empty($producto_id) || empty($cantidad) || empty($responsable) || empty($fecha)) {
        echo json_encode(["status" => "error", "message" => "Faltan campos obligatorios."]);
        exit();
    }

    $db = Database::conectar();

    // Verificar existencias
    $stmt = $db->prepare("SELECT stock_actual, nombre FROM productos WHERE id = ?");
    $stmt->execute([$producto_id]);
    $prod = $stmt->fetch();

    if (!$prod) {
        echo json_encode(["status" => "error", "message" => "El producto seleccionado no existe."]);
        exit();
    }

    if ($prod['stock_actual'] < $cantidad) {
        echo json_encode(["status" => "error", "message" => "Transacción rechazada: Stock insuficiente. Solo quedan {$prod['stock_actual']} unidades de {$prod['nombre']}."]);
        exit();
    }

    // Insertar el consumo (El TRIGGER de la base de datos restará el stock automáticamente)
    $sql = "INSERT INTO consumo (producto_id, cantidad, fecha, responsable, observaciones, usuario_id) VALUES (?, ?, ?, ?, ?, ?)";
    $stmtIns = $db->prepare($sql);
    $res = $stmtIns->execute([$producto_id, $cantidad, $fecha, $responsable, $observaciones, $_SESSION['usuario_pas']['id']]);

    if ($res) {
        // Registrar en bitácora de auditoría
        $bit = $db->prepare("INSERT INTO bitacora (usuario, accion, ip, navegador) VALUES (?, ?, ?, ?)");
        $bit->execute([$_SESSION['usuario_pas']['username'], "Consumo registrado: $cantidad unidades de " . $prod['nombre'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);
        
        echo json_encode(["status" => "success", "message" => "Consumo procesado y descontado correctamente de la bodega."]);
    } else {
        echo json_encode(["status" => "error", "message" => "No se pudo registrar el movimiento en el sistema."]);
    }
    exit();
}