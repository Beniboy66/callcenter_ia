/**
 * IA Manager para CallCenter
 * Maneja la transcripción y respuestas de IA en tiempo real
 */

class IAManager {
    constructor() {
        this.apiKey = null; // Se debe configurar desde el servidor
        this.conversacionActual = [];
        this.reconocimientoVoz = null;
        this.sintesisVoz = null;
        this.isListening = false;
        this.configuracion = {
            idioma: 'es-ES',
            modelo: 'gpt-4-turbo',
            temperatura: 0.7,
            maxTokens: 150
        };
    }

    /**
     * Inicializar reconocimiento de voz
     */
    inicializarReconocimientoVoz() {
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            this.reconocimientoVoz = new SpeechRecognition();
            
            this.reconocimientoVoz.continuous = true;
            this.reconocimientoVoz.interimResults = true;
            this.reconocimientoVoz.lang = this.configuracion.idioma;

            this.reconocimientoVoz.onresult = (event) => {
                const resultado = event.results[event.results.length - 1];
                const transcripcion = resultado[0].transcript;
                
                if (resultado.isFinal) {
                    console.log('🎤 Transcripción final:', transcripcion);
                    this.procesarMensajeUsuario(transcripcion);
                } else {
                    console.log('🎤 Transcripción temporal:', transcripcion);
                    this.mostrarTranscripcionTemporal(transcripcion);
                }
            };

            this.reconocimientoVoz.onerror = (event) => {
                console.error('❌ Error en reconocimiento de voz:', event.error);
            };

            console.log('✅ Reconocimiento de voz inicializado');
            return true;
        } else {
            console.warn('⚠️ Reconocimiento de voz no soportado en este navegador');
            return false;
        }
    }

    /**
     * Inicializar síntesis de voz
     */
    inicializarSintesisVoz() {
        if ('speechSynthesis' in window) {
            this.sintesisVoz = window.speechSynthesis;
            console.log('✅ Síntesis de voz inicializada');
            return true;
        } else {
            console.warn('⚠️ Síntesis de voz no soportada en este navegador');
            return false;
        }
    }

    /**
     * Iniciar escucha
     */
    iniciarEscucha() {
        if (!this.reconocimientoVoz) {
            this.inicializarReconocimientoVoz();
        }

        if (this.reconocimientoVoz && !this.isListening) {
            this.reconocimientoVoz.start();
            this.isListening = true;
            console.log('👂 Escuchando...');
        }
    }

    /**
     * Detener escucha
     */
    detenerEscucha() {
        if (this.reconocimientoVoz && this.isListening) {
            this.reconocimientoVoz.stop();
            this.isListening = false;
            console.log('🔇 Escucha detenida');
        }
    }

    /**
     * Procesar mensaje del usuario
     */
    async procesarMensajeUsuario(mensaje) {
        // Agregar mensaje a la conversación
        this.conversacionActual.push({
            role: 'user',
            content: mensaje,
            timestamp: new Date().toISOString()
        });

        // Mostrar mensaje en la interfaz
        this.agregarMensajeAInterfaz('user', mensaje);

        // Guardar en base de datos
        await this.guardarMensajeEnBD('humano', mensaje);

        // Obtener respuesta de IA
        const respuesta = await this.obtenerRespuestaIA(mensaje);

        if (respuesta) {
            // Agregar respuesta a la conversación
            this.conversacionActual.push({
                role: 'assistant',
                content: respuesta,
                timestamp: new Date().toISOString()
            });

            // Mostrar respuesta en la interfaz
            this.agregarMensajeAInterfaz('ia', respuesta);

            // Guardar en base de datos
            await this.guardarMensajeEnBD('ia', respuesta);

            // Reproducir respuesta con voz
            this.hablar(respuesta);
        }
    }

    /**
     * Obtener respuesta de IA
     */
    async obtenerRespuestaIA(mensaje) {
        try {
            console.log('🤖 Consultando IA...');

            const response = await fetch('/api/ia_conversation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    mensaje: mensaje,
                    conversacion: this.conversacionActual,
                    configuracion: this.configuracion
                })
            });

            const data = await response.json();

            if (data.success) {
                console.log('✅ Respuesta de IA recibida');
                return data.respuesta;
            } else {
                console.error('❌ Error en respuesta de IA:', data.message);
                return 'Lo siento, tuve un problema al procesar tu solicitud.';
            }

        } catch (error) {
            console.error('❌ Error al consultar IA:', error);
            return 'Lo siento, no pude conectarme al servicio de IA.';
        }
    }

    /**
     * Hablar texto con síntesis de voz
     */
    hablar(texto) {
        if (!this.sintesisVoz) {
            this.inicializarSintesisVoz();
        }

        if (this.sintesisVoz) {
            // Cancelar cualquier habla en curso
            this.sintesisVoz.cancel();

            const utterance = new SpeechSynthesisUtterance(texto);
            utterance.lang = this.configuracion.idioma;
            utterance.rate = 1.0;
            utterance.pitch = 1.0;
            utterance.volume = 1.0;

            utterance.onstart = () => {
                console.log('🔊 Hablando...');
            };

            utterance.onend = () => {
                console.log('✅ Habla completada');
            };

            utterance.onerror = (event) => {
                console.error('❌ Error en síntesis de voz:', event.error);
            };

            this.sintesisVoz.speak(utterance);
        }
    }

    /**
     * Mostrar transcripción temporal
     */
    mostrarTranscripcionTemporal(texto) {
        const container = document.getElementById('transcription-container');
        if (!container) return;

        let tempElement = document.getElementById('temp-transcription');
        if (!tempElement) {
            tempElement = document.createElement('div');
            tempElement.id = 'temp-transcription';
            tempElement.style.cssText = 'padding: 10px; background-color: #f0f0f0; border-radius: 8px; margin: 10px 0; font-style: italic; opacity: 0.7;';
            container.appendChild(tempElement);
        }

        tempElement.textContent = texto;
        container.scrollTop = container.scrollHeight;
    }

    /**
     * Agregar mensaje a la interfaz
     */
    agregarMensajeAInterfaz(tipo, mensaje) {
        const container = document.getElementById('transcription-container');
        if (!container) return;

        // Remover transcripción temporal si existe
        const tempElement = document.getElementById('temp-transcription');
        if (tempElement) {
            tempElement.remove();
        }

        const esIA = tipo === 'ia';
        const ahora = new Date();
        const timestamp = ahora.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

        const mensajeHTML = `
            <div style="margin-bottom: 20px;">
                <div style="display: flex; align-items: start; gap: 10px;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: ${esIA ? 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)' : 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'}; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; flex-shrink: 0;">
                        ${esIA ? '<i class="fas fa-robot"></i>' : 'U'}
                    </div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <strong style="font-size: 14px;">${esIA ? 'Asistente IA' : 'Cliente'}</strong>
                            <span style="font-size: 12px; color: var(--text-light);">${timestamp}</span>
                        </div>
                        <div style="background-color: ${esIA ? '#fff5f7' : 'white'}; padding: 12px 15px; border-radius: 12px; border-left: 3px solid ${esIA ? '#f5576c' : '#667eea'};">
                            <p style="margin: 0; font-size: 14px; line-height: 1.5;">${mensaje}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', mensajeHTML);
        container.scrollTop = container.scrollHeight;
    }

    /**
     * Guardar mensaje en base de datos
     */
    async guardarMensajeEnBD(tipo, mensaje) {
        try {
            await fetch('/api/guardar_mensaje.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    tipo: tipo,
                    mensaje: mensaje,
                    timestamp: new Date().toISOString()
                })
            });
        } catch (error) {
            console.error('❌ Error al guardar mensaje:', error);
        }
    }

    /**
     * Limpiar conversación
     */
    limpiarConversacion() {
        this.conversacionActual = [];
        const container = document.getElementById('transcription-container');
        if (container) {
            container.innerHTML = '';
        }
        console.log('🗑️ Conversación limpiada');
    }

    /**
     * Cargar configuración
     */
    async cargarConfiguracion() {
        try {
            const response = await fetch('/api/obtener_config_ia.php');
            const data = await response.json();
            
            if (data.success) {
                this.configuracion = {
                    ...this.configuracion,
                    ...data.configuracion
                };
                console.log('✅ Configuración de IA cargada:', this.configuracion);
            }
        } catch (error) {
            console.error('❌ Error al cargar configuración:', error);
        }
    }
}

// Crear instancia global
const iaManager = new IAManager();

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    iaManager.cargarConfiguracion();
    iaManager.inicializarReconocimientoVoz();
    iaManager.inicializarSintesisVoz();
});

console.log('✅ IA Manager cargado');