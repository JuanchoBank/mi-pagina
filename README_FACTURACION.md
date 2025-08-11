# Sistema de Facturación Bancaria - J-Bank

## Descripción
Este sistema permite generar facturas PDF profesionales para servicios bancarios de J-Bank. El formulario recopila toda la información necesaria del cliente y del servicio, y genera automáticamente una factura PDF que se descarga y abre en el navegador.

## Características

### 📋 Formulario Completo
- **Información del Cliente**: Nombre, DNI, email, teléfono, dirección
- **Información del Servicio**: Tipo de servicio, número de cuenta, fecha, período
- **Detalles de Facturación**: Monto principal, comisiones, impuestos, descripción
- **Información Adicional**: Método de pago, estado del pago, observaciones

### 🧾 Factura PDF Profesional
- Logo y branding de J-Bank
- Número de factura único automático
- Información completa del cliente y servicio
- Tabla detallada de conceptos con totales
- Diseño profesional con colores corporativos
- Información legal y de contacto

### 🔧 Funcionalidades Técnicas
- Validación de campos requeridos
- Cálculo automático de totales
- Generación de números de factura únicos
- Descarga automática del PDF
- Almacenamiento en servidor para respaldo

## Archivos del Sistema

### `formulario_factura.html`
- Formulario web responsivo y moderno
- Validación JavaScript en tiempo real
- Diseño consistente con el sitio web del banco
- Campos organizados por secciones lógicas

### `generar_factura.php`
- Procesamiento de datos del formulario
- Generación de PDF usando FPDF
- Validación de datos de entrada
- Creación de factura con diseño profesional

### `fpdf.php`
- Librería FPDF para generación de PDFs
- Incluye todas las funcionalidades necesarias

### `facturas/`
- Directorio donde se almacenan las facturas generadas
- Respaldo automático de todos los documentos

## Cómo Usar

### 1. Acceso al Formulario
- Navegar a `formulario_factura.html`
- O usar el enlace "Generar Factura" en el menú principal
- O usar el botón "Generar Factura" en la sección hero

### 2. Llenar el Formulario
- **Información del Cliente**: Completar todos los campos requeridos
- **Información del Servicio**: Seleccionar tipo de servicio y fecha
- **Detalles de Facturación**: Ingresar montos y descripción
- **Información Adicional**: Opcional, según necesidad

### 3. Generar Factura
- Hacer clic en "Generar Factura PDF"
- El sistema validará todos los campos
- Se generará y descargará automáticamente el PDF
- El archivo se abrirá en el navegador

### 4. Resultado
- PDF profesional con toda la información
- Número de factura único
- Diseño corporativo de J-Bank
- Listo para imprimir o enviar

## Tipos de Servicios Disponibles

- Cuenta de Ahorro
- Cuenta Corriente
- Tarjeta de Crédito
- Tarjeta de Débito
- Préstamo Personal
- Préstamo Hipotecario
- Seguro de Vida
- Inversión en Fondos
- Servicio de Banca en Línea

## Requisitos Técnicos

### Servidor Web
- PHP 7.0 o superior
- Servidor web (Apache, Nginx, etc.)
- Permisos de escritura en directorio `facturas/`

### Navegador
- Cualquier navegador moderno
- Soporte para descarga de archivos PDF
- JavaScript habilitado

## Personalización

### Colores Corporativos
Los colores del PDF se pueden modificar en `generar_factura.php`:
- Azul principal: `#002B5C`
- Azul secundario: `#0077b6`

### Logo
- Reemplazar `img/logo.png` con el logo actualizado
- Mantener proporciones recomendadas

### Información de Contacto
- Modificar datos de contacto en el header del PDF
- Actualizar información legal en el pie de página

## Seguridad

- Validación de datos de entrada
- Escape de caracteres especiales
- Verificación de método POST
- Nombres de archivo seguros

## Mantenimiento

### Limpieza de Archivos
- Revisar periódicamente el directorio `facturas/`
- Eliminar facturas antiguas según política de retención
- Mantener espacio suficiente en disco

### Actualizaciones
- Mantener FPDF actualizado
- Revisar compatibilidad con nuevas versiones de PHP
- Actualizar información de contacto según sea necesario

## Soporte

Para soporte técnico o consultas:
- Email: contacto@jbank.com
- Teléfono: +504 2216-0000
- Horario: Lunes a Viernes 8:00 AM - 5:00 PM

---

**J-Bank - Tu banco, tu confianza**
*Sistema de Facturación v1.0* 