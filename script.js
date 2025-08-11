// --- Simulador de Préstamos ---
console.log('🚀 Script principal cargando...');

const montoSlider = document.getElementById('montoSlider');
const plazoSlider = document.getElementById('plazoSlider');
const tasaSlider = document.getElementById('tasaSlider');
const montoValor = document.getElementById('montoValor');
const plazoValor = document.getElementById('plazoValor');
const tasaValor = document.getElementById('tasaValor');
const pagoMensual = document.getElementById('pagoMensual');

// ===== FUNCIONES GLOBALES PARA FORMULARIOS DE FACTURACIÓN DE SERVICIOS =====

// Función para abrir formulario de transferencias
function abrirFormularioTransferencias() {
    console.log('=== FUNCIÓN EJECUTADA: abrirFormularioTransferencias ===');
    console.log('Cerrando modales...');
    cerrarModales(); // Cerrar todos los modales primero
    
    console.log('Buscando formulario de transferencias...');
    const formularioModal = document.getElementById('formulario-transferencias');
    console.log('Formulario encontrado:', formularioModal);
    
    if (formularioModal) {
        console.log('Abriendo formulario...');
        formularioModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Establecer fecha actual por defecto
        const fechaInput = document.getElementById('fecha_transferencia');
        if (fechaInput) {
            fechaInput.value = new Date().toISOString().split('T')[0];
            console.log('Fecha establecida:', fechaInput.value);
        } else {
            console.error('No se encontró el campo de fecha');
        }
        
        console.log('✅ Formulario de transferencias abierto exitosamente');
    } else {
        console.error('❌ No se encontró el formulario de transferencias');
        console.log('Elementos con ID formulario-transferencias:', document.querySelectorAll('#formulario-transferencias'));
    }
}

// Función para cerrar formulario de transferencias
function cerrarFormularioTransferencias() {
    cerrarModales();
    mostrarModal('servicios-modal');
}

// Función global para cerrar modales
function cerrarModales() {
    console.log('🔒 Cerrando todos los modales...');
    const modales = document.querySelectorAll('.modal');
    console.log('Modales encontrados:', modales.length);
    
    modales.forEach((modal, index) => {
        console.log(`Cerrando modal ${index + 1}:`, modal.id || 'sin ID');
        modal.style.display = 'none';
    });
    
    document.body.style.overflow = 'auto';
    console.log('✅ Todos los modales cerrados');
}

// Función global para mostrar modal
function mostrarModal(id) {
    console.log('🔓 Intentando mostrar modal:', id);
    const modal = document.getElementById(id);
    console.log('Modal encontrado:', modal);
    
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        console.log('✅ Modal mostrado:', id);
    } else {
        console.error('❌ No se encontró el modal:', id);
    }
}

// Test de funciones disponibles
console.log('🧪 TEST: Verificando funciones disponibles...');
console.log('abrirFormularioTransferencias disponible:', typeof abrirFormularioTransferencias);
console.log('abrirFormularioPagoServicios disponible:', typeof abrirFormularioPagoServicios);
console.log('abrirFormularioEstadoCuenta disponible:', typeof abrirFormularioEstadoCuenta);
console.log('cerrarModales disponible:', typeof cerrarModales);
console.log('mostrarModal disponible:', typeof mostrarModal);
console.log('🧪 TEST COMPLETADO');

// Asegurar que las funciones estén disponibles cuando se cargue el DOM
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOM cargado, verificando funciones...');
    
    // Verificar que las funciones estén disponibles globalmente
    if (typeof window.abrirFormularioTransferencias === 'undefined') {
        console.log('🔧 Haciendo funciones disponibles globalmente...');
        window.abrirFormularioTransferencias = abrirFormularioTransferencias;
        window.abrirFormularioPagoServicios = abrirFormularioPagoServicios;
        window.abrirFormularioEstadoCuenta = abrirFormularioEstadoCuenta;
        window.cerrarModales = cerrarModales;
        window.mostrarModal = mostrarModal;
    }
    
    console.log('✅ Funciones verificadas y disponibles');
});

// Función para abrir formulario de pago de servicios
function abrirFormularioPagoServicios() {
    console.log('=== FUNCIÓN EJECUTADA: abrirFormularioPagoServicios ===');
    console.log('Cerrando modales...');
    cerrarModales(); // Cerrar todos los modales primero
    
    console.log('Buscando formulario de pago de servicios...');
    const formularioModal = document.getElementById('formulario-pago-servicios');
    console.log('Formulario encontrado:', formularioModal);
    
    if (formularioModal) {
        console.log('Abriendo formulario...');
        formularioModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Establecer fecha actual por defecto
        const fechaInput = document.getElementById('fecha_pago');
        if (fechaInput) {
            fechaInput.value = new Date().toISOString().split('T')[0];
            console.log('Fecha establecida:', fechaInput.value);
        } else {
            console.error('No se encontró el campo de fecha');
        }
        
        console.log('✅ Formulario de pago de servicios abierto exitosamente');
    } else {
        console.error('❌ No se encontró el formulario de pago de servicios');
        console.log('Elementos con ID formulario-pago-servicios:', document.querySelectorAll('#formulario-pago-servicios'));
    }
}

// Función para cerrar formulario de pago de servicios
function cerrarFormularioPagoServicios() {
    cerrarModales();
    mostrarModal('servicios-modal');
}

// Función para abrir formulario de estado de cuenta
function abrirFormularioEstadoCuenta() {
    console.log('=== FUNCIÓN EJECUTADA: abrirFormularioEstadoCuenta ===');
    console.log('Cerrando modales...');
    cerrarModales(); // Cerrar todos los modales primero
    
    console.log('Buscando formulario de estado de cuenta...');
    const formularioModal = document.getElementById('formulario-estado-cuenta');
    console.log('Formulario encontrado:', formularioModal);
    
    if (formularioModal) {
        console.log('Abriendo formulario...');
        formularioModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Establecer fecha actual por defecto
        const fechaInput = document.getElementById('fecha_estado');
        if (fechaInput) {
            fechaInput.value = new Date().toISOString().split('T')[0];
            console.log('Fecha establecida:', fechaInput.value);
        } else {
            console.error('No se encontró el campo de fecha');
        }
        
        console.log('✅ Formulario de estado de cuenta abierto exitosamente');
    } else {
        console.error('❌ No se encontró el formulario de estado de cuenta');
        console.log('Elementos con ID formulario-estado-cuenta:', document.querySelectorAll('#formulario-estado-cuenta'));
    }
}

// Función para cerrar formulario de estado de cuenta
function cerrarFormularioEstadoCuenta() {
    cerrarModales();
    mostrarModal('servicios-modal');
}

