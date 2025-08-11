# 🧾 Sistema de Facturación J-Bank

Sistema completo de generación de facturas bancarias en HTML con funcionalidades de impresión y descarga.

## 🚀 Características Principales

- **Formulario Completo**: Captura toda la información necesaria del cliente y servicio
- **Generación HTML**: Facturas en formato HTML moderno y responsive
- **Panel Modal**: Visualización elegante de la factura generada
- **Impresión**: Funcionalidad de impresión optimizada
- **Descarga HTML**: Descarga directa de facturas en formato HTML
- **Validación**: Sistema robusto de validación de datos
- **Diseño Responsive**: Funciona perfectamente en todos los dispositivos

## 📁 Estructura de Archivos

```
BANCO/
├── formulario_factura.html          # Formulario principal de facturación
├── generar_factura_html.php         # Backend PHP para generar facturas
├── ejemplo_factura_sistema.html     # Página de demostración del sistema
├── facturas/                        # Directorio donde se guardan las facturas
├── img/                            # Imágenes del sistema (logo, etc.)
└── README_SISTEMA_FACTURACION.md   # Este archivo
```

## 🛠️ Requisitos del Sistema

- **Servidor Web**: Apache, Nginx o similar
- **PHP**: Versión 7.4 o superior
- **Navegador**: Cualquier navegador moderno (Chrome, Firefox, Safari, Edge)
- **Permisos**: El directorio `facturas/` debe tener permisos de escritura

## 📋 Cómo Usar el Sistema

### 1. Acceder al Formulario
- Abre `formulario_factura.html` en tu navegador
- O navega a través de `ejemplo_factura_sistema.html` y haz clic en "Ir al Formulario de Facturación"

### 2. Completar el Formulario
- **Información del Cliente**: Nombre, DNI, email, teléfono, dirección
- **Información del Servicio**: Tipo de servicio, número de cuenta, fecha, período
- **Detalles de Facturación**: Monto principal, comisiones, impuestos, descripción
- **Información Adicional**: Método de pago, estado del pago, observaciones

### 3. Generar la Factura
- Haz clic en "🧾 Generar Factura HTML"
- El sistema validará los datos y procesará la solicitud
- La factura se mostrará en un panel modal

### 4. Imprimir o Descargar
- **Imprimir**: Haz clic en "🖨️ Imprimir" para imprimir directamente
- **Descargar HTML**: Haz clic en "💾 Descargar HTML" para guardar la factura

## 🔧 Configuración del Servidor

### Configuración PHP
Asegúrate de que PHP tenga permisos para:
- Crear directorios (`mkdir`)
- Escribir archivos (`file_put_contents`)
- Acceder a la carpeta `facturas/`

### Permisos de Directorio
```bash
chmod 755 facturas/
chown www-data:www-data facturas/  # En sistemas Linux
```

### Configuración de Apache/Nginx
Si usas `.htaccess`, asegúrate de que permita la ejecución de PHP:
```apache
AddType application/x-httpd-php .php
```

## 📱 Personalización

### Cambiar el Logo
- Reemplaza `img/logo.png` con tu logo
- Ajusta el tamaño en el CSS si es necesario

### Modificar Colores
Los colores principales están definidos en CSS:
- **Azul Principal**: `#002B5C`
- **Azul Secundario**: `#0077b6`
- **Verde**: `#28a745`
- **Gris**: `#6c757d`

### Agregar Campos
Para agregar nuevos campos:
1. Añade el campo en `formulario_factura.html`
2. Procesa el campo en `generar_factura_html.php`
3. Incluye el campo en la función `generarFacturaHTML()`

## 🐛 Solución de Problemas

### Error: "No se pudo generar la factura"
- Verifica que PHP tenga permisos de escritura en `facturas/`
- Revisa los logs de error del servidor
- Asegúrate de que todos los campos requeridos estén completos

### Error: "Método no permitido"
- Verifica que el formulario se envíe por POST
- Asegúrate de que `generar_factura_html.php` sea accesible

### La factura no se muestra
- Verifica la consola del navegador para errores JavaScript
- Asegúrate de que el archivo PHP devuelva JSON válido
- Verifica que el modal esté correctamente configurado

### Problemas de impresión
- Usa la función de impresión integrada del sistema
- Verifica la configuración de impresión del navegador
- Considera usar "Guardar como PDF" como alternativa

## 🔒 Seguridad

### Validación de Datos
- Todos los campos se validan tanto en el frontend como en el backend
- Se usa `htmlspecialchars()` para prevenir XSS
- Los números se convierten a float para evitar inyección

### Permisos de Archivo
- Las facturas se guardan con permisos restrictivos
- Solo el servidor web puede acceder a los archivos generados

## 📊 Mantenimiento

### Limpieza de Archivos
- Las facturas se guardan en `facturas/` con nombres únicos
- Considera implementar un sistema de limpieza automática
- Las facturas incluyen fecha en el nombre para facilitar la organización

### Respaldo
- Respaldar regularmente el directorio `facturas/`
- Considerar sincronización con servicios en la nube
- Implementar versionado de archivos si es necesario

## 🚀 Mejoras Futuras

### Funcionalidades Sugeridas
- **Base de Datos**: Migrar de archivos a base de datos MySQL/PostgreSQL
- **Autenticación**: Sistema de login para usuarios del banco
- **Plantillas**: Múltiples plantillas de factura
- **API REST**: Endpoints para integración con otros sistemas
- **Notificaciones**: Envío automático de facturas por email
- **Dashboard**: Panel de administración para gestionar facturas

### Optimizaciones Técnicas
- **Caché**: Implementar caché para mejorar rendimiento
- **Compresión**: Comprimir archivos HTML generados
- **CDN**: Usar CDN para assets estáticos
- **PWA**: Convertir en Progressive Web App

## 📞 Soporte

### Contacto Técnico
- **Email**: soporte@jbank.com
- **Teléfono**: +504 2216-0000
- **Horario**: Lunes a Viernes 8:00 AM - 6:00 PM

### Recursos Adicionales
- `ejemplo_factura_sistema.html` - Demostración completa del sistema
- `formulario_factura.html` - Formulario principal
- `generar_factura_html.php` - Código del backend

## 📄 Licencia

Este sistema de facturación fue desarrollado para J-Bank. Todos los derechos reservados.

---

**Desarrollado con ❤️ para J-Bank**  
*Tu banco, tu confianza*
