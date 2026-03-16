<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <!-- Bloquear indexación de buscadores -->
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet, noimageindex">
    <meta name="googlebot" content="noindex, nofollow, noarchive">
    <meta name="bingbot" content="noindex, nofollow, noarchive">
    
    <!-- Evitar caché y archivo -->
    <meta http-equiv="cache-control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="expires" content="0">
    
    <!-- PWA Manifest para instalar como app -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#4CAF50">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="TiraSuma">
    
    <!-- Iconos -->
    <link rel="icon" type="image/svg+xml" href="icon.svg">
    <link rel="icon" type="image/png" sizes="192x192" href="icon-192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="icon-512.png">
    <link rel="apple-touch-icon" href="icon-192.png">
    <link rel="apple-touch-icon" sizes="512x512" href="icon-512.png">
    
    <title>TiraSuma - Caja Registradora</title>
    <link rel="stylesheet" href="styles.css?v=2.0">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>⊞ TIRASUMA</h1>
        </div>
        
        <!-- Contenido principal -->
        <div class="main-content">
            <!-- Panel del papel (izquierda) -->
            <div class="papel-panel">
                <div class="papel">
                    <div class="papel-header">
                        <div style="font-weight: bold; font-size: 14px;">TICKET</div>
                        <div class="fecha" id="papelFecha">--/--/---- --:--</div>
                    </div>
                    
                    <div class="papel-items" id="papelItems">
                        <!-- Los items se agregan dinámicamente -->
                    </div>
                    
                    <div class="papel-total">
                        <span>GRAN TOTAL:</span>
                        <span id="papelTotal">$0.00</span>
                    </div>
                </div>
            </div>
            
            <!-- Panel del teclado (derecha) -->
            <div class="teclado-panel">
                <!-- Display -->
                <div class="display" id="display">0</div>
                
                <!-- Teclado numérico -->
                <div class="teclado">
                    <!-- Fila 1 -->
                    <button class="btn btn-numero" data-value="7">7</button>
                    <button class="btn btn-numero" data-value="8">8</button>
                    <button class="btn btn-numero" data-value="9">9</button>
                    
                    <!-- Fila 2 -->
                    <button class="btn btn-numero" data-value="4">4</button>
                    <button class="btn btn-numero" data-value="5">5</button>
                    <button class="btn btn-numero" data-value="6">6</button>
                    
                    <!-- Fila 3 -->
                    <button class="btn btn-numero" data-value="1">1</button>
                    <button class="btn btn-numero" data-value="2">2</button>
                    <button class="btn btn-numero" data-value="3">3</button>
                    
                    <!-- Fila 4 -->
                    <button class="btn btn-numero" data-value="0">0</button>
                    <button class="btn btn-numero btn-punto">.</button>
                    <button class="btn btn-operacion btn-backspace" title="Borrar">⌫</button>
                    
                    <!-- Fila 5 - Operaciones -->
                    <button class="btn btn-operacion btn-clear" title="Limpiar">C</button>
                    <button class="btn btn-resta" title="Resta (-)">−</button>
                    <button class="btn btn-suma" title="Suma (+)">+</button>
                    
                    <!-- Fila 6 - Enter y Subtotal -->
                    <button class="btn btn-operacion btn-suma" title="Enter">↵</button>
                    <button class="btn btn-subtotal" title="Subtotal">SUB</button>
                    <button class="btn-accion btn-guardar" title="Guardar">💾</button>
                    
                    <!-- Fila 7 - Acciones -->
                    <button class="btn-accion btn-pdf" title="PDF">📄</button>
                    <button class="btn-accion btn-cargar" title="Cargar">📂</button>
                    <button class="btn-accion btn-nuevo" title="Nuevo">🆕</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal: Guardar Ticket -->
    <div class="modal" id="modalGuardar">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Guardar Ticket</h2>
                <button class="btn-close">&times;</button>
            </div>
            
            <div class="input-group">
                <label for="usuarioTicket">Usuario (opcional):</label>
                <input type="text" id="usuarioTicket" placeholder="Nombre del cajero">
            </div>
            
            <div class="input-group">
                <label for="notasTicket">Notas (opcional):</label>
                <textarea id="notasTicket" rows="3" placeholder="Agregar notas o comentarios..."></textarea>
            </div>
            
            <button class="btn-accion btn-guardar" id="btnConfirmarGuardar" style="width: 100%;">
                Confirmar Guardar
            </button>
        </div>
    </div>
    
    <!-- Modal: Cargar Ticket -->
    <div class="modal" id="modalCargar">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tickets Guardados</h2>
                <button class="btn-close">&times;</button>
            </div>
            
            <div id="listaTickets">
                <!-- Lista de tickets se carga dinámicamente -->
            </div>
        </div>
    </div>
    
    <script src="app.js?v=2.8"></script>
</body>
</html>
