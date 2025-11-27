/**
 * WebRTC Manager para CallCenter IA
 * Maneja las conexiones de audio en tiempo real
 */

class WebRTCManager {
    constructor() {
        this.localStream = null;
        this.peerConnection = null;
        this.configuration = {
            iceServers: [
                { urls: 'stun:stun.l.google.com:19302' },
                { urls: 'stun:stun1.l.google.com:19302' }
            ]
        };
        this.isCallActive = false;
        this.isMuted = false;
    }

    /**
     * Inicializar conexión de audio
     */
    async iniciarLlamada() {
        try {
            console.log('🎤 Solicitando acceso al micrófono...');
            
            // Obtener stream de audio del micrófono
            this.localStream = await navigator.mediaDevices.getUserMedia({
                audio: {
                    echoCancellation: true,
                    noiseSuppression: true,
                    autoGainControl: true
                },
                video: false
            });

            console.log('✅ Acceso al micrófono concedido');

            // Crear conexión peer
            this.peerConnection = new RTCPeerConnection(this.configuration);

            // Agregar tracks locales a la conexión
            this.localStream.getTracks().forEach(track => {
                this.peerConnection.addTrack(track, this.localStream);
            });

            // Manejar ICE candidates
            this.peerConnection.onicecandidate = (event) => {
                if (event.candidate) {
                    console.log('🔄 ICE Candidate:', event.candidate);
                    // Aquí enviarías el candidate al servidor de señalización
                    this.enviarCandidatoAlServidor(event.candidate);
                }
            };

            // Manejar el stream remoto
            this.peerConnection.ontrack = (event) => {
                console.log('🔊 Stream remoto recibido');
                const audioElement = document.getElementById('remote-audio');
                if (audioElement) {
                    audioElement.srcObject = event.streams[0];
                }
            };

            // Crear oferta
            const offer = await this.peerConnection.createOffer();
            await this.peerConnection.setLocalDescription(offer);

            console.log('📤 Oferta creada:', offer);
            
            // Enviar oferta al servidor
            await this.enviarOfertaAlServidor(offer);

            this.isCallActive = true;
            
            return {
                success: true,
                message: 'Llamada iniciada correctamente'
            };

        } catch (error) {
            console.error('❌ Error al iniciar llamada:', error);
            return {
                success: false,
                message: error.message
            };
        }
    }

    /**
     * Finalizar llamada
     */
    finalizarLlamada() {
        console.log('📴 Finalizando llamada...');

        // Detener todos los tracks
        if (this.localStream) {
            this.localStream.getTracks().forEach(track => {
                track.stop();
            });
            this.localStream = null;
        }

        // Cerrar conexión peer
        if (this.peerConnection) {
            this.peerConnection.close();
            this.peerConnection = null;
        }

        this.isCallActive = false;
        this.isMuted = false;

        console.log('✅ Llamada finalizada');
    }

    /**
     * Silenciar/Activar micrófono
     */
    toggleMute() {
        if (!this.localStream) return false;

        const audioTrack = this.localStream.getAudioTracks()[0];
        if (audioTrack) {
            audioTrack.enabled = !audioTrack.enabled;
            this.isMuted = !audioTrack.enabled;
            console.log(this.isMuted ? '🔇 Micrófono silenciado' : '🔊 Micrófono activo');
            return this.isMuted;
        }

        return false;
    }

    /**
     * Enviar oferta al servidor de señalización
     */
    async enviarOfertaAlServidor(offer) {
        try {
            const response = await fetch('/api/webrtc_signal.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    type: 'offer',
                    offer: offer
                })
            });

            const data = await response.json();
            
            if (data.answer) {
                // Establecer la respuesta remota
                await this.peerConnection.setRemoteDescription(
                    new RTCSessionDescription(data.answer)
                );
                console.log('✅ Respuesta del servidor recibida');
            }

        } catch (error) {
            console.error('❌ Error al enviar oferta:', error);
        }
    }

    /**
     * Enviar ICE candidate al servidor
     */
    async enviarCandidatoAlServidor(candidate) {
        try {
            await fetch('/api/webrtc_signal.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    type: 'candidate',
                    candidate: candidate
                })
            });
        } catch (error) {
            console.error('❌ Error al enviar candidate:', error);
        }
    }

    /**
     * Obtener estadísticas de la conexión
     */
    async obtenerEstadisticas() {
        if (!this.peerConnection) return null;

        const stats = await this.peerConnection.getStats();
        const estadisticas = {
            bytesRecibidos: 0,
            bytesEnviados: 0,
            packetsLost: 0,
            jitter: 0
        };

        stats.forEach(report => {
            if (report.type === 'inbound-rtp' && report.kind === 'audio') {
                estadisticas.bytesRecibidos = report.bytesReceived;
                estadisticas.packetsLost = report.packetsLost;
                estadisticas.jitter = report.jitter;
            }
            if (report.type === 'outbound-rtp' && report.kind === 'audio') {
                estadisticas.bytesEnviados = report.bytesSent;
            }
        });

        return estadisticas;
    }
}

// Crear instancia global
const webrtcManager = new WebRTCManager();

// Elemento de audio remoto (agregar al HTML si no existe)
if (!document.getElementById('remote-audio')) {
    const audioElement = document.createElement('audio');
    audioElement.id = 'remote-audio';
    audioElement.autoplay = true;
    document.body.appendChild(audioElement);
}

console.log('✅ WebRTC Manager cargado');