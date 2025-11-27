<?php
require_once '../config/conexion.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llamada Activa - CallCenter IA</title>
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
                <a href="llamada_activa.php" class="active">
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
                <a href="configuracion.php">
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
            <li>
                <a href="colas.php">
                    <i class="fas fa-users"></i>
                    <span>Colas</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Header -->
    <header class="main-header">
        <div class="header-status">
            <div class="status-badge" style="background-color: #f56565;">
                <div class="status-dot"></div>
                <span>En llamada</span>
                <span id="call-timer">01:58</span>
            </div>
            <div style="margin-left: 15px; color: var(--text-dark); font-weight: 500;">
                <i class="fas fa-user"></i> Ray William +1 512 782 43 21
            </div>
        </div>
        
        <div class="header-actions">
            <!-- Controles de llamada en header -->
            <button title="Silenciar" id="btn-mute" style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--bg-light);">
                <i class="fas fa-microphone"></i>
            </button>
            <button title="Pausar" style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--bg-light);">
                <i class="fas fa-pause"></i>
            </button>
            <button title="Transferir" style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--bg-light);">
                <i class="fas fa-exchange-alt"></i>
            </button>
            <button title="Colgar" style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--danger-color); color: white;">
                <i class="fas fa-phone-slash"></i>
            </button>
            
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['nombre'], 0, 1)); ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal -->
    <main class="main-container">
        <div class="call-panel">
            <!-- Sección Izquierda - Información de Llamada -->
            <div class="call-info-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div>
                        <h2 style="font-size: 24px; margin-bottom: 5px;">Llamada Activa</h2>
                        <p style="color: var(--text-light); font-size: 14px;">
                            Inicio > Llamada Activa > Scripter
                        </p>
                    </div>
                    <button class="btn btn-primary">
                        <i class="fas fa-file-alt"></i> Ver Script
                    </button>
                </div>

                <!-- Detalles de la Llamada -->
                <div class="call-details-box">
                    <div class="call-detail-row">
                        <span class="detail-label">Número Llamante:</span>
                        <span class="detail-value">+1 512 782 43 21</span>
                    </div>
                    <div class="call-detail-row">
                        <span class="detail-label">Número Llamado:</span>
                        <span class="detail-value">+1 512 782 55 12</span>
                    </div>
                    <div class="call-detail-row">
                        <span class="detail-label">Fecha de Llamada:</span>
                        <span class="detail-value">20/01/2022 14:00</span>
                    </div>
                    <div class="call-detail-row">
                        <span class="detail-label">Fecha de Conexión:</span>
                        <span class="detail-value">19/01/2022 13:00</span>
                    </div>
                    <div class="call-detail-row">
                        <span class="detail-label">Cola:</span>
                        <span class="detail-value">Soporte Técnico</span>
                    </div>
                    <div class="call-detail-row">
                        <span class="detail-label">Transferir a:</span>
                        <span class="detail-value">simon.alo-tech.com</span>
                    </div>
                    <div class="call-detail-row">
                        <span class="detail-label">Agente de Transferencia:</span>
                        <span class="detail-value">Simon Carlman</span>
                    </div>
                </div>

                <!-- Conversación en Tiempo Real -->
                <div class="card" style="margin-top: 20px;">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-comments"></i> Transcripción en Vivo
                        </h3>
                        <div style="display: flex; gap: 10px;">
                            <button class="btn" style="background-color: #e6fffa; color: #234e52;">
                                <i class="fas fa-robot"></i> IA Activa
                            </button>
                            <button class="btn" style="background-color: #fff5f5; color: #742a2a;">
                                <i class="fas fa-power-off"></i> Desactivar IA
                            </button>
                        </div>
                    </div>

                    <div id="transcription-container" style="max-height: 400px; overflow-y: auto; padding: 15px; background-color: var(--bg-light); border-radius: 8px;">
                        <!-- Mensaje del Cliente -->
                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; align-items: start; gap: 10px;">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; flex-shrink: 0;">
                                    RW
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <strong style="font-size: 14px;">Ray William (Cliente)</strong>
                                        <span style="font-size: 12px; color: var(--text-light);">14:32:15</span>
                                    </div>
                                    <div style="background-color: white; padding: 12px 15px; border-radius: 12px; border-left: 3px solid #667eea;">
                                        <p style="margin: 0; font-size: 14px; line-height: 1.5;">
                                            Hola, tengo un problema con mi servicio de internet. Se desconecta constantemente.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje de la IA -->
                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; align-items: start; gap: 10px;">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; flex-shrink: 0;">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <strong style="font-size: 14px;">Asistente IA</strong>
                                        <span style="font-size: 12px; color: var(--text-light);">14:32:20</span>
                                    </div>
                                    <div style="background-color: #fff5f7; padding: 12px 15px; border-radius: 12px; border-left: 3px solid #f5576c;">
                                        <p style="margin: 0; font-size: 14px; line-height: 1.5;">
                                            Entiendo su situación, Ray. Voy a ayudarle con ese problema de desconexión. ¿Podría decirme desde cuándo está experimentando esta situación?
                                        </p>
                                    </div>
                                    <div style="margin-top: 8px; display: flex; gap: 10px;">
                                        <span style="background-color: #fed7d7; color: #742a2a; padding: 4px 10px; border-radius: 12px; font-size: 11px;">
                                            <i class="fas fa-brain"></i> Confianza: 95%
                                        </span>
                                        <span style="background-color: #c6f6d5; color: #22543d; padding: 4px 10px; border-radius: 12px; font-size: 11px;">
                                            <i class="fas fa-smile"></i> Sentimiento: Positivo
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje del Cliente -->
                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; align-items: start; gap: 10px;">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; flex-shrink: 0;">
                                    RW
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <strong style="font-size: 14px;">Ray William (Cliente)</strong>
                                        <span style="font-size: 12px; color: var(--text-light);">14:32:35</span>
                                    </div>
                                    <div style="background-color: white; padding: 12px 15px; border-radius: 12px; border-left: 3px solid #667eea;">
                                        <p style="margin: 0; font-size: 14px; line-height: 1.5;">
                                            Desde hace unos tres días. Es muy molesto porque trabajo desde casa.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Indicador de escritura -->
                        <div style="display: flex; align-items: center; gap: 10px; opacity: 0.7;">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;">
                                <i class="fas fa-robot"></i>
                            </div>
                            <div style="background-color: white; padding: 12px 15px; border-radius: 12px;">
                                <div class="typing-indicator">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Área de Notas -->
                    <div style="margin-top: 15px;">
                        <textarea 
                            placeholder="Agregar notas sobre la llamada..." 
                            style="width: 100%; min-height: 80px; padding: 12px; border: 2px solid var(--border-color); border-radius: 8px; font-family: inherit; resize: vertical;"
                        ></textarea>
                        <button class="btn btn-primary" style="margin-top: 10px;">
                            <i class="fas fa-save"></i> Guardar Nota
                        </button>
                    </div>
                </div>

                <!-- Estado de Softphone -->
                <div style="display: flex; align-items: center; gap: 10px; margin-top: 20px; padding: 15px; background-color: #c6f6d5; border-radius: 8px;">
                    <i class="fas fa-check-circle" style="color: #22543d; font-size: 20px;"></i>
                    <span style="color: #22543d; font-weight: 500;">Softphone: Conectado</span>
                </div>
            </div>

            <!-- Sección Derecha - Control de Llamada y Teclado -->
            <div class="call-controls">
                <div class="company-info">
                    <h3>Información del Cliente</h3>
                    <div style="margin-top: 15px;">
                        <div class="company-detail">
                            <span style="color: var(--text-light);">Nombre Apellido:</span>
                            <strong>Mehmet Özgenç</strong>
                        </div>
                        <div class="company-detail">
                            <span style="color: var(--text-light);">Teléfono:</span>
                            <strong>+90 531 311 10 30</strong>
                        </div>
                        <div class="company-detail">
                            <span style="color: var(--text-light);">Teléfono Activo:</span>
                            <strong>05346677764</strong>
                        </div>
                        <div class="company-detail">
                            <span style="color: var(--text-light);">Ciudad:</span>
                            <strong>Istanbul</strong>
                        </div>
                    </div>
                </div>

                <!-- Selector de Cola -->
                <div style="padding: 20px; border-bottom: 2px solid var(--border-color);">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">
                        Cola de Soporte
                    </label>
                    <select style="width: 100%; padding: 10px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                        <option>Support Call Queue</option>
                        <option>Soporte Técnico</option>
                        <option>Ventas</option>
                        <option>Atención al Cliente</option>
                    </select>
                </div>

                <!-- Display del Número -->
                <div style="text-align: center; padding: 20px; background-color: var(--bg-light); margin: 20px; border-radius: 10px;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 10px;">
                        <img src="https://flagcdn.com/w40/us.png" alt="USA" style="width: 24px;">
                        <span style="font-size: 24px; font-weight: 600;">+1 512 782 43 2</span>
                        <button style="background: none; border: none; cursor: pointer; color: var(--primary-color);">
                            <i class="fas fa-user-plus"></i>
                        </button>
                    </div>
                </div>

                <!-- Teclado Numérico -->
                <div class="dialpad">
                    <button class="dialpad-button">1</button>
                    <button class="dialpad-button">2</button>
                    <button class="dialpad-button">3</button>
                    <button class="dialpad-button">4</button>
                    <button class="dialpad-button">5</button>
                    <button class="dialpad-button">6</button>
                    <button class="dialpad-button">7</button>
                    <button class="dialpad-button">8</button>
                    <button class="dialpad-button">9</button>
                    <button class="dialpad-button">*</button>
                    <button class="dialpad-button">0</button>
                    <button class="dialpad-button">#</button>
                </div>

                <!-- Botón de Acción Principal -->
                <button class="call-action-button end-call-button" id="btn-end-call">
                    <i class="fas fa-phone-slash"></i>
                </button>
            </div>
        </div>
    </main>

    <!-- CSS adicional para el indicador de escritura -->
    <style>
        .typing-indicator {
            display: flex;
            gap: 4px;
        }
        
        .typing-indicator span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--text-light);
            animation: typing 1.4s infinite;
        }
        
        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }
        
        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.7;
            }
            30% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }
    </style>

    <script src="../js/webrtc.js"></script>
    <script src="../js/ia.js"></script>
    <script>
        // Timer de llamada
        let callSeconds = 118; // 01:58
        const timerElement = document.getElementById('call-timer');
        
        setInterval(() => {
            callSeconds++;
            const minutes = Math.floor(callSeconds / 60);
            const seconds = callSeconds % 60;
            timerElement.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        }, 1000);

        // Botón silenciar
        let isMuted = false;
        document.getElementById('btn-mute').addEventListener('click', function() {
            isMuted = !isMuted;
            this.style.backgroundColor = isMuted ? '#fed7d7' : 'var(--bg-light)';
            this.style.color = isMuted ? '#c53030' : 'inherit';
            this.querySelector('i').className = isMuted ? 'fas fa-microphone-slash' : 'fas fa-microphone';
        });

        // Botón colgar
        document.getElementById('btn-end-call').addEventListener('click', function() {
            if (confirm('¿Está seguro de que desea finalizar la llamada?')) {
                window.location.href = 'dashboard.php';
            }
        });

        // Simulación de transcripción en tiempo real
        const transcriptionContainer = document.getElementById('transcription-container');
        transcriptionContainer.scrollTop = transcriptionContainer.scrollHeight;
    </script>
</body>
</html>