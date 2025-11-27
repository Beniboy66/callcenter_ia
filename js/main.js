/**
 * Script principal para CallCenter IA
 * Maneja la lógica general de la aplicación
 */

// Variables globales
let llamadaActiva = false;
let timerInterval = null;
let tiempoLlamada = 0;

// Inicialización cuando carga el DOM
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Aplicación CallCenter IA iniciada');
    
    inicializarEventos();
    verificarEstadoSistema();
    cargarDatosIniciales();
});

/**
 * Inicializar eventos de la aplicación
 */
function inicializarEventos() {
    // Botón de nueva llamada
    const btnNuevaLlamada = document.querySelectorAll('.btn-nueva-llamada');
    btnNuevaLlamada.forEach(btn => {
        btn.addEventListener('click', iniciarNuevaLlamada);
    });

    // Botones de control de llamada
    const btnMute = document.getElementById('btn-mute');
    if (btnMute) {
        btnMute.addEventListener('click', toggleMute);
    }

    const btnEndCall = document.getElementById('btn-end-call');
    if (btnEndCall) {
        btnEndCall.addEventListener('click', finalizarLlamada);
    }

    // Teclado numérico
    const dialpadButtons = document.querySelectorAll('.dialpad-button');
    dialpadButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const digit = this.textContent;
            enviarTono(digit);
        });
    });

    // Notificaciones en tiempo real
    inicializarNotificaciones();
}

/**
 * Verificar estado del sistema
 */
async function verificarEstadoSistema() {
    try {
        const response = await fetch('/api/estado_sistema.php');
        const data = await response.json();

        if (data.success) {
            actualizarEstadoUI(data.estado);
        }
    } catch (error) {
        console.error('❌ Error al verificar estado del sistema:', error);
        mostrarNotificacion('Error de conexión con el servidor', 'error');
    }
}

/**
 * Cargar datos iniciales
 */
async function cargarDatosIniciales() {
    try {
        // Cargar estadísticas del dashboard
        const response = await fetch('/api/obtener_estadisticas.php');
        const data = await response.json();

        if (data.success) {
            actualizarEstadisticas(data.estadisticas);
        }
    } catch (error) {
        console.error('❌ Error al cargar datos iniciales:', error);
    }
}

/**
 * Iniciar nueva llamada
 */
async function iniciarNuevaLlamada() {
    if (llamadaActiva) {
        mostrarNotificacion('Ya hay una llamada activa', 'warning');
        return;
    }

    const numero = prompt('Ingrese el número de teléfono:');
    
    if (!numero) return;

    // Validar número
    if (!validarNumeroTelefono(numero)) {
        mostrarNotificacion('Número de teléfono inválido', 'error');
        return;
    }

    try {
        mostrarNotificacion('Iniciando llamada...', 'info');

        // Iniciar WebRTC
        const resultadoWebRTC = await webrtcManager.iniciarLlamada();
        
        if (!resultadoWebRTC.success) {
            throw new Error(resultadoWebRTC.message);
        }

        // Iniciar escucha de IA
        iaManager.iniciarEscucha();

        // Registrar llamada en BD
        const response = await fetch('/api/iniciar_llamada.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                numero_llamante: numero,
                numero_llamado: '1234567890' // Número del sistema
            })
        });

        const data = await response.json();

        if (data.success) {
            llamadaActiva = true;
            iniciarTimer();
            
            // Redirigir a pantalla de llamada activa
            window.location.href = 'llamada_activa.php?id=' + data.llamada_id;
        } else {
            throw new Error(data.message);
        }

    } catch (error) {
        console.error('❌ Error al iniciar llamada:', error);
        mostrarNotificacion('Error al iniciar la llamada: ' + error.message, 'error');
        
        // Limpiar recursos
        webrtcManager.finalizarLlamada();
        iaManager.detenerEscucha();
    }
}

/**
 * Finalizar llamada
 */
async function finalizarLlamada() {
    if (!llamadaActiva) return;

    const confirmar = confirm('¿Está seguro de que desea finalizar la llamada?');
    
    if (!confirmar) return;

    try {
        // Detener WebRTC
        webrtcManager.finalizarLlamada();

        // Detener IA
        iaManager.detenerEscucha();

        // Detener timer
        detenerTimer();

        // Actualizar llamada en BD
        const response = await fetch('/api/finalizar_llamada.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                duracion: tiempoLlamada
            })
        });

        const data = await response.json();

        if (data.success) {
            mostrarNotificacion('Llamada finalizada', 'success');
            llamadaActiva = false;
            
            // Redirigir al dashboard
            setTimeout(() => {
                window.location.href = 'dashboard.php';
            }, 1500);
        }

    } catch (error) {
        console.error('❌ Error al finalizar llamada:', error);
        mostrarNotificacion('Error al finalizar la llamada', 'error');
    }
}

/**
 * Toggle mute/unmute
 */
