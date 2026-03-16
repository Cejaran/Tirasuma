// app.js - Lógica principal de TiraSuma

class TiraSuma {
    constructor() {
        this.items = [];
        this.displayValue = '';
        this.granTotal = 0;
        this.subtotalCount = 0;
        this.ticketActualId = null;
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.updateDisplay();
        this.updatePapel();
    }
    
    setupEventListeners() {
        // Botones numéricos
        document.querySelectorAll('.btn-numero').forEach(btn => {
            btn.addEventListener('click', () => this.appendNumber(btn.dataset.value));
        });
        
        // Punto decimal
        document.querySelector('.btn-punto')?.addEventListener('click', () => this.appendDecimal());
        
        // Suma
        document.querySelector('.btn-suma')?.addEventListener('click', () => this.addItem('suma'));
        
        // Resta
        document.querySelector('.btn-resta')?.addEventListener('click', () => this.addItem('resta'));
        
        // Subtotal
        document.querySelector('.btn-subtotal')?.addEventListener('click', () => this.addSubtotal());
        
        // Clear
        document.querySelector('.btn-clear')?.addEventListener('click', () => this.clear());
        
        // Borrar último dígito
        document.querySelector('.btn-backspace')?.addEventListener('click', () => this.backspace());
        
        // Acciones
        document.querySelector('.btn-guardar')?.addEventListener('click', () => this.mostrarModalGuardar());
        document.querySelector('.btn-pdf')?.addEventListener('click', () => this.generarPDF());
        document.querySelector('.btn-cargar')?.addEventListener('click', () => this.mostrarModalCargar());
        document.querySelector('.btn-nuevo')?.addEventListener('click', () => this.nuevoTicket());
        
        // Modales
        document.querySelectorAll('.btn-close').forEach(btn => {
            btn.addEventListener('click', () => this.cerrarModal(btn.closest('.modal').id));
        });
        
        // Click fuera del modal
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.cerrarModal(modal.id);
                }
            });
        });
        
        // Guardar ticket
        document.getElementById('btnConfirmarGuardar')?.addEventListener('click', () => this.guardarTicket());
        
        // Teclado físico
        document.addEventListener('keydown', (e) => this.handleKeyboard(e));
    }
    
    handleKeyboard(e) {
        if (e.key >= '0' && e.key <= '9') {
            this.appendNumber(e.key);
        } else if (e.key === '.') {
            this.appendDecimal();
        } else if (e.key === '+' || e.key === 'Enter') {
            e.preventDefault();
            this.addItem('suma');
        } else if (e.key === '-') {
            this.addItem('resta');
        } else if (e.key === 'Backspace') {
            this.backspace();
        } else if (e.key === 'Escape') {
            this.clear();
        } else if (e.key === 's' && e.ctrlKey) {
            e.preventDefault();
            this.mostrarModalGuardar();
        } else if (e.key === 'p' && e.ctrlKey) {
            e.preventDefault();
            this.generarPDF();
        }
    }
    
    appendNumber(num) {
        // Limitar a 10 dígitos
        if (this.displayValue.replace('.', '').length >= 10) return;
        
        this.displayValue += num;
        this.updateDisplay();
    }
    
    appendDecimal() {
        if (this.displayValue.includes('.')) return;
        if (this.displayValue === '') this.displayValue = '0';
        this.displayValue += '.';
        this.updateDisplay();
    }
    
    backspace() {
        this.displayValue = this.displayValue.slice(0, -1);
        this.updateDisplay();
    }
    
    clear() {
        this.displayValue = '';
        this.updateDisplay();
    }
    
    addItem(tipo) {
        const valor = parseFloat(this.displayValue || 0);
        if (valor === 0) return;
        
        const item = {
            tipo: tipo,
            valor: tipo === 'resta' ? -Math.abs(valor) : Math.abs(valor),
            descripcion: ''
        };
        
        this.items.push(item);
        this.updateTotalsAndUI();
        this.clear();
    }
    
    addSubtotal() {
        const groupTotal = this.calculateCurrentGroupTotal();
        
        if (this.items.length === 0) {
            alert('No hay movimientos para generar subtotal');
            return;
        }
        
        if (groupTotal === 0) {
            alert('El grupo actual está en $0.00');
            return;
        }
        
        // Evitar subtotal doble
        if (this.items[this.items.length - 1]?.tipo === 'subtotal') {
            alert('Ya hay un subtotal. Agrega al menos un movimiento nuevo antes de otro subtotal.');
            return;
        }
        
        this.subtotalCount++;
        const item = {
            tipo: 'subtotal',
            valor: groupTotal,
            descripcion: `Subtotal ${this.subtotalCount}`
        };
        
        this.items.push(item);
        this.updateTotalsAndUI();
    }
    
    // Calcular GRAN TOTAL (suma de todos los items excepto subtotales)
    calculateGranTotal() {
        return this.items.reduce((sum, item) => 
            item.tipo !== 'subtotal' ? sum + item.valor : sum, 0);
    }
    
    // Calcular subtotal del grupo actual (desde el último subtotal)
    calculateCurrentGroupTotal() {
        if (!this.items.length) return 0;
        
        let start = 0;
        for (let i = this.items.length - 1; i >= 0; i--) {
            if (this.items[i].tipo === 'subtotal') {
                start = i + 1;
                break;
            }
        }
        
        return this.items.slice(start).reduce((sum, item) => 
            item.tipo !== 'subtotal' ? sum + item.valor : sum, 0);
    }
    
    updateTotalsAndUI() {
        this.granTotal = this.calculateGranTotal();
        this.updatePapel();
        this.updateDisplay();
    }
    
    updateDisplay() {
        const display = document.getElementById('display');
        display.textContent = this.displayValue || '0';
    }
    
    updatePapel() {
        const itemsContainer = document.getElementById('papelItems');
        const totalElement = document.getElementById('papelTotal');
        const fechaElement = document.getElementById('papelFecha');
        
        // Actualizar fecha
        const ahora = new Date();
        fechaElement.textContent = ahora.toLocaleString('es-MX', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Limpiar items
        itemsContainer.innerHTML = '';
        
        // Agregar items
        this.items.forEach((item, index) => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'papel-item';
            
            if (item.tipo === 'subtotal') {
                itemDiv.classList.add('subtotal');
                itemDiv.innerHTML = `
                    <span>SUBTOTAL:</span>
                    <span>$${item.valor.toFixed(2)}</span>
                `;
                
                // Agregar espacio después del subtotal
                const spacer = document.createElement('div');
                spacer.style.height = '8px';
                itemsContainer.appendChild(itemDiv);
                itemsContainer.appendChild(spacer);
                
                itemDiv.style.cursor = 'pointer';
                itemDiv.title = 'Click para eliminar';
                itemDiv.addEventListener('click', () => {
                    if (confirm('¿Eliminar este subtotal?')) {
                        this.items.splice(index, 1);
                        this.updateTotalsAndUI();
                    }
                });
                
                return;
            } else {
                const signo = item.valor >= 0 ? '+' : '−';
                const valor = Math.abs(item.valor);
                
                itemDiv.innerHTML = `
                    <span>${signo}</span>
                    <span>$${valor.toFixed(2)}</span>
                `;
                
                if (item.descripcion) {
                    const descDiv = document.createElement('div');
                    descDiv.className = 'descripcion';
                    descDiv.textContent = item.descripcion;
                    itemDiv.appendChild(descDiv);
                }
                
                itemDiv.style.cursor = 'pointer';
                itemDiv.title = 'Click para eliminar';
                itemDiv.addEventListener('click', () => {
                    if (confirm('¿Eliminar este item?')) {
                        this.items.splice(index, 1);
                        this.updateTotalsAndUI();
                    }
                });
            }
            
            itemsContainer.appendChild(itemDiv);
        });
        
        // Actualizar GRAN TOTAL (automático) con validación
        const total = (typeof this.granTotal === 'number' && !isNaN(this.granTotal)) 
            ? this.granTotal 
            : this.calculateGranTotal();
        totalElement.textContent = `$${total.toFixed(2)}`;
    }
    
    async guardarTicket() {
        const notas = document.getElementById('notasTicket').value;
        const usuario = document.getElementById('usuarioTicket').value;
        
        if (this.items.length === 0) {
            alert('No hay items para guardar');
            return;
        }
        
        const data = {
            action: 'guardar_ticket',
            items: JSON.stringify(this.items),
            subtotal: this.granTotal,
            descuento: 0,
            total: this.granTotal,
            notas: notas,
            usuario: usuario
        };
        
        try {
            const response = await this.apiCall('api.php', data);
            
            if (response.success) {
                this.ticketActualId = response.data.ticket_id;
                alert('Ticket guardado exitosamente #' + this.ticketActualId);
                this.cerrarModal('modalGuardar');
                document.getElementById('notasTicket').value = '';
            } else {
                alert('Error: ' + response.message);
            }
        } catch (error) {
            alert('Error al guardar: ' + error.message);
        }
    }
    
    mostrarModalGuardar() {
        if (this.items.length === 0) {
            alert('No hay items para guardar');
            return;
        }
        
        document.getElementById('modalGuardar').classList.add('active');
        document.getElementById('usuarioTicket').focus();
    }
    
    async mostrarModalCargar() {
        document.getElementById('modalCargar').classList.add('active');
        await this.cargarListaTickets();
    }
    
    async cargarListaTickets() {
        const container = document.getElementById('listaTickets');
        container.innerHTML = '<div style="text-align:center; padding:20px;">Cargando...</div>';
        
        try {
            const response = await this.apiCall('api.php?action=listar_tickets', null, 'GET');
            
            if (response.success) {
                container.innerHTML = '';
                
                if (response.data.tickets.length === 0) {
                    container.innerHTML = '<div style="text-align:center; padding:20px;">No hay tickets guardados</div>';
                    return;
                }
                
                response.data.tickets.forEach(ticket => {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'ticket-item';
                    
                    const fecha = new Date(ticket.fecha_creacion).toLocaleString('es-MX');
                    
                    itemDiv.innerHTML = `
                        <div class="ticket-item-header">
                            <span>#${ticket.id}</span>
                            <span>$${parseFloat(ticket.total).toFixed(2)}</span>
                        </div>
                        <div class="ticket-item-info">
                            <div>${fecha}</div>
                            <div>${ticket.num_items} items${ticket.usuario ? ' - ' + ticket.usuario : ''}</div>
                            ${ticket.notas ? '<div style="font-style:italic">' + ticket.notas + '</div>' : ''}
                        </div>
                    `;
                    
                    itemDiv.addEventListener('click', () => this.cargarTicket(ticket.id));
                    container.appendChild(itemDiv);
                });
            }
        } catch (error) {
            container.innerHTML = '<div style="text-align:center; padding:20px; color:red;">Error: ' + error.message + '</div>';
        }
    }
    
    async cargarTicket(ticketId) {
        try {
            const response = await this.apiCall(`api.php?action=cargar_ticket&ticket_id=${ticketId}`, null, 'GET');
            
            if (response.success) {
                // Asegurar que items sea un array válido
                this.items = Array.isArray(response.data.items) ? response.data.items : [];
                
                // Convertir valores a números por si vienen como strings
                this.items = this.items.map(item => ({
                    tipo: item.tipo,
                    valor: parseFloat(item.valor) || 0,
                    descripcion: item.descripcion || ''
                }));
                
                this.ticketActualId = response.data.id;
                
                // Recalcular conteo de subtotales
                this.subtotalCount = this.items.filter(item => item.tipo === 'subtotal').length;
                
                // Recalcular totales con la nueva lógica
                this.granTotal = this.calculateGranTotal();
                this.updatePapel();
                
                this.cerrarModal('modalCargar');
                alert('Ticket #' + ticketId + ' cargado');
            }
        } catch (error) {
            console.error('Error completo:', error);
            alert('Error al cargar ticket: ' + error.message);
        }
    }
    
    async generarPDF() {
        if (this.items.length === 0) {
            alert('No hay items para imprimir');
            return;
        }
        
        // Validar que granTotal esté calculado
        if (typeof this.granTotal !== 'number' || isNaN(this.granTotal)) {
            this.granTotal = this.calculateGranTotal();
        }
        
        try {
            // Preparar datos
            const data = {
                items: this.items,
                total: parseFloat(this.granTotal.toFixed(2)),
                notas: ''
            };
            
            // Crear FormData
            const formData = new FormData();
            formData.append('json_data', JSON.stringify(data));
            
            // Enviar con fetch
            const response = await fetch('generar_pdf.php', {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                throw new Error('Error en el servidor: ' + response.status);
            }
            
            // Obtener el PDF como blob
            const blob = await response.blob();
            
            // Verificar que sea un PDF
            if (blob.type !== 'application/pdf') {
                const text = await blob.text();
                throw new Error('Respuesta del servidor: ' + text.substring(0, 200));
            }
            
            // Crear nombre del archivo
            const filename = 'ticket_' + Date.now() + '.pdf';
            
            // Detectar si tiene Web Share API (móviles modernos)
            if (navigator.share && navigator.canShare) {
                const file = new File([blob], filename, { type: 'application/pdf' });
                
                if (navigator.canShare({ files: [file] })) {
                    // Mostrar opciones: Ver, Descargar o Compartir
                    this.mostrarOpcionesPDF(blob, file, filename);
                    return;
                }
            }
            
            // Fallback: Abrir y ofrecer descarga
            const url = window.URL.createObjectURL(blob);
            
            // Intentar abrir en nueva ventana
            const win = window.open(url, '_blank');
            
            // Si no se abrió o estamos en móvil, ofrecer descarga
            if (!win || /iPhone|iPad|iPod|Android/i.test(navigator.userAgent)) {
                this.descargarPDF(blob, filename);
            }
            
            // Limpiar URL después de 1 minuto
            setTimeout(() => {
                window.URL.revokeObjectURL(url);
            }, 60000);
            
        } catch (error) {
            console.error('Error al generar PDF:', error);
            alert('Error al generar PDF: ' + error.message);
        }
    }
    
    mostrarOpcionesPDF(blob, file, filename) {
        // Crear modal con opciones
        const modal = document.createElement('div');
        modal.className = 'modal active';
        modal.innerHTML = `
            <div class="modal-content" style="max-width: 350px;">
                <div class="modal-header">
                    <h2>PDF Generado</h2>
                    <button class="btn-close" onclick="this.closest('.modal').remove()">&times;</button>
                </div>
                <div style="padding: 10px 0;">
                    <p style="text-align: center; margin-bottom: 15px;">¿Qué deseas hacer con el ticket?</p>
                    
                    <button class="btn-accion" id="btnVerPDF" style="width: 100%; margin-bottom: 8px; background: #2196F3;">
                        👁️ Ver PDF
                    </button>
                    
                    <button class="btn-accion" id="btnDescargarPDF" style="width: 100%; margin-bottom: 8px; background: #4CAF50;">
                        💾 Descargar
                    </button>
                    
                    <button class="btn-accion" id="btnCompartirPDF" style="width: 100%; margin-bottom: 8px; background: #FF9800;">
                        📤 Compartir
                    </button>
                    
                    <button class="btn-accion" id="btnCancelar" style="width: 100%; background: #9E9E9E;">
                        ✖️ Cancelar
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Ver PDF
        document.getElementById('btnVerPDF').addEventListener('click', () => {
            const url = window.URL.createObjectURL(blob);
            window.open(url, '_blank');
            modal.remove();
        });
        
        // Descargar PDF
        document.getElementById('btnDescargarPDF').addEventListener('click', () => {
            this.descargarPDF(blob, filename);
            modal.remove();
        });
        
        // Compartir PDF
        document.getElementById('btnCompartirPDF').addEventListener('click', async () => {
            try {
                await navigator.share({
                    files: [file],
                    title: 'Ticket TiraSuma',
                    text: 'Ticket de caja registradora'
                });
                modal.remove();
            } catch (error) {
                if (error.name !== 'AbortError') {
                    alert('Error al compartir: ' + error.message);
                }
            }
        });
        
        // Cancelar
        document.getElementById('btnCancelar').addEventListener('click', () => {
            modal.remove();
        });
        
        // Click fuera del modal
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
            }
        });
    }
    
    descargarPDF(blob, filename) {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => {
            window.URL.revokeObjectURL(url);
        }, 100);
    }
    
    nuevoTicket() {
        if (this.items.length > 0) {
            if (!confirm('¿Desea iniciar un nuevo ticket? Se perderán los datos actuales si no los ha guardado.')) {
                return;
            }
        }
        
        this.items = [];
        this.displayValue = '';
        this.granTotal = 0;
        this.subtotalCount = 0;
        this.ticketActualId = null;
        this.updateTotalsAndUI();
    }
    
    cerrarModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }
    
    async apiCall(url, data = null, method = 'POST') {
        const options = {
            method: method,
            headers: {}
        };
        
        if (method === 'POST' && data) {
            const formData = new FormData();
            for (let key in data) {
                formData.append(key, data[key]);
            }
            options.body = formData;
        }
        
        const response = await fetch(url, options);
        if (!response.ok) {
            throw new Error('Error en la petición: ' + response.statusText);
        }
        
        return await response.json();
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.app = new TiraSuma();
    
    // Registrar Service Worker para PWA
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('./service-worker.js')
            .then(registration => {
                console.log('Service Worker registrado:', registration);
            })
            .catch(error => {
                console.log('Error al registrar Service Worker:', error);
            });
    }
});
