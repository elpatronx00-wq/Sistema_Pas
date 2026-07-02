<?php
session_start();
require_once "database.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = filter_input(INPUT_POST, 'username', FILTER_DEFAULT);
    $password = filter_input(INPUT_POST, 'password', FILTER_DEFAULT);

    if (empty($user) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Por favor, llene todos los campos."]);
        exit();
    }

    $db = Database::conectar();
    // Buscamos al usuario por su username
    $stmt = $db->prepare("SELECT u.*, r.nombre as rol_nombre FROM usuarios u INNER JOIN roles r ON u.rol_id = r.id WHERE u.username = ? AND u.estado = 1");
    $stmt->execute([$user]);
    $usuario = $stmt->fetch();

    // COMPARACIÓN DIRECTA EN TEXTO PLANO (Sin password_verify)
    if ($usuario && $password === $usuario['password']) {
        $_SESSION['usuario_pas'] = [
            'id' => $usuario['id'],
            'username' => $usuario['username'],
            'nombre' => $usuario['nombre'],
            'rol' => $usuario['rol_nombre'],
            'foto' => $usuario['foto']
        ];
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Usuario o contraseña incorrectos."]);
    }
    exit();
}