function toggleMute() {
    const isMuted = webrtcManager.toggleMute();
    
    const btnMute = document.getElementById('btn-mute');
    if (btnMute) {
        btnMute.style.backgroundColor = isMuted ? '#fed7d7' : 'var(--bg-light)';
        btnMute.style.color = isMuted ? '#c53030' : 'inherit';
        btnMute.querySelector('i').className = isMuted ? 'fas fa-microphone-slash' : 'fas fa-microphone';
    }

    mostrarNotificacion(
        isMuted ? 'Micrófono silenciado' : 'Micrófono activo',
        'info'
    );
}

/**
 * Enviar tono DTMF
 */
function enviarTono(digito) {
    console.log('📞 Tono enviado:', digito);
    
    // Aquí se implementaría el envío de tonos DTMF
    // Por ahora solo mostramos visualmente
    const btn = event.target;
    btn.style.transform = 'scale(0.95)';
    setTimeout(() => {
        btn.style.transform = 'scale(1)';
    }, 100);
}

/**
 * Iniciar timer de llamada
 */
function iniciarTimer() {
    tiempoLlamada = 0;
    
    timerInterval = setInterval(() => {
        tiempoLlamada++;
        actualizarTimerUI();
    }, 1000);
}

/**
 * Detener timer
 */
function detenerTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
}

/**
 * Actualizar timer en UI
 */
function actualizarTimerUI() {
    const timerElement = document.getElementById('call-timer');
    
    if (timerElement) {
        const minutos = Math.floor(tiempoLlamada / 60);
        const segundos = tiempoLlamada % 60;
        timerElement.textContent = `${String(minutos).padStart(2, '0')}:${String(segundos).padStart(2, '0')}`;
    }
}

/**
 * Validar número de teléfono
 */
function validarNumeroTelefono(numero) {
    // Remover espacios y caracteres especiales
    const numeroLimpio = numero.replace(/[\s\-\(\)]/g, '');
    
    // Validar que solo contenga números y tenga longitud adecuada
    const regex = /^\+?[0-9]{10,15}$/;
    return regex.test(numeroLimpio);
}

/**
 * Actualizar estado en UI
 */
function actualizarEstadoUI(estado) {
    const estadoBadge = document.querySelector('.status-badge');
    
    if (estadoBadge) {
        const colores = {
            'disponible': '#48bb78',
            'ocupado': '#f56565',
            'ausente': '#ed8936'
        };

        estadoBadge.style.backgroundColor = colores[estado] || '#718096';
        estadoBadge.querySelector('span').textContent = estado.charAt(0).toUpperCase() + estado.slice(1);
    }
}

/**
 * Actualizar estadísticas en dashboard
 */
function actualizarEstadisticas(estadisticas) {
    // Actualizar cada métrica
    Object.keys(estadisticas).forEach(key => {
        const elemento = document.querySelector(`[data-stat="${key}"]`);
        if (elemento) {
            elemento.textContent = estadisticas[key];
        }
    });
}

/**
 * Mostrar notificación
 */
function mostrarNotificacion(mensaje, tipo = 'info') {
    // Crear elemento de notificación
    const notificacion = document.createElement('div');
    notificacion.className = 'notificacion';
    
    const colores = {
        'success': '#48bb78',
        'error': '#f56565',
        'warning': '#ed8936',
        'info': '#4299e1'
    };

    const iconos = {
        'success': 'fa-check-circle',
        'error': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };

    notificacion.style.cssText = `
        position: fixed;
        top: 90px;
        right: 20px;
        background-color: white;
        border-left: 4px solid ${colores[tipo]};
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        max-width: 350px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideIn 0.3s ease-out;
    `;

    notificacion.innerHTML = `
        <i class="fas ${iconos[tipo]}" style="font-size: 20px; color: ${colores[tipo]};"></i>
        <span style="flex: 1; font-size: 14px;">${mensaje}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; color: #718096; font-size: 18px;">
            <i class="fas fa-times"></i>
        </button>
    `;

    document.body.appendChild(notificacion);

    // Auto-remover después de 5 segundos
    setTimeout(() => {
        notificacion.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => notificacion.remove(), 300);
    }, 5000);
}

/**
 * Inicializar sistema de notificaciones en tiempo real
 */
function inicializarNotificaciones() {
    // Verificar si el navegador soporta notificaciones
    if ('Notification' in window) {
        if (Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }

    // Conectar a WebSocket para notificaciones en tiempo real (opcional)
    // const ws = new WebSocket('ws://localhost:8080');
    // ws.onmessage = (event) => {
    //     const data = JSON.parse(event.data);
    //     mostrarNotificacion(data.mensaje, data.tipo);
    // };
}

/**
 * Exportar datos a CSV
 */
function exportarCSV() {
    window.location.href = '/api/exportar_csv.php';
}

/**
 * Formatear duración (segundos a MM:SS)
 */
function formatearDuracion(segundos) {
    const minutos = Math.floor(segundos / 60);
    const segs = segundos % 60;
    return `${String(minutos).padStart(2, '0')}:${String(segs).padStart(2, '0')}`;
}

/**
 * Formatear fecha
 */
function formatearFecha(fecha) {
    const date = new Date(fecha);
    return date.toLocaleDateString('es-ES', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Agregar estilos de animación
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

console.log('✅ Main.js cargado correctamente');