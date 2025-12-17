<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Management System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <link href="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <!-- Preload critical resources -->
    <link rel="preload" href="assets/css/style.css" as="style">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    
    <style>
        /* Cyberpunk Holographic Loader */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, #0a0a0a 0%, #000000 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            font-family: 'Courier New', monospace;
        }

        .hologram-container {
            position: relative;
            width: 300px;
            height: 300px;
            perspective: 1000px;
        }

        .hologram-sphere {
            position: absolute;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            animation: hologramRotate 8s linear infinite;
        }

        .hologram-ring {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 2px solid #00ffff;
            border-radius: 50%;
            opacity: 0.7;
            box-shadow: 
                0 0 20px #00ffff,
                inset 0 0 20px #00ffff;
        }

        .hologram-ring:nth-child(1) { transform: rotateX(70deg); }
        .hologram-ring:nth-child(2) { transform: rotateX(70deg) rotateY(45deg); }
        .hologram-ring:nth-child(3) { transform: rotateX(70deg) rotateY(90deg); }
        .hologram-ring:nth-child(4) { transform: rotateX(70deg) rotateY(135deg); }

        .hologram-core {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, #00ffff 0%, transparent 70%);
            border-radius: 50%;
            animation: corePulse 2s ease-in-out infinite;
            box-shadow: 0 0 40px #00ffff;
        }

        @keyframes hologramRotate {
            0% { transform: rotateY(0deg) rotateX(10deg); }
            100% { transform: rotateY(360deg) rotateX(10deg); }
        }

        @keyframes corePulse {
            0%, 100% { 
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.8;
            }
            50% { 
                transform: translate(-50%, -50%) scale(1.2);
                opacity: 1;
            }
        }

        .cyber-text {
            color: #00ffff;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 40px;
            text-shadow: 0 0 10px #00ffff;
            position: relative;
        }

        .cyber-text::after {
            content: '|';
            animation: blink 1s step-end infinite;
            margin-left: 5px;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        .data-stream {
            position: absolute;
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
            width: 400px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
            animation: dataFlow 2s linear infinite;
        }

        @keyframes dataFlow {
            0% { transform: translateX(-50%) scaleX(0); opacity: 0; }
            50% { transform: translateX(-50%) scaleX(1); opacity: 1; }
            100% { transform: translateX(-50%) scaleX(0); opacity: 0; }
        }

        .binary-rain {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .binary-digit {
            position: absolute;
            color: #00ffff;
            font-size: 14px;
            font-family: 'Courier New', monospace;
            opacity: 0;
            animation: binaryFall 3s linear infinite;
        }

        @keyframes binaryFall {
            0% {
                transform: translateY(-100px) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
    </style>

    <div class="loading-screen" id="loadingScreen">
        <div class="hologram-container">
            <div class="hologram-sphere">
                <div class="hologram-ring"></div>
                <div class="hologram-ring"></div>
                <div class="hologram-ring"></div>
                <div class="hologram-ring"></div>
                <div class="hologram-core"></div>
            </div>
        </div>
        
        <div class="cyber-text" id="cyberText">System Booting</div>
        <div class="data-stream"></div>
        <div class="binary-rain" id="binaryRain"></div>
    </div>

    <script>
        // Create binary rain effect
        function createBinaryRain() {
            const container = document.getElementById('binaryRain');
            const digitCount = 50;
            
            for (let i = 0; i < digitCount; i++) {
                const digit = document.createElement('div');
                digit.className = 'binary-digit';
                digit.textContent = Math.random() > 0.5 ? '1' : '0';
                
                const left = Math.random() * 100;
                const delay = Math.random() * 3;
                const duration = 2 + Math.random() * 2;
                
                digit.style.left = `${left}%`;
                digit.style.animationDelay = `${delay}s`;
                digit.style.animationDuration = `${duration}s`;
                
                container.appendChild(digit);
            }
        }

        // Cyberpunk loading sequence
        const cyberMessages = [
            "System Booting",
            "Neural Network Online",
            "Quantum Processors Active",
            "Security Protocols Engaged",
            "Server Cluster Synchronized",
            "Ready"
        ];

        let currentMessage = 0;
        const cyberText = document.getElementById('cyberText');

        function updateCyberText() {
            if (currentMessage < cyberMessages.length) {
                cyberText.textContent = cyberMessages[currentMessage];
                currentMessage++;
                setTimeout(updateCyberText, 1000);
            } else {
                setTimeout(() => {
                    document.getElementById('loadingScreen').classList.add('fade-out');
                    setTimeout(() => {
                        document.getElementById('loadingScreen').style.display = 'none';
                        document.getElementById('mainContent').style.display = 'block';
                    }, 1000);
                }, 1000);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            createBinaryRain();
            setTimeout(updateCyberText, 500);
        });
    </script>