// Función para cerrar el formulario actual
function cerrarFormularioActual() {
    const formularios = [
        'formulario-transferencias',
        'formulario-pago-servicios',
        'formulario-estado-cuenta'
    ];
    
    formularios.forEach(id => {
        const modal = document.getElementById(id);
        if (modal && modal.style.display === 'flex') {
            modal.style.display = 'none';
        }
    });
}

// Función para cerrar el modal de factura
function closeModal() {
    document.getElementById('facturaModal').style.display = 'none';
}

// Función para imprimir la factura
function imprimirFactura() {
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Factura J-Bank</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .factura-header { text-align: center; margin-bottom: 20px; }
                .factura-logo { max-width: 100px; }
                .factura-title { color: #002B5C; font-size: 24px; }
                .info-section { margin-bottom: 20px; }
                .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
                .info-label { font-weight: bold; }
                .conceptos-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                .conceptos-table th, .conceptos-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .conceptos-table th { background: #002B5C; color: white; }
                .total-row { background: #002B5C !important; color: white; font-weight: bold; }
                .factura-footer { text-align: center; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ddd; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            ${document.getElementById('facturaContent').innerHTML}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

// Función para descargar la factura en HTML
function descargarFactura() {
    if (!window.facturaData) return;
    
    const htmlContent = `
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Factura ${window.facturaData.numero} - J-Bank</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    max-width: 800px; 
                    margin: 0 auto; 
                    padding: 20px;
                    background: white;
                }
                .factura-header { 
                    text-align: center; 
                    margin-bottom: 2rem; 
                    padding-bottom: 1rem; 
                    border-bottom: 3px solid #002B5C; 
                }
                .factura-logo { 
                    max-width: 150px; 
                    height: auto; 
                    margin-bottom: 1rem; 
                }
                .factura-title { 
                    font-size: 2rem; 
                    color: #002B5C; 
                    margin: 0; 
                }
                .factura-subtitle { 
                    color: #0077b6; 
                    font-size: 1.1rem; 
                    margin: 0.5rem 0; 
                }
                .factura-info { 
                    display: grid; 
                    grid-template-columns: 1fr 1fr; 
                    gap: 2rem; 
                    margin-bottom: 2rem; 
                }
                .info-section h3 { 
                    color: #002B5C; 
                    border-bottom: 2px solid #0077b6; 
                    padding-bottom: 0.5rem; 
                    margin-bottom: 1rem; 
                }
                .info-row { 
                    display: flex; 
                    justify-content: space-between; 
                    margin-bottom: 0.5rem; 
                }
                .info-label { 
                    font-weight: bold; 
                    color: #0077b6; 
                }
                .conceptos-table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin: 2rem 0; 
                }
                .conceptos-table th { 
                    background: #002B5C; 
                    color: white; 
                    padding: 1rem; 
                    text-align: left; 
                }
                .conceptos-table td { 
                    padding: 1rem; 
                    border-bottom: 1px solid #ddd; 
                }
                .conceptos-table tr:nth-child(even) { 
                    background: #f8f9fa; 
                }
                .total-row { 
                    background: #002B5C !important; 
                    color: white; 
                    font-weight: bold; 
                }
                .factura-footer { 
                    text-align: center; 
                    margin-top: 2rem; 
                    padding-top: 1rem; 
                    border-top: 1px solid #ddd; 
                    color: #666; 
                }
                @media print {
                    body { margin: 0; padding: 15px; }
                    .factura-header { page-break-after: avoid; }
                }
            </style>
        </head>
        <body>
            ${window.facturaData.html}
        </body>
        </html>
    `;
    
    const blob = new Blob([htmlContent], { type: 'text/html' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `factura_${window.facturaData.numero}_${window.facturaData.fecha}.html`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

// Función para generar factura de servicio
function generarFacturaServicio(form, tipoServicio) {
    const formData = new FormData(form);
    
    // Agregar tipo de servicio
    formData.append('tipo_servicio_factura', tipoServicio);
    
    // Mostrar indicador de carga
    const btnGenerar = form.querySelector('.btn-generar-factura');
    const originalText = btnGenerar.innerHTML;
    btnGenerar.innerHTML = '⏳ Generando...';
    btnGenerar.disabled = true;
    
    fetch('generar_factura_servicios.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mostrar factura en el modal
            document.getElementById('facturaContent').innerHTML = data.html;
            document.getElementById('facturaModal').style.display = 'block';
            
            // Cerrar formulario de servicio
            cerrarFormularioActual();
            
            // Guardar datos para descarga
            window.facturaData = {
                html: data.html,
                numero: data.numero_factura,
                fecha: new Date().toISOString().split('T')[0]
            };
            
            // Mostrar mensaje de éxito
            alert('Factura generada exitosamente: ' + data.numero_factura);
        } else {
            alert('Error: ' + (data.error || 'No se pudo generar la factura'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al generar la factura. Por favor, intente nuevamente.');
    })
    .finally(() => {
        // Restaurar botón
        btnGenerar.innerHTML = originalText;
        btnGenerar.disabled = false;
    });
}

// Cerrar modal al hacer clic fuera de él
window.onclick = function(event) {
    const modal = document.getElementById('facturaModal');
    if (event.target === modal) {
        closeModal();
    }
}

function calcularPrestamo() {
    const monto = parseFloat(montoSlider.value);
    const plazo = parseFloat(plazoSlider.value);
    const tasaAnual = parseFloat(tasaSlider.value) / 100;
    const tasaMensual = tasaAnual / 12;

    let pago = 0;
    let totalInteres = 0;
    let totalPagar = 0;

    if (tasaMensual > 0) {
        pago = monto * (tasaMensual * Math.pow(1 + tasaMensual, plazo)) / (Math.pow(1 + tasaMensual, plazo) - 1);
        totalPagar = pago * plazo;
        totalInteres = totalPagar - monto;
    } else {
        pago = monto / plazo;
        totalPagar = monto;
        totalInteres = 0;
    }
    
    montoValor.textContent = `L ${monto.toLocaleString('es-HN')}`;
    plazoValor.textContent = `${plazo} meses`;
    tasaValor.textContent = `${(tasaAnual * 100).toFixed(1)}%`;
    pagoMensual.innerHTML = `
        <strong>Pago mensual estimado:</strong> L ${pago.toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
        <br>
        <small>Total a pagar: L ${totalPagar.toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</small>
        <br>
        <small>Interés total: L ${totalInteres.toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</small>
    `;
}

if(montoSlider && plazoSlider && tasaSlider) {
    montoSlider.addEventListener('input', calcularPrestamo);
    plazoSlider.addEventListener('input', calcularPrestamo);
    tasaSlider.addEventListener('input', calcularPrestamo);
    calcularPrestamo();
}

// --- Simulador de Ahorro ---
const ahorroSlider = document.getElementById('ahorroSlider');
const mesesSlider = document.getElementById('mesesSlider');
const ahorroValor = document.getElementById('ahorroValor');
const mesesValor = document.getElementById('mesesValor');
const totalAhorro = document.getElementById('totalAhorro');

function calcularAhorro() {
    const ahorroMensual = parseFloat(ahorroSlider.value);
    const meses = parseFloat(mesesSlider.value);
    const tasaAnual = 0.05; // 5% de interés anual
    const tasaMensual = tasaAnual / 12;
    
    let total = 0;
    let interesGanado = 0;
    
    if (tasaMensual > 0) {
        // Fórmula para calcular el valor futuro de una serie de pagos
        total = ahorroMensual * ((Math.pow(1 + tasaMensual, meses) - 1) / tasaMensual);
        interesGanado = total - (ahorroMensual * meses);
    } else {
        total = ahorroMensual * meses;
        interesGanado = 0;
    }
    
    ahorroValor.textContent = `L ${ahorroMensual.toLocaleString('es-HN')}`;
    mesesValor.textContent = `${meses}`;
    totalAhorro.innerHTML = `
        <strong>Total estimado:</strong> L ${total.toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
        <br>
        <small>Interés ganado: L ${interesGanado.toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</small>
    `;
}

if(ahorroSlider && mesesSlider) {
    ahorroSlider.addEventListener('input', calcularAhorro);
    mesesSlider.addEventListener('input', calcularAhorro);
    calcularAhorro();
}

// --- Carrusel de Testimonios (manual y auto) ---
// (Reemplazado por animación con requestAnimationFrame para mayor suavidad)
document.addEventListener('DOMContentLoaded', function() {
    const carrusel = document.querySelector('.testimonios-carrusel');
    let animationFrameId; // Para almacenar el ID del requestAnimationFrame
    let isHovering = false;
    const scrollSpeed = 0.1; // Ajusta este valor para controlar la velocidad (píxeles por frame)

    if (carrusel) {
        function animateScroll() {
            if (!isHovering) {
                // Desplazar el carrusel
                carrusel.scrollLeft += scrollSpeed;

                // Si llega al final, volver al principio suavemente
                // Se verifica si el scrollLeft es mayor o igual que el scrollWidth (contenido total) menos el offsetWidth (área visible)
                // Se resta 1 o un valor pequeño para manejar posibles subpíxeles o redondeos
                if (carrusel.scrollLeft + carrusel.offsetWidth >= carrusel.scrollWidth - 5) {
                    carrusel.scrollLeft = 0; // Vuelve al inicio instantáneamente para la repetición infinita
                }
            }
            animationFrameId = requestAnimationFrame(animateScroll);
        }

        function startAutoScroll() {
            if (!animationFrameId) {
                animateScroll(); // Inicia la animación
            }
        }

        function stopAutoScroll() {
            if (animationFrameId) {
                cancelAnimationFrame(animationFrameId);
                animationFrameId = null; // Reiniciar ID
            }
        }

        carrusel.addEventListener('mouseenter', () => { isHovering = true; stopAutoScroll(); });
        carrusel.addEventListener('mouseleave', () => { isHovering = false; startAutoScroll(); });

        startAutoScroll(); // Iniciar el carrusel al cargar la página
    }

    // Botones de productos destacados
    document.getElementById('btn-solicitar-tarjeta')?.addEventListener('click', function() {
        mostrarModal('modal-tarjeta');
    });
    document.getElementById('btn-abrir-cuenta')?.addEventListener('click', function() {
        mostrarModal('modal-cuenta');
    });
    document.getElementById('btn-activar-banca')?.addEventListener('click', function() {
        mostrarModal('modal-banca');
    });
    document.getElementById('btn-simular-credito')?.addEventListener('click', function() {
        mostrarModal('modal-credito');
    });

    // Modales y formularios
    // Las funciones mostrarModal y cerrarModales están definidas globalmente arriba
    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', cerrarModales);
    });
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) cerrarModales();
        });
    });
    // Simulador de crédito en el modal
    const formCredito = document.getElementById('form-credito');
    const resultadoCuota = document.getElementById('resultado-cuota');
    if (formCredito && resultadoCuota) {
        function calcularCuota() {
            const monto = parseFloat(formCredito.elements[0].value) || 0;
            const plazo = parseFloat(formCredito.elements[1].value) || 1;
            const ingresos = parseFloat(formCredito.elements[2].value) || 0;
            const tasa = 0.15 / 12; // 15% anual ejemplo
            let cuota = 0;
            if (tasa > 0) {
                cuota = monto * (tasa * Math.pow(1 + tasa, plazo)) / (Math.pow(1 + tasa, plazo) - 1);
            } else {
                cuota = monto / plazo;
            }
            resultadoCuota.innerHTML = monto && plazo ? `<strong>Cuota mensual estimada:</strong> L ${cuota.toLocaleString('es-HN', {minimumFractionDigits:2, maximumFractionDigits:2})}` : '';
        }
        formCredito.elements[0].addEventListener('input', calcularCuota);
        formCredito.elements[1].addEventListener('input', calcularCuota);
        formCredito.elements[2].addEventListener('input', calcularCuota);
        formCredito.addEventListener('submit', async function(e) {
            e.preventDefault(); // Evitar el envío de formulario tradicional

            const form = e.target;
            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                });

                const result = await response.text();
                alert(result); // Mostrar la respuesta del servidor

                if (response.ok) {
                    cerrarModales();
                    form.reset(); // Opcional: limpiar el formulario
                    calcularCuota(); // Recalcular para limpiar el resultado si el formulario se reinicia
                }
            } catch (error) {
                console.error('Error al enviar la solicitud de crédito:', error);
                alert('Hubo un problema al enviar la solicitud de crédito. Inténtalo de nuevo más tarde.');
            }
        });
    }
    document.getElementById('form-tarjeta')?.addEventListener('submit', async function(e) {
        e.preventDefault(); // Evitar el envío de formulario tradicional

        const form = e.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
            });

            const result = await response.text(); // O .json() si PHP devuelve JSON
            alert(result); // Mostrar la respuesta del servidor

            if (response.ok) {
                // Si la respuesta es exitosa (código 2xx), cerrar el modal
                cerrarModales();
                form.reset(); // Opcional: limpiar el formulario
            }
        } catch (error) {
            console.error('Error al enviar la solicitud:', error);
            alert('Hubo un problema al enviar la solicitud. Inténtalo de nuevo más tarde.');
        }
    });
    document.getElementById('form-cuenta')?.addEventListener('submit', async function(e) {
        e.preventDefault(); // Evitar el envío de formulario tradicional

        const form = e.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
            });

            const result = await response.text(); // O .json() si PHP devuelve JSON
            alert(result); // Mostrar la respuesta del servidor

            if (response.ok) {
                cerrarModales();
                form.reset();
            }
        } catch (error) {
            console.error('Error al enviar la solicitud:', error);
            alert('Hubo un problema al enviar la solicitud. Inténtalo de nuevo más tarde.');
        }
    });

    document.getElementById('form-transferencias')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
            });

            const result = await response.text();
            alert(result); 

            if (response.ok) {
                cerrarModales();
                form.reset();
            }
        } catch (error) {
            console.error('Error al enviar la transferencia:', error);
            alert('Hubo un problema al enviar la transferencia. Inténtalo de nuevo más tarde.');
        }
    });

    document.getElementById('form-pagos')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
            });

            const result = await response.text();
            alert(result); 

            if (response.ok) {
                cerrarModales();
                form.reset();
            }
        } catch (error) {
            console.error('Error al enviar el pago:', error);
            alert('Hubo un problema al enviar el pago. Inténtalo de nuevo más tarde.');
        }
    });

    // CHATBOT FUNCIONALIDAD
    const chatbot = {
        container: document.querySelector('.chatbot-container'),
        input: document.querySelector('.chatbot-input'),
        sendButton: document.querySelector('.chatbot-send'),
        messagesContainer: document.querySelector('.chatbot-messages'),
        minimizeButton: document.querySelector('.chatbot-minimize'),
        suggestionButtons: document.querySelectorAll('.chatbot-sugerencias button'),
        responses: {
            '¿Cómo abrir una cuenta?': 'Para abrir una cuenta, necesitas tu DNI, comprobante de domicilio y un monto inicial. Puedes hacerlo en línea o en sucursal.',
            'Consultar saldo': 'Puedes consultar tu saldo desde la app, banca en línea o en cualquier sucursal.',
            'Solicitar préstamo': 'Puedes simular tu préstamo en la web y luego enviar tu solicitud para iniciar el proceso.',
            'default': '¡Gracias por tu mensaje! Un asesor te contactará pronto o visita nuestras secciones para más información.'
        },
        init: function() {
            if (!this.container) return;
            this.setupEventListeners();
        },
        setupEventListeners: function() {
            if (this.sendButton) {
                this.sendButton.addEventListener('click', () => this.sendMessage());
            }
            if (this.input) {
                this.input.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        this.sendMessage();
                    }
                });
            }
            if (this.minimizeButton) {
                this.minimizeButton.addEventListener('click', () => this.toggleMinimize());
            }
            this.suggestionButtons.forEach(button => {
                button.addEventListener('click', () => {
                    this.input.value = button.textContent;
                    this.sendMessage();
                });
            });
        },
        sendMessage: function() {
            const message = this.input.value.trim();
            if (message) {
                this.addMessage(message, 'user');
                this.input.value = '';
                this.addTypingIndicator();
                setTimeout(() => {
                    this.removeTypingIndicator();
                    this.addMessage(this.getResponse(message), 'bot');
                }, 800);
            }
        },
        addMessage: function(text, type) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;
            messageDiv.textContent = text;
            this.messagesContainer.appendChild(messageDiv);
            this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
        },
        addTypingIndicator: function() {
            const typingDiv = document.createElement('div');
            typingDiv.className = 'message bot typing';
            typingDiv.textContent = 'Escribiendo...';
            this.messagesContainer.appendChild(typingDiv);
            this.messagesContainer.scrollTop = this.messagesContainer.scrollHeight;
        },
        removeTypingIndicator: function() {
            const typingIndicator = this.messagesContainer.querySelector('.typing');
            if (typingIndicator) typingIndicator.remove();
        },
        getResponse: function(message) {
            const lower = message.toLowerCase();
            for (let key in this.responses) {
                if (key !== 'default' && lower.includes(key.toLowerCase())) {
                    return this.responses[key];
                }
            }
            return '¡Gracias por tu mensaje! Nuestro asistente virtual está aprendiendo y pronto podrá responder más preguntas. Si necesitas ayuda urgente, contacta a un asesor.';
        },
        toggleMinimize: function() {
            this.container.classList.toggle('minimized');
            this.minimizeButton.textContent = this.container.classList.contains('minimized') ? '+' : '−';
        }
    };
    chatbot.init();
});

