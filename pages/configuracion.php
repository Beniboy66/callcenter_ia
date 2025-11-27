<?php
require_once '../config/conexion.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$db = new Database();
$conn = $db->conectar();

// Obtener configuración actual
$stmt = $conn->prepare("SELECT * FROM configuracion_ia WHERE activo = 1 LIMIT 1");
$stmt->execute();
$config = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración IA - CallCenter</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <h2><i class="fas fa-phone-volume"></i> CallCenter</h2>
            <p>Sistema de IA Parlantes</p>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php">
                    <i class="fas fa-home"></i>
                    <span>Inicio</span>
                </a>
            </li>
            <li>
                <a href="llamada_activa.php">
                    <i class="fas fa-phone-alt"></i>
                    <span>Llamada Activa</span>
                </a>
            </li>
            <li>
                <a href="historial.php">
                    <i class="fas fa-history"></i>
                    <span>Historial</span>
                </a>
            </li>
            <li>
                <a href="configuracion.php" class="active">
                    <i class="fas fa-robot"></i>
                    <span>Config. IA</span>
                </a>
            </li>
            <li>
                <a href="estadisticas.php">
                    <i class="fas fa-chart-line"></i>
                    <span>Estadísticas</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Header -->
    <header class="main-header">
        <div class="header-status">
            <h1 style="font-size: 24px; font-weight: 600;">
                <i class="fas fa-robot"></i> Configuración de Inteligencia Artificial
            </h1>
        </div>
        
        <div class="header-actions">
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['nombre'], 0, 1)); ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal -->
    <main class="main-container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <!-- Panel Izquierdo - Configuración -->
            <div>
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-cog"></i> Parámetros del Asistente
                        </h2>
                    </div>

                    <form id="form-config-ia">
                        <!-- Nombre del Asistente -->
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">
                                <i class="fas fa-signature"></i> Nombre del Asistente
                            </label>
                            <input 
                                type="text" 
                                name="nombre_asistente" 
                                value="<?php echo $config['nombre_asistente'] ?? 'Asistente Virtual'; ?>"
                                style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;"
                                placeholder="Ej: María IA"
                            >
                            <small style="color: var(--text-light); font-size: 12px;">
                                Este nombre se presentará a los clientes durante las llamadas
                            </small>
                        </div>

                        <!-- Idioma -->
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">
                                <i class="fas fa-language"></i> Idioma Principal
                            </label>
                            <select 
                                name="idioma" 
                                style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;"
                            >
                                <option value="es" <?php echo ($config['idioma'] ?? '') == 'es' ? 'selected' : ''; ?>>Español</option>
                                <option value="en" <?php echo ($config['idioma'] ?? '') == 'en' ? 'selected' : ''; ?>>English</option>
                                <option value="fr" <?php echo ($config['idioma'] ?? '') == 'fr' ? 'selected' : ''; ?>>Français</option>
                                <option value="pt" <?php echo ($config['idioma'] ?? '') == 'pt' ? 'selected' : ''; ?>>Português</option>
                            </select>
                        </div>

                        <!-- Temperatura (Creatividad) -->
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">
                                <i class="fas fa-thermometer-half"></i> Creatividad (Temperatura)
                            </label>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <input 
                                    type="range" 
                                    name="temperatura" 
                                    min="0" 
                                    max="1" 
                                    step="0.1" 
                                    value="<?php echo $config['temperatura'] ?? '0.7'; ?>"
                                    style="flex: 1;"
                                    oninput="document.getElementById('temp-value').textContent = this.value"
                                >
                                <span id="temp-value" style="font-weight: 600; color: var(--primary-color); min-width: 35px;">
                                    <?php echo $config['temperatura'] ?? '0.7'; ?>
                                </span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-top: 5px; font-size: 12px; color: var(--text-light);">
                                <span>Más preciso</span>
                                <span>Más creativo</span>
                            </div>
                        </div>

                        <!-- Tokens Máximos -->
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">
                                <i class="fas fa-text-width"></i> Longitud de Respuesta (Tokens)
                            </label>
                            <input 
                                type="number" 
                                name="max_tokens" 
                                value="<?php echo $config['max_tokens'] ?? '150'; ?>"
                                min="50"
                                max="500"
                                style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;"
                            >
                            <small style="color: var(--text-light); font-size: 12px;">
                                Rango recomendado: 100-200 tokens para respuestas concisas
                            </small>
                        </div>

                        <!-- Prompt del Sistema -->
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-dark);">
                                <i class="fas fa-code"></i> Prompt del Sistema
                            </label>
                            <textarea 
                                name="prompt_sistema" 
                                rows="8"
                                style="width: 100%; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; font-family: 'Courier New', monospace; resize: vertical;"
                                placeholder="Define el comportamiento del asistente..."
                            ><?php echo $config['prompt_sistema'] ?? 'Eres un asistente virtual profesional de un call center. Tu objetivo es ayudar a los clientes de manera amable, eficiente y resolver sus problemas.'; ?></textarea>
                            <small style="color: var(--text-light); font-size: 12px;">
                                Define la personalidad y comportamiento del asistente IA
                            </small>
                        </div>

                        <!-- Estado Activo -->
                        <div style="margin-bottom: 25px; padding: 15px; background-color: var(--bg-light); border-radius: 8px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input 
                                    type="checkbox" 
                                    name="activo" 
                                    <?php echo ($config['activo'] ?? 1) ? 'checked' : ''; ?>
                                    style="width: 20px; height: 20px; cursor: pointer;"
                                >
                                <span style="font-weight: 600;">
                                    <i class="fas fa-power-off"></i> Asistente Activo
                                </span>
                            </label>
                            <small style="color: var(--text-light); font-size: 12px; display: block; margin-top: 5px; margin-left: 30px;">
                                Cuando está desactivado, las llamadas no serán atendidas por IA
                            </small>
                        </div>

                        <!-- Botones de Acción -->
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary" style="flex: 1;">
                                <i class="fas fa-save"></i> Guardar Configuración
                            </button>
                            <button type="button" class="btn" style="background-color: var(--bg-light);">
                                <i class="fas fa-redo"></i> Restablecer
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Historial de Configuraciones -->
                <div class="card" style="margin-top: 20px;">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-history"></i> Historial de Cambios
                        </h2>
                    </div>
                    
                    <div style="max-height: 300px; overflow-y: auto;">
                        <div style="display: flex; justify-content: space-between; padding: 12px; border-bottom: 1px solid var(--border-color);">
                            <div>
                                <strong>Temperatura ajustada a 0.8</strong>
                                <p style="font-size: 12px; color: var(--text-light); margin-top: 3px;">
                                    Por: Admin - 15/11/2024 14:30
                                </p>
                            </div>
                            <button class="btn" style="padding: 5px 12px; font-size: 12px;">
                                <i class="fas fa-undo"></i> Revertir
                            </button>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; padding: 12px; border-bottom: 1px solid var(--border-color);">
                            <div>
                                <strong>Prompt actualizado</strong>
                                <p style="font-size: 12px; color: var(--text-light); margin-top: 3px;">
                                    Por: Admin - 14/11/2024 09:15
                                </p>
                            </div>
                            <button class="btn" style="padding: 5px 12px; font-size: 12px;">
                                <i class="fas fa-undo"></i> Revertir
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Derecho - Pruebas y Métricas -->
            <div>
                <!-- Prueba en Vivo -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-vial"></i> Probar Asistente
                        </h2>
                    </div>

                    <div id="test-chat" style="min-height: 400px; max-height: 400px; overflow-y: auto; padding: 15px; background-color: var(--bg-light); border-radius: 8px; margin-bottom: 15px;">
                        <div style="text-align: center; padding: 40px 20px; color: var(--text-light);">
                            <i class="fas fa-comment-dots" style="font-size: 48px; margin-bottom: 15px;"></i>
                            <p>Escribe un mensaje para probar el asistente</p>
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <input 
                            type="text" 
                            id="test-input" 
                            placeholder="Escribe tu mensaje de prueba..."
                            style="flex: 1; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px;"
                        >
                        <button id="btn-test-send" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>

                <!-- Métricas de Rendimiento -->
                <div class="card" style="margin-top: 20px;">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-chart-bar"></i> Métricas de Rendimiento
                        </h2>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="text-align: center; padding: 20px; background-color: var(--bg-light); border-radius: 8px;">
                            <div style="font-size: 32px; font-weight: bold; color: var(--accent-color);">
                                87%
                            </div>
                            <div style="font-size: 13px; color: var(--text-light); margin-top: 5px;">
                                Precisión de Respuestas
                            </div>
                        </div>

                        <div style="text-align: center; padding: 20px; background-color: var(--bg-light); border-radius: 8px;">
                            <div style="font-size: 32px; font-weight: bold; color: var(--secondary-color);">
                                2.3s
                            </div>
                            <div style="font-size: 13px; color: var(--text-light); margin-top: 5px;">
                                Tiempo de Respuesta
                            </div>
                        </div>

                        <div style="text-align: center; padding: 20px; background-color: var(--bg-light); border-radius: 8px;">
                            <div style="font-size: 32px; font-weight: bold; color: var(--primary-color);">
                                324
                            </div>
                            <div style="font-size: 13px; color: var(--text-light); margin-top: 5px;">
                                Llamadas Atendidas Hoy
                            </div>
                        </div>

                        <div style="text-align: center; padding: 20px; background-color: var(--bg-light); border-radius: 8px;">
                            <div style="font-size: 32px; font-weight: bold; color: #f093fb;">
                                92%
                            </div>
                            <div style="font-size: 13px; color: var(--text-light); margin-top: 5px;">
                                Satisfacción del Cliente
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modelos Disponibles -->
                <div class="card" style="margin-top: 20px;">
                    <div class="card-header">
                        <h2 class="card-title">
                            <i class="fas fa-brain"></i> Modelos de IA Disponibles
                        </h2>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer; transition: all 0.3s;">
                            <input type="radio" name="ia_model" value="gpt4" checked style="margin-right: 12px;">
                            <div style="flex: 1;">
                                <strong>GPT-4 Turbo</strong>
                                <p style="font-size: 12px; color: var(--text-light); margin-top: 3px;">
                                    Modelo avanzado, mejor comprensión contextual
                                </p>
                            </div>
                            <span style="background-color: var(--accent-color); color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px;">
                                Recomendado
                            </span>
                        </label>

                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer;">
                            <input type="radio" name="ia_model" value="claude" style="margin-right: 12px;">
                            <div style="flex: 1;">
                                <strong>Claude 3.5 Sonnet</strong>
                                <p style="font-size: 12px; color: var(--text-light); margin-top: 3px;">
                                    Excelente en conversaciones largas y complejas
                                </p>
                            </div>
                        </label>

                        <label style="display: flex; align-items: center; padding: 15px; border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer;">
                            <input type="radio" name="ia_model" value="gemini" style="margin-right: 12px;">
                            <div style="flex: 1;">
                                <strong>Gemini Pro</strong>
                                <p style="font-size: 12px; color: var(--text-light); margin-top: 3px;">
                                    Rápido y eficiente para consultas simples
                                </p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Guardar configuración
        document.getElementById('form-config-ia').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('../api/guardar_config_ia.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('✅ Configuración guardada exitosamente');
                } else {
                    alert('❌ Error al guardar: ' + result.message);
                }
            } catch (error) {
                alert('❌ Error de conexión');
                console.error(error);
            }
        });

        // Prueba de chat
        document.getElementById('btn-test-send').addEventListener('click', async function() {
            const input = document.getElementById('test-input');
            const message = input.value.trim();
            
            if (!message) return;
            
            const chatContainer = document.getElementById('test-chat');
            
            // Limpiar mensaje inicial
            if (chatContainer.querySelector('.fas.fa-comment-dots')) {
                chatContainer.innerHTML = '';
            }
            
            // Agregar mensaje del usuario
            chatContainer.innerHTML += `
                <div style="margin-bottom: 15px; text-align: right;">
                    <div style="display: inline-block; background-color: var(--primary-color); color: white; padding: 10px 15px; border-radius: 12px; max-width: 70%;">
                        ${message}
                    </div>
                </div>
            `;
            
            input.value = '';
            chatContainer.scrollTop = chatContainer.scrollHeight;
            
            // Simular respuesta de IA
            setTimeout(() => {
                chatContainer.innerHTML += `
                    <div style="margin-bottom: 15px;">
                        <div style="display: inline-block; background-color: #fff5f7; padding: 10px 15px; border-radius: 12px; max-width: 70%; border-left: 3px solid #f5576c;">
                            <strong style="color: #f5576c; font-size: 12px;">Asistente IA</strong>
                            <p style="margin: 5px 0 0 0;">
                                Gracias por tu mensaje. Esta es una respuesta de prueba del asistente configurado.
                            </p>
                        </div>
                    </div>
                `;
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }, 1000);
        });

        // Enter para enviar
        document.getElementById('test-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('btn-test-send').click();
            }
        });
    </script>
</body>
</html>