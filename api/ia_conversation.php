<?php
require_once '../config/conexion.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

// Leer datos JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['mensaje'])) {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit();
}

try {
    $db = new Database();
    $conn = $db->conectar();

    // Obtener configuración activa de IA
    $stmt = $conn->prepare("SELECT * FROM configuracion_ia WHERE activo = 1 LIMIT 1");
    $stmt->execute();
    $config = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$config) {
        throw new Exception('No hay configuración de IA activa');
    }

    // Preparar mensajes para la API de IA
    $mensajes = [
        [
            'role' => 'system',
            'content' => $config['prompt_sistema']
        ]
    ];

    // Agregar historial de conversación
    if (isset($input['conversacion']) && is_array($input['conversacion'])) {
        foreach ($input['conversacion'] as $msg) {
            $mensajes[] = [
                'role' => $msg['role'],
                'content' => $msg['content']
            ];
        }
    }

    // Agregar mensaje actual
    $mensajes[] = [
        'role' => 'user',
        'content' => $input['mensaje']
    ];

    // Aquí debes integrar con tu API de IA preferida
    // Ejemplo con OpenAI (requiere clave API)
    
    $respuestaIA = obtenerRespuestaOpenAI($mensajes, $config);
    
    // Si no tienes API de OpenAI, usar respuesta simulada
    if (!$respuestaIA) {
        $respuestaIA = generarRespuestaSimulada($input['mensaje']);
    }

    echo json_encode([
        'success' => true,
        'respuesta' => $respuestaIA,
        'timestamp' => date('Y-m-d H:i:s')
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Obtener respuesta de OpenAI API
 */
function obtenerRespuestaOpenAI($mensajes, $config) {
    // IMPORTANTE: Configurar tu API Key de OpenAI
    $apiKey = getenv('OPENAI_API_KEY'); // O configurar en un archivo .env
    
    if (!$apiKey) {
        return null; // No hay API key configurada
    }

    $data = [
        'model' => 'gpt-4-turbo-preview',
        'messages' => $mensajes,
        'temperature' => floatval($config['temperatura']),
        'max_tokens' => intval($config['max_tokens'])
    ];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $result = json_decode($response, true);
        return $result['choices'][0]['message']['content'] ?? null;
    }

    return null;
}

/**
 * Generar respuesta simulada (para pruebas sin API)
 */
function generarRespuestaSimulada($mensaje) {
    $mensaje_lower = strtolower($mensaje);
    
    // Respuestas predefinidas según palabras clave
    $respuestas = [
        'hola' => 'Hola, ¿en qué puedo ayudarte hoy?',
        'problema' => 'Entiendo que tienes un problema. ¿Podrías darme más detalles para poder ayudarte mejor?',
        'internet' => 'Para problemas de internet, primero verifica que tu router esté encendido y las conexiones estén bien conectadas.',
        'servicio' => 'Estoy aquí para ayudarte con cualquier consulta sobre nuestros servicios.',
        'gracias' => 'De nada, es un placer ayudarte. ¿Hay algo más en lo que pueda asistirte?',
        'adiós' => 'Gracias por contactarnos. Que tengas un excelente día.',
    ];

    foreach ($respuestas as $palabra => $respuesta) {
        if (strpos($mensaje_lower, $palabra) !== false) {
            return $respuesta;
        }
    }

    return 'Entiendo tu consulta. Permíteme ayudarte con eso. ¿Podrías proporcionarme más información?';
}
?>