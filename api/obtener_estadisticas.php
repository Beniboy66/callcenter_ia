<?php
require_once '../config/conexion.php';
session_start();

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->conectar();

    // Llamadas activas
    $stmt = $conn->query("SELECT COUNT(*) as total FROM llamadas WHERE estado = 'en_curso'");
    $llamadas_activas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Llamadas atendidas por IA hoy
    $stmt = $conn->query("
        SELECT COUNT(*) as total 
        FROM llamadas 
        WHERE agente_id IS NULL 
        AND DATE(fecha_inicio) = CURDATE()
    ");
    $ia_respondidas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Tiempo promedio
    $stmt = $conn->query("
        SELECT AVG(duracion) as promedio 
        FROM llamadas 
        WHERE estado = 'finalizada' 
        AND DATE(fecha_inicio) = CURDATE()
    ");
    $tiempo_promedio = $stmt->fetch(PDO::FETCH_ASSOC)['promedio'] ?? 0;

    // Satisfacción (simulado - requeriría encuestas)
    $satisfaccion = 92;

    echo json_encode([
        'success' => true,
        'estadisticas' => [
            'llamadas_activas' => $llamadas_activas,
            'ia_respondidas' => $ia_respondidas,
            'tiempo_promedio' => gmdate("i:s", $tiempo_promedio),
            'satisfaccion' => $satisfaccion
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
    ]);
}
?>