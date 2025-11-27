<?php
require_once '../config/conexion.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

if (!isset($_SESSION['llamada_activa_id'])) {
    echo json_encode(['success' => false, 'message' => 'No hay llamada activa']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['tipo']) || !isset($input['mensaje'])) {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit();
}

try {
    $db = new Database();
    $conn = $db->conectar();

    $llamada_id = $_SESSION['llamada_activa_id'];
    $tipo = $input['tipo']; // 'humano' o 'ia'
    $mensaje = $input['mensaje'];
    $timestamp = $input['timestamp'] ?? date('Y-m-d H:i:s');

    $stmt = $conn->prepare("
        INSERT INTO conversaciones_ia 
        (llamada_id, timestamp, tipo, mensaje) 
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        $llamada_id,
        $timestamp,
        $tipo,
        $mensaje
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Mensaje guardado',
        'id' => $conn->lastInsertId()
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al guardar mensaje: ' . $e->getMessage()
    ]);
}
?>