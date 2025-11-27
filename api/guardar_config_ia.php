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

try {
    $db = new Database();
    $conn = $db->conectar();

    $nombre_asistente = $_POST['nombre_asistente'] ?? 'Asistente Virtual';
    $idioma = $_POST['idioma'] ?? 'es';
    $temperatura = floatval($_POST['temperatura'] ?? 0.7);
    $max_tokens = intval($_POST['max_tokens'] ?? 150);
    $prompt_sistema = $_POST['prompt_sistema'] ?? '';
    $activo = isset($_POST['activo']) ? 1 : 0;

    // Desactivar configuraciones anteriores
    $stmt = $conn->prepare("UPDATE configuracion_ia SET activo = 0");
    $stmt->execute();

    // Insertar nueva configuración
    $stmt = $conn->prepare("
        INSERT INTO configuracion_ia 
        (nombre_asistente, prompt_sistema, temperatura, max_tokens, idioma, activo) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $nombre_asistente,
        $prompt_sistema,
        $temperatura,
        $max_tokens,
        $idioma,
        $activo
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Configuración guardada exitosamente',
        'config_id' => $conn->lastInsertId()
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al guardar configuración: ' . $e->getMessage()
    ]);
}
?>