<?php
require_once '../config/conexion.php';
session_start();

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->conectar();

    // Verificar conexión a BD
    $db_status = $conn ? 'conectada' : 'desconectada';

    // Verificar configuración IA
    $stmt = $conn->query("SELECT COUNT(*) as total FROM configuracion_ia WHERE activo = 1");
    $ia_activa = $stmt->fetch(PDO::FETCH_ASSOC)['total'] > 0;

    // Estado del usuario (simulado)
    $estado_usuario = isset($_SESSION['estado']) ? $_SESSION['estado'] : 'disponible';

    echo json_encode([
        'success' => true,
        'estado' => $estado_usuario,
        'sistema' => [
            'base_datos' => $db_status,
            'ia_activa' => $ia_activa,
            'webrtc_disponible' => true
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>