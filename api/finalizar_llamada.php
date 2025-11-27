<?php
require_once '../config/conexion.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['llamada_activa_id'])) {
    echo json_encode(['success' => false, 'message' => 'No hay llamada activa']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

try {
    $db = new Database();
    $conn = $db->conectar();

    $llamada_id = $_SESSION['llamada_activa_id'];
    $duracion = intval($input['duracion'] ?? 0);

    $stmt = $conn->prepare("
        UPDATE llamadas 
        SET fecha_fin = NOW(), 
            duracion = ?, 
            estado = 'finalizada' 
        WHERE id = ?
    ");

    $stmt->execute([$duracion, $llamada_id]);

    // Limpiar sesión
    unset($_SESSION['llamada_activa_id']);

    echo json_encode([
        'success' => true,
        'message' => 'Llamada finalizada correctamente'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al finalizar llamada: ' . $e->getMessage()
    ]);
}
?>