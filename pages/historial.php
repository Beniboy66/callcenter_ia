<?php
require_once '../config/conexion.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$db = new Database();
$conn = $db->conectar();

// Obtener historial de llamadas
$stmt = $conn->prepare("
    SELECT l.*, u.nombre as agente_nombre 
    FROM llamadas l 
    LEFT JOIN usuarios u ON l.agente_id = u.id 
    ORDER BY l.fecha_inicio DESC 
    LIMIT 50
");
$stmt->execute();
$llamadas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Llamadas - CallCenter IA</title>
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
                <a href="historial.php" class="active">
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
        </ul>
    </aside>

    <!-- Header -->
    <header class="main-header">
        <div class="header-status">
            <h1 style="font-size: 24px; font-weight: 600;">
                <i class="fas fa-history"></i> Historial de Conversaciones
            </h1>
        </div>
        
        <div class="header-actions">
            <button class="btn btn-primary">
                <i class="fas fa-download"></i> Exportar CSV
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
        <!-- Filtros -->
        <div class="card" style="margin-bottom: 20px;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">
                        <i class="fas fa-calendar"></i> Fecha Inicio
                    </label>
                    <input 
                        type="date" 
                        id="filter-fecha-inicio"
                        style="width: 100%; padding: 10px; border: 2px solid var(--border-color); border-radius: 8px;"
                    >
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">
                        <i class="fas fa-calendar"></i> Fecha Fin
                    </label>
                    <input 
                        type="date" 
                        id="filter-fecha-fin"
                        style="width: 100%; padding: 10px; border: 2px solid var(--border-color); border-radius: 8px;"
                    >
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">
                        <i class="fas fa-filter"></i> Estado
                    </label>
                    <select 
                        id="filter-estado"
                        style="width: 100%; padding: 10px; border: 2px solid var(--border-color); border-radius: 8px;"
                    >
                        <option value="">Todos</option>
                        <option value="finalizada">Finalizadas</option>
                        <option value="en_curso">En curso</option>
                        <option value="perdida">Perdidas</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px;">
                        <i class="fas fa-search"></i> Buscar Número
                    </label>
                    <input 
                        type="text" 
                        id="filter-numero"
                        placeholder="Número de teléfono..."
                        style="width: 100%; padding: 10px; border: 2px solid var(--border-color); border-radius: 8px;"
                    >
                </div>

                <div style="display: flex; align-items: flex-end;">
                    <button class="btn btn-primary" onclick="aplicarFiltros()" style="width: 100%;">
                        <i class="fas fa-filter"></i> Aplicar Filtros
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabla de Historial -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Registro de Llamadas</h2>
                <div style="display: flex; gap: 10px;">
                    <button class="btn" style="background-color: var(--bg-light);">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: var(--bg-light); text-align: left;">
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-hashtag"></i> ID
                            </th>
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-phone"></i> Número
                            </th>
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-calendar"></i> Fecha/Hora
                            </th>
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-clock"></i> Duración
                            </th>
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-info-circle"></i> Estado
                            </th>
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-user"></i> Agente
                            </th>
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-robot"></i> IA
                            </th>
                            <th style="padding: 15px; font-weight: 600; font-size: 14px;">
                                <i class="fas fa-cog"></i> Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tabla-historial">
                        <?php if (count($llamadas) > 0): ?>
                            <?php foreach ($llamadas as $llamada): ?>
                                <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.backgroundColor='var(--bg-light)'" onmouseout="this.style.backgroundColor='white'">
                                    <td style="padding: 15px; font-weight: 500;">
                                        #<?php echo str_pad($llamada['id'], 5, '0', STR_PAD_LEFT); ?>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div style="font-weight: 500;"><?php echo $llamada['numero_llamante']; ?></div>
                                        <div style="font-size: 12px; color: var(--text-light);">
                                            <i class="fas fa-arrow-right"></i> <?php echo $llamada['numero_llamado']; ?>
                                        </div>
                                    </td>
                                    <td style="padding: 15px;">
                                        <?php echo date('d/m/Y H:i', strtotime($llamada['fecha_inicio'])); ?>
                                    </td>
                                    <td style="padding: 15px; font-weight: 500;">
                                        <?php 
                                            $minutos = floor($llamada['duracion'] / 60);
                                            $segundos = $llamada['duracion'] % 60;
                                            echo sprintf('%02d:%02d', $minutos, $segundos);
                                        ?>
                                    </td>
                                    <td style="padding: 15px;">
                                        <?php
                                            $estado_color = [
                                                'finalizada' => '#c6f6d5',
                                                'en_curso' => '#fef5e7',
                                                'perdida' => '#fed7d7'
                                            ];
                                            $estado_text_color = [
                                                'finalizada' => '#22543d',
                                                'en_curso' => '#744210',
                                                'perdida' => '#742a2a'
                                            ];
                                        ?>
                                        <span style="background-color: <?php echo $estado_color[$llamada['estado']]; ?>; color: <?php echo $estado_text_color[$llamada['estado']]; ?>; padding: 5px 12px; border-radius: 15px; font-size: 12px; font-weight: 500;">
                                            <?php echo ucfirst($llamada['estado']); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 15px;">
                                        <?php echo $llamada['agente_nombre'] ?? 'IA'; ?>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <?php if ($llamada['agente_id'] === null): ?>
                                            <i class="fas fa-robot" style="color: var(--accent-color); font-size: 18px;" title="Atendida por IA"></i>
                                        <?php else: ?>
                                            <i class="fas fa-user" style="color: var(--primary-color); font-size: 18px;" title="Atendida por agente"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div style="display: flex; gap: 5px;">
                                            <button 
                                                class="btn" 
                                                style="padding: 6px 10px; font-size: 12px; background-color: var(--bg-light);"
                                                onclick="verDetalles(<?php echo $llamada['id']; ?>)"
                                                title="Ver detalles"
                                            >
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button 
                                                class="btn" 
                                                style="padding: 6px 10px; font-size: 12px; background-color: var(--bg-light);"
                                                onclick="descargarTranscripcion(<?php echo $llamada['id']; ?>)"
                                                title="Descargar transcripción"
                                            >
                                                <i class="fas fa-download"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="padding: 40px; text-align: center; color: var(--text-light);">
                                    <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px; display: block;"></i>
                                    <p>No hay registros de llamadas</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; border-top: 2px solid var(--border-color);">
                <div style="color: var(--text-light); font-size: 14px;">
                    Mostrando 1-<?php echo count($llamadas); ?> de <?php echo count($llamadas); ?> registros
                </div>
                <div style="display: flex; gap: 5px;">
                    <button class="btn" style="padding: 8px 12px; background-color: var(--bg-light);">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="btn btn-primary" style="padding: 8px 16px;">1</button>
                    <button class="btn" style="padding: 8px 16px; background-color: var(--bg-light);">2</button>
                    <button class="btn" style="padding: 8px 16px; background-color: var(--bg-light);">3</button>
                    <button class="btn" style="padding: 8px 12px; background-color: var(--bg-light);">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Estadísticas Rápidas -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: bold; color: var(--text-dark);">
                            <?php echo count($llamadas); ?>
                        </div>
                        <div style="font-size: 13px; color: var(--text-light);">
                            Total de Llamadas
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: bold; color: var(--text-dark);">
                            <?php 
                                $ia_count = count(array_filter($llamadas, function($l) { return $l['agente_id'] === null; }));
                                echo $ia_count;
                            ?>
                        </div>
                        <div style="font-size: 13px; color: var(--text-light);">
                            Atendidas por IA
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: bold; color: var(--text-dark);">
                            <?php 
                                $total_duracion = array_sum(array_column($llamadas, 'duracion'));
                                echo count($llamadas) > 0 ? gmdate("i:s", $total_duracion / count($llamadas)) : '00:00';
                            ?>
                        </div>
                        <div style="font-size: 13px; color: var(--text-light);">
                            Duración Promedio
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div style="font-size: 28px; font-weight: bold; color: var(--text-dark);">
                            <?php 
                                $finalizadas = count(array_filter($llamadas, function($l) { return $l['estado'] === 'finalizada'; }));
                                echo count($llamadas) > 0 ? round(($finalizadas / count($llamadas)) * 100) : 0;
                            ?>%
                        </div>
                        <div style="font-size: 13px; color: var(--text-light);">
                            Tasa de Éxito
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal de Detalles -->
    <div id="modal-detalles" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background-color: white; border-radius: 12px; max-width: 800px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative;">
            <div style="padding: 25px; border-bottom: 2px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 20px; font-weight: 600;">
                    <i class="fas fa-info-circle"></i> Detalles de la Llamada
                </h2>
                <button onclick="cerrarModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-light);">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="modal-contenido" style="padding: 25px;">
                <!-- El contenido se cargará dinámicamente -->
            </div>
        </div>
    </div>

    <script>
        function aplicarFiltros() {
            const fechaInicio = document.getElementById('filter-fecha-inicio').value;
            const fechaFin = document.getElementById('filter-fecha-fin').value;
            const estado = document.getElementById('filter-estado').value;
            const numero = document.getElementById('filter-numero').value;
            
            // Aquí implementarías la lógica de filtrado con AJAX
            console.log('Filtros aplicados:', { fechaInicio, fechaFin, estado, numero });
            
            // Ejemplo: recargar la página con parámetros
            let params = new URLSearchParams();
            if (fechaInicio) params.append('fecha_inicio', fechaInicio);
            if (fechaFin) params.append('fecha_fin', fechaFin);
            if (estado) params.append('estado', estado);
            if (numero) params.append('numero', numero);
            
            if (params.toString()) {
                window.location.href = 'historial.php?' + params.toString();
            }
        }

        async function verDetalles(llamadaId) {
            const modal = document.getElementById('modal-detalles');
            const contenido = document.getElementById('modal-contenido');
            
            modal.style.display = 'flex';
            contenido.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin" style="font-size: 36px; color: var(--primary-color);"></i></div>';
            
            try {
                const response = await fetch(`../api/obtener_detalle_llamada.php?id=${llamadaId}`);
                const data = await response.json();
                
                if (data.success) {
                    const llamada = data.llamada;
                    const conversaciones = data.conversaciones;
                    
                    let conversacionesHtml = '';
                    conversaciones.forEach(conv => {
                        const esIA = conv.tipo === 'ia';
                        const avatar = esIA ? '<i class="fas fa-robot"></i>' : conv.mensaje.substring(0, 2).toUpperCase();
                        const bgColor = esIA ? 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)' : 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                        
                        conversacionesHtml += `
                            <div style="margin-bottom: 20px; display: flex; gap: 10px;">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: ${bgColor}; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; flex-shrink: 0;">
                                    ${avatar}
                                </div>
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                        <strong>${esIA ? 'Asistente IA' : 'Cliente'}</strong>
                                        <span style="font-size: 12px; color: var(--text-light);">${conv.timestamp}</span>
                                    </div>
                                    <div style="background-color: ${esIA ? '#fff5f7' : 'white'}; padding: 12px; border-radius: 8px; border-left: 3px solid ${esIA ? '#f5576c' : '#667eea'};">
                                        ${conv.mensaje}
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    contenido.innerHTML = `
                        <div style="margin-bottom: 20px;">
                            <h3 style="margin-bottom: 15px;">Información General</h3>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; background-color: var(--bg-light); padding: 20px; border-radius: 8px;">
                                <div>
                                    <strong>Número Llamante:</strong>
                                    <p>${llamada.numero_llamante}</p>
                                </div>
                                <div>
                                    <strong>Duración:</strong>
                                    <p>${Math.floor(llamada.duracion / 60)}:${String(llamada.duracion % 60).padStart(2, '0')}</p>
                                </div>
                                <div>
                                    <strong>Fecha:</strong>
                                    <p>${llamada.fecha_inicio}</p>
                                </div>
                                <div>
                                    <strong>Estado:</strong>
                                    <p>${llamada.estado}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 style="margin-bottom: 15px;">Transcripción de la Conversación</h3>
                            <div style="max-height: 400px; overflow-y: auto; background-color: var(--bg-light); padding: 15px; border-radius: 8px;">
                                ${conversacionesHtml || '<p style="text-align: center; color: var(--text-light);">No hay transcripción disponible</p>'}
                            </div>
                        </div>
                    `;
                } else {
                    contenido.innerHTML = '<p style="text-align: center; color: var(--danger-color);">Error al cargar los detalles</p>';
                }
            } catch (error) {
                contenido.innerHTML = '<p style="text-align: center; color: var(--danger-color);">Error de conexión</p>';
                console.error(error);
            }
        }

        function cerrarModal() {
            document.getElementById('modal-detalles').style.display = 'none';
        }

        async function descargarTranscripcion(llamadaId) {
            window.location.href = `../api/descargar_transcripcion.php?id=${llamadaId}`;
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('modal-detalles').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
    </script>
</body>
</html>