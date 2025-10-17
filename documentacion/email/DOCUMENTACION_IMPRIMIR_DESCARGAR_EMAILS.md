# 📧 Sistema de Impresión y Descarga de Conversaciones de Email

## 📋 Resumen Ejecutivo

Se ha implementado un sistema completo para la **impresión** y **descarga** de conversaciones de correo electrónico en cascada, permitiendo a los agentes visualizar, imprimir y descargar conversaciones completas de emails (correo original + todas las respuestas) en lugar de correos individuales.

## 🎯 Objetivos Cumplidos

- ✅ **Descarga de conversaciones completas** en formato EML con toda la cascada de correos
- ✅ **Impresión de conversaciones completas** con formato profesional y legible
- ✅ **Visualización ordenada cronológicamente** de todos los mensajes
- ✅ **Interfaz optimizada** para impresión con estilos CSS específicos
- ✅ **Compatibilidad con clientes de email** para archivos EML descargados
- ✅ **Manejo de errores** y logging completo para debugging
- ✅ **Integración completa** con el sistema existente de interacciones

## 🛠️ Archivos Modificados y Creados

### 📄 Archivos Creados

#### 1. `ajax_download_email_cascade.php`
**Ubicación:** `/var/www/html/agent/ajax/ajax_download_email_cascade.php`
**Propósito:** Endpoint AJAX para generar y descargar archivos EML con conversaciones completas

**Funcionalidades:**
- Obtiene el correo original de la tabla `email_inbound`
- Busca todas las respuestas relacionadas en la tabla `email_answer`
- Genera archivo EML con formato profesional
- Incluye toda la cascada de conversación ordenada cronológicamente
- Manejo de codificación base64 para contenido de correos
- Headers HTTP apropiados para descarga de archivos

**Consultas SQL principales:**
```sql
-- Correo original
SELECT id, correo_subject, correo_from, correo_to, correo_body, correo_date
FROM sismareport.email_inbound 
WHERE id = [ID_EMAIL]

-- Respuestas asociadas
SELECT id, correo_subject, correo_from, correo_to, correo_body, correo_date, estado
FROM sismareport.email_answer 
WHERE correo_subject LIKE '%[SUBJECT_CLEAN]%'
ORDER BY correo_date ASC
```

#### 2. `email_print_cascade.php`
**Ubicación:** `/var/www/html/agent/email_print_cascade.php`
**Propósito:** Página web para visualización e impresión de conversaciones completas

**Funcionalidades:**
- Interfaz HTML optimizada para impresión
- Estilos CSS específicos para formato de impresión (@media print)
- Visualización diferenciada entre correos recibidos y enviados
- Botón de impresión integrado
- Información completa de cada mensaje (remitente, destinatario, fecha, estado)
- Formato cronológico de toda la conversación
- Manejo de contenido HTML y texto plano
- Saltos de página automáticos para impresión

### 📄 Archivos Modificados

#### 1. `interacciones.php`
**Funciones modificadas:**

##### `descargar_correo()`
```javascript
// ANTES: Descargaba solo el correo individual
window.open("export_email_out_eml.php?idemail="+id_email+"&inb="+inb);

// DESPUÉS: Descarga toda la conversación en cascada
var form = document.createElement('form');
form.method = 'POST';
form.action = 'ajax/ajax_download_email_cascade.php';
form.target = '_blank';
// ... envía idemail e inb por POST
```

##### `imprimirCorreo()`
```javascript
// ANTES: Imprimía solo el correo individual
window.open("email_print.php?idemail="+id_email+"&ejecutivo="+nombreAgente);

// DESPUÉS: Imprime toda la conversación en cascada
window.open("email_print_cascade.php?idemail="+id_email+"&ejecutivo="+encodeURIComponent(nombreAgente)+"&inb=inb", "_blank", "width=1200,height=800,scrollbars=yes,resizable=yes");
```

**Mejoras implementadas:**
- Uso correcto del campo `$('#uc_email_id').val()` para obtener el ID del correo
- Manejo de errores con `showErrorToast()` y `showInfoToast()`
- Apertura de ventana con dimensiones optimizadas para visualización

## 🔧 Funcionalidades Técnicas

### 🗃️ Base de Datos

**Tablas utilizadas:**
- `sismareport.email_inbound` - Correos recibidos
- `sismareport.email_answer` - Respuestas enviadas

**Campos principales:**
```sql
-- email_inbound
id, correo_subject, correo_from, correo_to, correo_body, correo_date, leido

-- email_answer  
id, correo_subject, correo_from, correo_to, correo_body, correo_date, estado
```

### 📊 Lógica de Cascada

1. **Obtener correo original** por ID desde `email_inbound`
2. **Extraer subject limpio** (sin RE:, FW:, etc.)
3. **Buscar respuestas relacionadas** en `email_answer` por coincidencia de subject
4. **Ordenar cronológicamente** toda la conversación
5. **Generar salida** (EML o HTML según funcionalidad)

### 🎨 Estilos de Impresión