// --- Validación de formulario de contacto ---
const contactoForm = document.querySelector('.contacto-info form');
if(contactoForm) {
  contactoForm.addEventListener('submit', async function(e) {
    e.preventDefault(); // Evitar el envío de formulario tradicional

    const form = e.target;
    const formData = new FormData(form);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
      });

      const result = await response.text();
      alert(result); // Mostrar la respuesta del servidor

      if (response.ok) {
        form.reset(); // Limpiar el formulario si la solicitud fue exitosa
      }
    } catch (error) {
      console.error('Error al enviar el mensaje de contacto:', error);
      alert('Hubo un problema al enviar tu mensaje. Inténtalo de nuevo más tarde.');
    }
  });
}

// --- Dark mode (opcional, con tecla D) ---
document.addEventListener('keydown', function(e) {
  if(e.key.toLowerCase() === 'd') {
    document.body.classList.toggle('dark-mode');
  }
});

document.addEventListener('DOMContentLoaded', function() {
    // Manejo del menú desplegable
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            const content = this.querySelector('.dropdown-content');
            content.style.display = content.style.display === 'block' ? 'none' : 'block';
        });
    });

    // Cerrar menús desplegables al hacer clic fuera
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-content').forEach(content => {
            content.style.display = 'none';
        });
    });

    // Funcionalidad para los botones de inicio
    const botonesInicio = document.querySelectorAll('.btn-cta');
    botonesInicio.forEach(boton => {
        boton.addEventListener('click', function(e) {
            e.preventDefault();
            const accion = this.textContent.trim();
            
            switch(accion) {
                case 'Accede a tu cuenta':
                    mostrarModal('login-modal');
                    break;
                case 'Solicita un préstamo':
                    mostrarModal('prestamo-modal');
                    break;
                case 'Contáctanos':
                    document.querySelector('.contacto').scrollIntoView({ behavior: 'smooth' });
                    break;
            }
        });
    });

    // Funcionalidad para los enlaces del menú principal
    const menuLinks = document.querySelectorAll('.main-nav a');
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const seccion = this.textContent.trim();
            
            switch(seccion) {
                case 'Inicio':
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    break;
                case 'Productos':
                    document.querySelector('.productos').scrollIntoView({ behavior: 'smooth' });
                    break;
                case 'Servicios en línea':
                    mostrarModal('servicios-modal');
                    break;
                case 'Generar Factura':
                    window.location.href = 'formulario_factura.html';
                    break;
                case 'Atención al cliente':
                    document.querySelector('.contacto').scrollIntoView({ behavior: 'smooth' });
                    break;
                case 'Sobre nosotros':
                    mostrarModal('nosotros-modal');
                    break;
                case 'Seguridad':
                    document.querySelector('.seguridad').scrollIntoView({ behavior: 'smooth' });
                    break;
                case 'Noticias / Blog':
                    document.querySelector('.noticias').scrollIntoView({ behavior: 'smooth' });
                    break;
            }
        });
    });

    // Funcionalidad para el botón de accesibilidad
    const btnAccesibilidad = document.querySelector('.btn-accesibilidad');
    if (btnAccesibilidad) {
        btnAccesibilidad.addEventListener('click', function() {
            document.body.classList.toggle('modo-alto-contraste');
        });
    }

    // Funcionalidad para el selector de idioma
    const selectorIdioma = document.querySelector('.idioma');
    const translations = {
        'es': {
            'inicio': 'Inicio',
            'productos': 'Productos',
            'servicios_online': 'Servicios en línea',
            'atencion_cliente': 'Atención al cliente',
            'sobre_nosotros': 'Sobre nosotros',
            'seguridad': 'Seguridad',
            'noticias_blog': 'Noticias / Blog',
            'banca_online': 'Banca en línea',
            'hero_title': '¡Bienvenido a J-Bank!<br>Tu confianza, nuestro compromiso.',
            'hero_subtitle': 'Servicios financieros modernos, seguros y a tu alcance.',
            'access_account': 'Accede a tu cuenta',
            'request_loan': 'Solicita un préstamo',
            'contact_us': 'Contáctanos',
            'featured_products': 'Productos destacados',
            'savings_account': 'Cuenta de ahorro',
            'savings_account_desc': 'Tu dinero siempre disponible y generando intereses.',
            'more_info': 'Más información',
            'credit_card': 'Tarjeta de crédito',
            'credit_card_desc': 'Compra en todo el mundo y accede a promociones exclusivas.',
            'loans': 'Préstamos',
            'loans_desc': 'Solicita tu préstamo personal o hipotecario con tasas preferenciales.',
            'investments': 'Inversiones',
            'investments_desc': 'Haz crecer tu dinero con fondos mutuos y opciones flexibles.',
            'interactive_simulators': 'Simuladores Interactivos',
            'loan_simulator': 'Simulador de Préstamos',
            'amount': 'Monto:',
            'term': 'Plazo:',
            'rate': 'Tasa:',
            'estimated_monthly_payment': 'Pago mensual estimado:',
            'savings_simulator': 'Simulador de Ahorro',
            'monthly_savings': 'Ahorro mensual:',
            'months': 'Meses:',
            'estimated_total': 'Total estimado:',
            'virtual_assistant': 'Asistencia Virtual J-Bank',
            'app_download': 'Descarga nuestra app',
            'app_desc': 'Gestiona tus finanzas desde cualquier lugar. Disponible en Google Play y App Store.',
            'download_now': 'Descárgala ahora',
            'customer_testimonials': 'Lo que dicen nuestros clientes',
            'news_blog_section': 'Noticias y Blog',
            'security_trust': 'Seguridad y Confianza',
            'anti_fraud': 'Antifraude',
            'certifications': 'Certificaciones',
            'tips': 'Consejos',
            'transparency_fees': 'Transparencia y Tarifas',
            'product': 'Producto',
            'fee': 'Tarifa',
            'download': 'Descargar',
            'savings_account_fee': 'Cuenta de ahorro',
            'credit_card_fee': 'Tarjeta de crédito',
            'personal_loan_fee': 'Préstamo personal',
            'find_branch': 'Encuentra tu sucursal',
            'name': 'Nombre',
            'email': 'Correo',
            'message': 'Mensaje',
            'send': 'Enviar',
            'phone': '📞 Teléfono:',
            'legal_notice': 'Aviso legal',
            'policies': 'Políticas',
            'work_with_us': 'Trabaja con nosotros',
            'faq': 'FAQ',
            'copyright': '© 2025 J-Bank. Todos los derechos reservados.',
            'services_section_title': 'Todo lo que necesitas, en un solo banco',
            'credit_debit_cards': 'Tarjetas de crédito y débito',
            'credit_debit_cards_desc': 'Controla tus gastos y paga con confianza.',
            'savings_checking_accounts': 'Cuentas de ahorro y corriente',
            'savings_checking_accounts_desc': 'Ahorra inteligentemente o maneja tus pagos diarios.',
            'online_mobile_banking': 'Banca en línea y móvil',
            'online_mobile_banking_desc': 'Consulta saldos, paga servicios y transfiere desde donde estés.',
            'personal_loans_service': 'Préstamos personales',
            'personal_loans_service_desc': 'Haz realidad tus metas. Simula tu crédito ahora.',
            'why_choose_us_title': '¿Por qué elegirnos?',
            'security_guaranteed_title': 'Seguridad garantizada',
            'security_guaranteed_desc': 'Protegemos tu información y transacciones con la tecnología más avanzada.',
            'fast_processes_title': 'Procesos rápidos',
            'fast_processes_desc': 'Realiza tus gestiones bancarias de forma ágil y eficiente.',
            'personalized_support_title': 'Soporte personalizado',
            'personalized_support_desc': 'Nuestro equipo está listo para ayudarte con atención cercana y eficaz.',
            'accessible_anywhere_title': 'Accesible desde cualquier dispositivo',
            'accessible_anywhere_desc': 'Accede a tus servicios bancarios desde tu computadora, tablet o móvil.',
            'about_us_section_title': 'J-Bank: más de 10 años de confianza',
            'about_us_section_desc': 'Desde nuestra fundación en 2015, J-Bank se ha dedicado a ofrecer soluciones financieras innovadoras y seguras para individuos y empresas. Nuestra misión es impulsar el crecimiento económico y la estabilidad financiera de nuestros clientes a través de un servicio excepcional y productos a la medida. Con más de una década de experiencia, hemos construido una sólida reputación basada en la integridad, la transparencia y el compromiso con la comunidad.',
            'about_us_section_vision': 'Nuestra visión es ser el banco líder en innovación y sostenibilidad, adaptándonos constantemente a las necesidades cambiantes del mercado y superando las expectativas de nuestros clientes. Creemos en construir relaciones duraderas, basadas en la confianza y el respeto mutuo.',
            'our_values_title': 'Nuestros Valores',
            'value_innovation': 'Innovación: Buscamos soluciones creativas para un mundo en constante evolución.',
            'value_integrity': 'Integridad: Actuamos con honestidad y transparencia en todas nuestras operaciones.',
            'value_customer_focus': 'Foco en el Cliente: Nos esforzamos por entender y satisfacer las necesidades de cada cliente.',
            'value_social_responsibility': 'Responsabilidad Social: Contribuimos al bienestar de las comunidades donde operamos.',
            'send_button': 'Enviar',
            'address': '📍 Dirección:',
            'whatsapp': '📱 WhatsApp:',
            'login_title': 'Iniciar Sesión',
            'username_dni_placeholder': 'Usuario o DNI',
            'password_placeholder': 'Contraseña',
            'login_button': 'Ingresar',
            'forgot_password': '¿Olvidaste tu contraseña?',
            'loan_request_title': 'Solicitud de Préstamo',
            'full_name_placeholder': 'Nombre completo',
            'email_placeholder_modal': 'Correo electrónico',
            'phone_placeholder': 'Teléfono',
            'select_loan_type': 'Tipo de préstamo',
            'personal_loan_option': 'Préstamo Personal',
            'mortgage_loan_option': 'Préstamo Hipotecario',
            'auto_loan_option': 'Préstamo Auto',
            'amount_requested_placeholder': 'Monto solicitado',
            'term_months_placeholder': 'Plazo en meses',
            'submit_loan_request': 'Solicitar Préstamo',
            'online_services_title': 'Servicios en Línea',
            'transfers_title': 'Transferencias',
            'transfers_desc': 'Realiza transferencias entre cuentas propias o a terceros.',
            'access_button': 'Acceder',
            'bill_payment_title': 'Pago de Servicios',
            'bill_payment_desc': 'Paga tus servicios públicos y privados.',
            'account_statement_title': 'Estado de Cuenta',
            'account_statement_desc': 'Consulta tus movimientos y saldos.',
            'about_us_title': 'Sobre Nosotros',
            'about_us_desc': 'Somos una institución financiera comprometida con el desarrollo de nuestros clientes y el país.',
            'our_mission_title': 'Nuestra Misión',
            'our_mission_desc': 'Proporcionar soluciones financieras innovadoras y accesibles.',
            'our_vision_title': 'Nuestra Visión',
            'our_vision_desc': 'Ser el banco líder en innovación y servicio al cliente.',
            'online_status': 'En línea',
            'chatbot_input_placeholder': 'Escribe tu pregunta...',
            'chatbot_welcome': '¡Hola! Soy tu asistente virtual. ¿En qué puedo ayudarte hoy?',
            'how_to_open_account': '¿Cómo abrir una cuenta?',
            'check_balance': 'Consultar saldo',
            'request_loan_suggestion': 'Solicitar préstamo',
            'accessibility_btn_title': 'Accesibilidad',
            'banca_online_btn_title': 'Banca en línea',
            'services_section_title': 'Todo lo que necesitas, en un solo banco',
            'credit_debit_cards': 'Tarjetas de crédito y débito',
            'credit_debit_cards_desc': 'Controla tus gastos y paga con confianza.',
            'savings_checking_accounts': 'Cuentas de ahorro y corriente',
            'savings_checking_accounts_desc': 'Ahorra inteligentemente o maneja tus pagos diarios.',
            'online_mobile_banking': 'Banca en línea y móvil',
            'online_mobile_banking_desc': 'Consulta saldos, paga servicios y transfiere desde donde estés.',
            'personal_loans_service': 'Préstamos personales',
            'personal_loans_service_desc': 'Haz realidad tus metas. Simula tu crédito ahora.',
            'why_choose_us_title': '¿Por qué elegirnos?',
            'security_guaranteed_title': 'Seguridad garantizada',
            'security_guaranteed_desc': 'Protegemos tu información y transacciones con la tecnología más avanzada.',
            'fast_processes_title': 'Procesos rápidos',
            'fast_processes_desc': 'Realiza tus gestiones bancarias de forma ágil y eficiente.',
            'personalized_support_title': 'Soporte personalizado',
            'personalized_support_desc': 'Nuestro equipo está listo para ayudarte con atención cercana y eficaz.',
            'accessible_anywhere_title': 'Accesible desde cualquier dispositivo',
            'accessible_anywhere_desc': 'Accede a tus servicios bancarios desde tu computadora, tablet o móvil.',
            'testimonial_1': '"Interbank me ayudó a cumplir mis metas de ahorro. ¡Excelente atención!"',
            'testimonial_author_1': '- Ana López',
            'testimonial_2': '"La app es súper fácil de usar y muy segura."',
            'testimonial_author_2': '- Carlos Méndez',
            'testimonial_3': '"Solicité mi préstamo en minutos y sin complicaciones."',
            'testimonial_author_3': '- Sofía Ramírez',
            'news_1_title': 'Consejos para mejorar tu historial crediticio',
            'news_1_desc': 'Descubre cómo mantener un buen score y acceder a mejores productos financieros.',
            'news_2_title': '¡Nueva sucursal digital!',
            'news_2_desc': 'Ahora puedes hacer todos tus trámites desde casa, sin filas ni esperas.',
            'news_3_title': '¿Por qué invertir en fondos mutuos?',
            'news_3_desc': 'Te explicamos los beneficios y cómo empezar a invertir de forma segura.',
            'read_more': 'Leer más',
            'privacy_policy': 'Política de privacidad',
            'terms_conditions': 'Términos y condiciones',
            'quick_links_title': 'Enlaces rápidos',
            'services_link': 'Servicios',
            'loans_link': 'Préstamos',
            'contact_link': 'Contacto',
            'social_networks_title': 'Redes sociales',
            'privacy_notice': 'Aviso de privacidad',
            'online_security': 'Seguridad en línea',
            'copyright_new': 'Copyright © 2025 J-Bank',
        },
        'en': {
            'page_title': 'J-Bank - Your bank, your trust',
            'inicio': 'Home',
            'productos': 'Products',
            'servicios_online': 'Online Services',
            'atencion_cliente': 'Customer Service',
            'sobre_nosotros': 'About Us',
            'seguridad': 'Security',
            'noticias_blog': 'News / Blog',
            'banca_online': 'Online Banking',
            'hero_title': 'Welcome to J-Bank!<br>Your trust, our commitment.',
            'hero_subtitle': 'Modern, secure, and accessible financial services.',
            'access_account': 'Access your account',
            'request_loan': 'Request a loan',
            'contact_us': 'Contact Us',
            'featured_products': 'Featured Products',
            'savings_account': 'Savings Account',
            'savings_account_desc': 'Your money always available and earning interest.',
            'more_info': 'More Info',
            'credit_card': 'Credit Card',
            'credit_card_desc': 'Shop worldwide and access exclusive promotions.',
            'loans': 'Loans',
            'loans_desc': 'Apply for your personal or mortgage loan with preferential rates.',
            'investments': 'Investments',
            'investments_desc': 'Grow your money with mutual funds and flexible options.',
            'interactive_simulators': 'Interactive Simulators',
            'loan_simulator': 'Loan Simulator',
            'amount': 'Amount:',
            'term': 'Term:',
            'rate': 'Rate:',
            'estimated_monthly_payment': 'Estimated Monthly Payment:',
            'savings_simulator': 'Savings Simulator',
            'monthly_savings': 'Monthly Savings:',
            'months': 'Months:',
            'estimated_total': 'Estimated Total:',
            'virtual_assistant': 'J-Bank Virtual Assistant',
            'app_download': 'Download our App',
            'app_desc': 'Manage your finances from anywhere. Available on Google Play and App Store.',
            'download_now': 'Download now',
            'customer_testimonials': 'What our clients say',
            'news_blog_section': 'News and Blog',
            'security_trust': 'Security and Trust',
            'anti_fraud': 'Anti-Fraud',
            'certifications': 'Certifications',
            'tips': 'Tips',
            'transparency_fees': 'Transparency and Fees',
            'product': 'Product',
            'fee': 'Fee',
            'download': 'Download',
            'savings_account_fee': 'Savings Account',
            'credit_card_fee': 'Credit Card',
            'personal_loan_fee': 'Personal Loan',
            'find_branch': 'Find your branch',
            'name_placeholder': 'Name',
            'email_placeholder': 'Email',
            'message_placeholder': 'Message',
            'send_button': 'Send',
            'phone': '📞 Phone:',
            'email': '✉️ Email:',
            'address': '📍 Address:',
            'whatsapp': '📱 WhatsApp:',
            'legal_notice': 'Legal Notice',
            'policies': 'Policies',
            'work_with_us': 'Work with us',
            'faq': 'FAQ',
            'copyright': '2025 J-Bank. All rights reserved.',
            'login_title': 'Login',
            'username_dni_placeholder': 'Username or DNI',
            'password_placeholder': 'Password',
            'login_button': 'Login',
            'forgot_password': 'Forgot your password?',
            'loan_request_title': 'Loan Application',
            'full_name_placeholder': 'Full Name',
            'email_placeholder_modal': 'Email Address',
            'phone_placeholder': 'Phone',
            'select_loan_type': 'Loan type',
            'personal_loan_option': 'Personal Loan',
            'mortgage_loan_option': 'Mortgage Loan',
            'auto_loan_option': 'Auto Loan',
            'amount_requested_placeholder': 'Amount requested',
            'term_months_placeholder': 'Term in months',
            'submit_loan_request': 'Submit Loan Request',
            'online_services_title': 'Online Services',
            'transfers_title': 'Transfers',
            'transfers_desc': 'Perform transfers between your own accounts or to third parties.',
            'access_button': 'Access',
            'bill_payment_title': 'Bill Payment',
            'bill_payment_desc': 'Pay your public and private services.',
            'account_statement_title': 'Account Statement',
            'account_statement_desc': 'Check your movements and balances.',
            'about_us_title': 'About Us',
            'about_us_desc': 'We are a financial institution committed to the development of our clients and the country.',
            'our_mission_title': 'Our Mission',
            'our_mission_desc': 'Provide innovative and accessible financial solutions.',
            'our_vision_title': 'Our Vision',
            'our_vision_desc': 'Be the leading bank in innovation and customer service.',
            'online_status': 'Online',
            'chatbot_input_placeholder': 'Type your question...',
            'chatbot_welcome': 'Hi! I am your virtual assistant. How can I help you today?',
            'how_to_open_account': 'How to open an account?',
            'check_balance': 'Check balance',
            'request_loan_suggestion': 'Request loan',
            'accessibility_btn_title': 'Accessibility',
            'banca_online_btn_title': 'Online Banking',
            'services_section_title': 'Everything you need, in one bank',
            'credit_debit_cards': 'Credit and Debit Cards',
            'credit_debit_cards_desc': 'Control your expenses and pay with confidence.',
            'savings_checking_accounts': 'Savings and Checking Accounts',
            'savings_checking_accounts_desc': 'Save smartly or manage your daily payments.',
            'online_mobile_banking': 'Online and Mobile Banking',
            'online_mobile_banking_desc': 'Check balances, pay services, and transfer from anywhere.',
            'personal_loans_service': 'Personal Loans',
            'personal_loans_service_desc': 'Make your goals a reality. Simulate your credit now.',
            'why_choose_us_title': 'Why choose us?',
            'security_guaranteed_title': 'Security guaranteed',
            'security_guaranteed_desc': 'We protect your information and transactions with the most advanced technology.',
            'fast_processes_title': 'Fast processes',
            'fast_processes_desc': 'Perform your banking transactions quickly and efficiently.',
            'personalized_support_title': 'Personalized support',
            'personalized_support_desc': 'Our team is ready to help you with close and effective attention.',
            'accessible_anywhere_title': 'Accessible from any device',
            'accessible_anywhere_desc': 'Access your banking services from your computer, tablet or mobile.',
            'testimonial_1': '"Interbank helped me achieve my savings goals. Excellent service!"',
            'testimonial_author_1': '- Ana López',
            'testimonial_2': '"The app is super easy to use and very secure."',
            'testimonial_author_2': '- Carlos Méndez',
            'testimonial_3': '"I applied for my loan in minutes and without complications."',
            'testimonial_author_3': '- Sofía Ramírez',
            'news_1_title': 'Tips to improve your credit history',
            'news_1_desc': 'Discover how to maintain a good score and access better financial products.',
            'news_2_title': 'New digital branch!',
            'news_2_desc': 'Now you can do all your procedures from home, without queues or waits.',
            'news_3_title': 'Why invest in mutual funds?',
            'news_3_desc': 'We explain the benefits and how to start investing safely.',
            'read_more': 'Read more',
            'privacy_policy': 'Privacy Policy',
            'terms_conditions': 'Terms and Conditions',
            'quick_links_title': 'Quick Links',
            'services_link': 'Services',
            'loans_link': 'Loans',
            'contact_link': 'Contact',
            'social_networks_title': 'Social Networks',
            'privacy_notice': 'Privacy Notice',
            'online_security': 'Online Security',
            'copyright_new': 'Copyright © 2025 J-Bank',
        }
    };

    function setLanguage(lang) {
        document.querySelectorAll('[data-translate-key]').forEach(element => {
            const key = element.getAttribute('data-translate-key');
            if (translations[lang] && translations[lang][key]) {
                element.innerHTML = translations[lang][key];
            }
        });

        // Actualizar placeholders y títulos
        document.querySelector('.chatbot-input').placeholder = lang === 'es' ? 'Escribe tu pregunta...' : 'Type your question...';
        document.querySelector('.contacto input[placeholder="Nombre"]').placeholder = lang === 'es' ? 'Nombre' : 'Name';
        document.querySelector('.contacto input[placeholder="Correo"]').placeholder = lang === 'es' ? 'Correo' : 'Email';
        document.querySelector('.contacto textarea[placeholder="Mensaje"]').placeholder = lang === 'es' ? 'Mensaje' : 'Message';
        document.querySelector('.contacto button[type="submit"]').textContent = lang === 'es' ? 'Enviar' : 'Send';

        // Actualizar el título de la página
        document.title = lang === 'es' ? 'J-Bank - Tu banco, tu confianza' : 'J-Bank - Your bank, your trust';

        // Actualizar textos específicos que no son fáciles de generalizar con data-translate-key
        document.querySelector('.chatbot-title h3').textContent = translations[lang]['virtual_assistant'];
        document.querySelector('.chatbot-status').textContent = lang === 'es' ? 'En línea' : 'Online';
        document.querySelector('.btn-accesibilidad').title = lang === 'es' ? 'Accesibilidad' : 'Accessibility';
        document.querySelector('.btn-login').title = lang === 'es' ? 'Banca en línea' : 'Online Banking';

        // Actualizar simuladores (manteniendo L como moneda)
        // No es necesario actualizar los textos de los simuladores si ya están en español/inglés estático o se calculan
        // Simplemente asegurarnos que la moneda se mantenga en L
        calcularPrestamo();
        calcularAhorro();
    }

    if (selectorIdioma) {
        selectorIdioma.addEventListener('change', function() {
            setLanguage(this.value);
        });
        // Establecer el idioma inicial basado en la selección por defecto o localStorage
        setLanguage(selectorIdioma.value);
    }



    // Simulador de crédito en el modal
    const formCredito = document.getElementById('form-credito');
    const resultadoCuota = document.getElementById('resultado-cuota');
    if (formCredito && resultadoCuota) {
        function calcularCuota() {
            const monto = parseFloat(formCredito.elements[0].value) || 0;
            const plazo = parseFloat(formCredito.elements[1].value) || 1;
            const ingresos = parseFloat(formCredito.elements[2].value) || 0;
            const tasa = 0.15 / 12; // 15% anual ejemplo
            let cuota = 0;
            if (tasa > 0) {
                cuota = monto * (tasa * Math.pow(1 + tasa, plazo)) / (Math.pow(1 + tasa, plazo) - 1);
            } else {
                cuota = monto / plazo;
            }
            resultadoCuota.innerHTML = monto && plazo ? `<strong>Cuota mensual estimada:</strong> L ${cuota.toLocaleString('es-HN', {minimumFractionDigits:2, maximumFractionDigits:2})}` : '';
        }
        formCredito.elements[0].addEventListener('input', calcularCuota);
        formCredito.elements[1].addEventListener('input', calcularCuota);
        formCredito.elements[2].addEventListener('input', calcularCuota);
        formCredito.addEventListener('submit', async function(e) {
            e.preventDefault(); // Evitar el envío de formulario tradicional

            const form = e.target;
            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                });

                const result = await response.text();
                alert(result); // Mostrar la respuesta del servidor

                if (response.ok) {
                    cerrarModales();
                    form.reset(); // Opcional: limpiar el formulario
                    calcularCuota(); // Recalcular para limpiar el resultado si el formulario se reinicia
                }
            } catch (error) {
                console.error('Error al enviar la solicitud de crédito:', error);
                alert('Hubo un problema al enviar la solicitud de crédito. Inténtalo de nuevo más tarde.');
            }
        });
    }

    // Formularios de tarjeta y cuenta
    document.getElementById('form-tarjeta')?.addEventListener('submit', async function(e) {
        e.preventDefault(); // Evitar el envío de formulario tradicional

        const form = e.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
            });

            const result = await response.text(); // O .json() si PHP devuelve JSON
            alert(result); // Mostrar la respuesta del servidor

            if (response.ok) {
                // Si la respuesta es exitosa (código 2xx), cerrar el modal
                cerrarModales();
                form.reset(); // Opcional: limpiar el formulario
            }
        } catch (error) {
            console.error('Error al enviar la solicitud:', error);
            alert('Hubo un problema al enviar la solicitud. Inténtalo de nuevo más tarde.');
        }
    });
    document.getElementById('form-cuenta')?.addEventListener('submit', async function(e) {
        e.preventDefault(); // Evitar el envío de formulario tradicional

        const form = e.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
            });

            const result = await response.text();
            alert(result); // Mostrar la respuesta del servidor

            if (response.ok) {
                cerrarModales();
                form.reset(); // Opcional: limpiar el formulario
            }
        } catch (error) {
            console.error('Error al enviar la solicitud de cuenta:', error);
            alert('Hubo un problema al enviar la solicitud de cuenta. Inténtalo de nuevo más tarde.');
        }
    });

    // Calcular al cargar la página
    calcularPrestamo();
    calcularAhorro();

    // Funcionalidad para los enlaces del nuevo footer
    const footerLinks = document.querySelectorAll('.footer-new-links a');
    footerLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');

            if (targetId === '#hero') {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else if (targetId === '#servicios-modal') {
                mostrarModal('servicios-modal');
            } else if (targetId === '#prestamo-modal') {
                mostrarModal('prestamo-modal');
            } else if (targetId === '#contacto') {
                document.querySelector('.contacto').scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // ===== FUNCIONES PARA FORMULARIOS DE FACTURACIÓN DE SERVICIOS =====
    
    // Función para abrir formulario de transferencias
    // Función para cerrar formulario de transferencias
    // Función para abrir formulario de pago de servicios
    // Función para cerrar formulario de pago de servicios
    // Función para abrir formulario de estado de cuenta
    // Función para cerrar formulario de estado de cuenta
    
    // Manejo de formularios de facturación
    document.getElementById('formTransferencias')?.addEventListener('submit', function(e) {
        e.preventDefault();
        generarFacturaServicio(this, 'Transferencia');
    });
    
    document.getElementById('formPagoServicios')?.addEventListener('submit', function(e) {
        e.preventDefault();
        generarFacturaServicio(this, 'Pago de Servicio');
    });
    
    document.getElementById('formEstadoCuenta')?.addEventListener('submit', function(e) {
        e.preventDefault();
        generarFacturaServicio(this, 'Estado de Cuenta');
    });
    
    // Función para generar factura de servicio
    // Función para cerrar el formulario actual
    
    // ===== FUNCIONES PARA EL MODAL DE FACTURA =====
    
    // Función para cerrar el modal de factura
    // Función para imprimir la factura
    // Función para descargar la factura en HTML
    // Cerrar modal al hacer clic fuera de él
    
    // Funcionalidad para el formulario dentro del modal de Préstamo (prestamo-modal)
    const formPrestamoModal = document.querySelector('#prestamo-modal form');
    if (formPrestamoModal) {
        formPrestamoModal.addEventListener('submit', async function(e) {
            e.preventDefault(); // Evitar el envío de formulario tradicional

            const form = e.target;
            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                });

                const result = await response.text();
                alert(result); // Mostrar la respuesta del servidor

                if (response.ok) {
                    cerrarModales();
                    form.reset(); // Opcional: limpiar el formulario
                }
            } catch (error) {
                console.error('Error al enviar la solicitud de préstamo (modal principal):', error);
                alert('Hubo un problema al enviar la solicitud de préstamo. Inténtalo de nuevo más tarde.');
            }
        });
    }
});
