<?php
require_once '../config/conexion.php';
session_start();

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
    exit();
}

try {
    $db = new Database();
    $conn = $db->conectar();

    $llamada_id = intval($_GET['id']);

    // Obtener información de la llamada
    $stmt = $conn->prepare("
        SELECT l.*, u.nombre as agente_nombre 
        FROM llamadas l 
        LEFT JOIN usuarios u ON l.agente_id = u.id 
        WHERE l.id = ?
    ");
    $stmt->execute([$llamada_id]);
    $llamada = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$llamada) {
        throw new Exception('Llamada no encontrada');
    }

    // Obtener conversaciones
    $stmt = $conn->prepare("
        SELECT * FROM conversaciones_ia 
        WHERE llamada_id = ? 
        ORDER BY timestamp ASC
    ");
    $stmt->execute([$llamada_id]);
    $conversaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'llamada' => $llamada,
        'conversaciones' => $conversaciones
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>