#### Diferenciación Visual
- **Correos Recibidos:** 📨 Fondo naranja claro (#fff4e6), borde naranja (#ff9800)
- **Respuestas Enviadas:** 📤 Fondo azul claro (#e6f7ff), borde azul (#2196f3)

#### Optimización de Impresión
```css
@media print {
    - Formato A4 con márgenes de 2cm
    - Ocultación de elementos no imprimibles
    - Saltos de página automáticos
    - Fuentes optimizadas para impresión
}
```

### 🔍 Sistema de Logging

**Archivo de logs:** `/var/omega/logs/agent/[ID_AGENTE]/email_print_cascade.php_[fecha].log`

**Información registrada:**
- Parámetros de entrada (idemail, inb, ejecutivo)
- Consultas SQL ejecutadas
- Resultados de búsquedas
- Errores de base de datos
- Total de mensajes procesados

## 🚀 Flujo de Usuario

### 📥 Descarga de Conversación
1. Usuario hace clic en botón "Descargar" en interacciones.php
2. JavaScript llama a `descargar_correo()`
3. Se crea formulario POST hacia `ajax_download_email_cascade.php`
4. Se obtiene conversación completa de la base de datos
5. Se genera archivo EML con toda la cascada
6. El navegador descarga el archivo automáticamente

### 🖨️ Impresión de Conversación
1. Usuario hace clic en botón "Imprimir" en interacciones.php
2. JavaScript llama a `imprimirCorreo()`
3. Se abre nueva ventana con `email_print_cascade.php`
4. Se obtiene conversación completa de la base de datos
5. Se muestra interfaz HTML optimizada para impresión
6. Usuario puede imprimir usando el botón integrado o Ctrl+P

## 📋 Formato de Salida

### 📄 Archivo EML (Descarga)
```
MIME-Version: 1.0
Date: [fecha_actual]
Subject: Conversacion Completa: [asunto_original]
From: Sistema de Correo <sistema@empresa.com>
To: Usuario <usuario@empresa.com>
Content-Type: text/html; charset=UTF-8
X-Total-Messages: [total_mensajes]

<html><body>
<!-- Encabezado de conversación -->
<!-- Mensaje 1: Correo original -->
<!-- Mensaje 2: Primera respuesta -->
<!-- ... más mensajes ... -->
<!-- Pie de conversación -->
</body></html>
```

### 🖨️ Formato HTML (Impresión)
- **Encabezado principal** con información de la conversación
- **Sección por cada mensaje** con:
  - Tipo de mensaje (📨 Recibido / 📤 Enviado)
  - Información completa (De, Para, Asunto, Fecha, Estado)
  - Contenido del mensaje formateado
- **Separadores visuales** entre mensajes
- **Pie de página** con estadísticas de la conversación

## ⚠️ Consideraciones Técnicas

### 🔧 Requisitos del Sistema
- PHP 7.0+
- MySQL/MariaDB con bases de datos `sisma` y `sismareport`
- Extensión mysqli habilitada
- Permisos de escritura en `/var/omega/logs/`

### 🛡️ Seguridad
- Validación de parámetros de entrada
- Escape de strings SQL con `mysqli_real_escape_string()`
- Sanitización de salida HTML con `htmlspecialchars()`
- Control de sesiones con sistema existente

### 📊 Rendimiento
- Consultas optimizadas con índices existentes
- Manejo eficiente de memoria para correos grandes
- Generación de archivos bajo demanda (no almacenados)

## 🧪 Testing y Validación

### ✅ Casos de Prueba Validados
1. **Descarga de conversación simple** (1 correo original)
2. **Descarga de conversación con múltiples respuestas**
3. **Impresión de conversación completa**
4. **Manejo de caracteres especiales** y emojis
5. **Correos con contenido HTML** y texto plano
6. **Validación de permisos** de sesión

### 🔍 Debugging
- Logs detallados en cada paso del proceso
- Manejo de errores SQL con información específica
- Validación de conexiones de base de datos
- Verificación de existencia de archivos y permisos

## 📈 Mejoras Implementadas

### Respecto al Sistema Original

| Aspecto | Sistema Original | Sistema Mejorado |
|---------|------------------|------------------|
| **Alcance** | Solo correo individual | Conversación completa |
| **Formato EML** | Básico, sin estructura | Profesional con cascada |
| **Impresión** | Simple, sin formato | Optimizada con estilos CSS |
| **Información** | Limitada | Completa (estado, fechas, etc.) |
| **Ordenamiento** | No aplicable | Cronológico automático |
| **Manejo de errores** | Básico | Completo con logging |
| **Experiencia de usuario** | Básica | Profesional y intuitiva |

## 🔄 Integración con Sistema Existente

- ✅ **Compatible** con sistema de sesiones existente
- ✅ **Utiliza** configuración de base de datos existente
- ✅ **Mantiene** funcionalidad original como respaldo
- ✅ **Integra** con sistema de notificaciones (toast)
- ✅ **Respeta** permisos y roles de usuario
- ✅ **Sigue** estándares de codificación del proyecto

## 📚 Referencias y Dependencias

### Archivos de Configuración
- `config_omega.php` - Configuración de base de datos y conexión
- `user_status.php` - Control de sesiones y autenticación
- `functions/testing.php` - Funciones de logging

### Librerías JavaScript
- Sistema de toast notifications existente
- Funciones AJAX del framework actual

### Estándares
- **RFC 2822** - Formato de mensajes de correo electrónico
- **MIME** - Extensiones multipropósito de correo de Internet
- **CSS Print Media Queries** - Optimización para impresión

---

## 📞 Soporte y Mantenimiento

**Desarrollado por:** José Garrido Silva 
**Fecha:** Agosto 2025  
**Versión:** 1.0  
**Estado:** ✅ Producción

### 🔧 Archivos de Logs para Debugging
- `/var/omega/logs/agent/[ID_AGENTE]/email_print_cascade.php_[fecha].log`
- `/var/omega/logs/agent/[ID_AGENTE]/ajax_download_email_cascade.php_[fecha].log`

### 🚨 Troubleshooting Común
1. **Error 500:** Verificar permisos de `/var/omega/logs/`
2. **Descarga 0 bytes:** Revisar conexión de base de datos
3. **Sin resultados:** Validar coincidencia de subjects en cascada
4. **Formato EML incorrecto:** Verificar codificación de caracteres
