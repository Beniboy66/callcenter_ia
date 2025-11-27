<?php
require_once '../config/conexion.php';
session_start();

// Verificar si hay sesión activa
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$db = new Database();
$conn = $db->conectar();

// Obtener estadísticas
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM llamadas WHERE estado = 'en_curso'");
$stmt->execute();
$llamadas_activas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CallCenter IA</title>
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
                <a href="dashboard.php" class="active">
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
        
        <div style="position: absolute; bottom: 20px; width: 100%; padding: 0 20px;">
            <div style="background-color: rgba(255,255,255,0.1); padding: 15px; border-radius: 8px; text-align: center;">
                <i class="fas fa-check-circle" style="color: #48bb78; font-size: 24px;"></i>
                <p style="margin-top: 8px; font-size: 13px;">Sistema Operativo</p>
            </div>
        </div>
    </aside>

    <!-- Header -->
    <header class="main-header">
        <div class="header-status">
            <div class="status-badge">
                <div class="status-dot"></div>
                <span>Disponible</span>
                <span>00:00:00</span>
            </div>
        </div>
        
        <div class="header-actions">
            <button title="Notificaciones">
                <i class="fas fa-bell"></i>
            </button>
            <button title="Configuración">
                <i class="fas fa-cog"></i>
            </button>
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['nombre'], 0, 1)); ?>
                </div>
                <div>
                    <div style="font-weight: 600; font-size: 14px;">
                        <?php echo $_SESSION['nombre']; ?>
                    </div>
                    <div style="font-size: 12px; color: var(--text-light);">
                        <?php echo ucfirst($_SESSION['rol']); ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal -->
    <main class="main-container">
        <!-- Tarjetas de Estadísticas -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h3 style="font-size: 16px; margin-bottom: 10px; opacity: 0.9;">Llamadas Activas</h3>
                <div style="font-size: 36px; font-weight: bold;"><?php echo $llamadas_activas; ?></div>
                <p style="font-size: 13px; margin-top: 8px; opacity: 0.8;">
                    <i class="fas fa-arrow-up"></i> +12% vs ayer
                </p>
            </div>
            
            <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <h3 style="font-size: 16px; margin-bottom: 10px; opacity: 0.9;">IA Respondidas</h3>
                <div style="font-size: 36px; font-weight: bold;">47</div>
                <p style="font-size: 13px; margin-top: 8px; opacity: 0.8;">
                    <i class="fas fa-robot"></i> 85% de eficiencia
                </p>
            </div>
            
            <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                <h3 style="font-size: 16px; margin-bottom: 10px; opacity: 0.9;">Tiempo Promedio</h3>
                <div style="font-size: 36px; font-weight: bold;">4:32</div>
                <p style="font-size: 13px; margin-top: 8px; opacity: 0.8;">
                    <i class="fas fa-clock"></i> -23% vs ayer
                </p>
            </div>
            
            <div class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                <h3 style="font-size: 16px; margin-bottom: 10px; opacity: 0.9;">Satisfacción</h3>
                <div style="font-size: 36px; font-weight: bold;">92%</div>
                <p style="font-size: 13px; margin-top: 8px; opacity: 0.8;">
                    <i class="fas fa-smile"></i> Excelente
                </p>
            </div>
        </div>

        <!-- Tareas Activas -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Tareas Activas</h2>
                <button class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nueva Llamada
                </button>
            </div>
            
            <div class="tabs-container">
                <button class="tab-button active">Llamada Activa</button>
                <button class="tab-button">Mis Mensajes</button>
                <button class="tab-button">Equipo</button>
                <button class="tab-button">Rendimiento</button>
                <button class="tab-button">Llamadas Previas</button>
            </div>
            
            <div class="tasks-list">
                <div class="task-item active">
                    <div class="task-info">
                        <div class="task-icon" style="background-color: #c6f6d5;">
                            <i class="fas fa-phone" style="color: #22543d;"></i>
                        </div>
                        <div class="task-details">
                            <h4>Ray William</h4>
                            <p>+1 512 782 43 21</p>
                        </div>
                    </div>
                    <div class="task-status status-talking">
                        <div class="status-dot"></div>
                        Hablando 01:58
                    </div>
                </div>
                
                <div class="task-item">
                    <div class="task-info">
                        <div class="task-icon">
                            <i class="fas fa-phone-slash"></i>
                        </div>
                        <div class="task-details">
                            <h4>Línea 2</h4>
                            <p>Disponible</p>
                        </div>
                    </div>
                    <button class="btn btn-success">
                        <i class="fas fa-phone"></i> Iniciar
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script src="../js/main.js"></script>
</body>
</html>