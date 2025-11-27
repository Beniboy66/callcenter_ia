<?php
require_once '../config/conexion.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['numero_llamante'])) {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit();
}

try {
    $db = new Database();
    $conn = $db->conectar();

    $numero_llamante = $input['numero_llamante'];
    $numero_llamado = $input['numero_llamado'] ?? '';
    $tipo = $input['tipo'] ?? 'saliente';
    $cola = $input['cola'] ?? 'Soporte Técnico';

    $stmt = $conn->prepare("
        INSERT INTO llamadas 
        (numero_llamante, numero_llamado, fecha_inicio, estado, tipo, cola, agente_id) 
        VALUES (?, ?, NOW(), 'en_curso', ?, ?, ?)
    ");

    $stmt->execute([
        $numero_llamante,
        $numero_llamado,
        $tipo,
        $cola,
        $_SESSION['usuario_id']
    ]);

    $llamada_id = $conn->lastInsertId();

    // Guardar ID de llamada en sesión
    $_SESSION['llamada_activa_id'] = $llamada_id;

    echo json_encode([
        'success' => true,
        'message' => 'Llamada iniciada correctamente',
        'llamada_id' => $llamada_id
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al iniciar llamada: ' . $e->getMessage()
    ]);
}
?>