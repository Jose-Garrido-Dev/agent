# Sistema de Notificaciones de Omega - ACTUALIZADO

## Descripción General

El sistema de notificaciones de Omega permite a los usuarios controlar qué tipos de notificaciones desean recibir. Sin embargo, hay notificaciones críticas del sistema que siempre deben mostrarse independientemente de la configuración del usuario.

**IMPORTANTE**: Este sistema está completamente implementado y funcional a partir del 8 de septiembre de 2025.

## Configuración de Notificaciones

### Base de Datos
La configuración se almacena en la tabla `omega.interacciones`:
- `tipo_interaccion` = 2
- `categoria` = 13
- `valor` = 1 (habilitadas) / 0 (deshabilitadas)

### Función de Verificación
```php
function verificarNotificacionesHabilitadas() {
    // Conecta a la base de datos y verifica la configuración
    // Retorna true si están habilitadas, false si están deshabilitadas
}
```

## Tipos de Notificaciones

### 1. Notificaciones Configurables (Respetan la configuración del usuario)

Estas notificaciones solo se muestran si el usuario tiene las notificaciones habilitadas:

#### Funciones disponibles:
- `showSuccessToast(message, duration)` - Notificaciones de éxito
- `showErrorToast(message, duration)` - Notificaciones de error  
- `showWarningToast(message, duration)` - Notificaciones de advertencia
- `showInfoToast(message, duration)` - Notificaciones informativas

#### Ejemplos de uso:
- "Nuevo correo electrónico recibido"
- "Correo marcado como pendiente exitosamente"
- "Correo reactivado exitosamente"
- "Abriendo ventana para responder correo..."
- "Nueva llamada telefónica recibida"
- "Nuevo chat recibido"
- "Nuevo mensaje de WhatsApp recibido"

### 2. Notificaciones del Sistema (NO respetan la configuración)

Estas notificaciones SIEMPRE se muestran, independientemente de la configuración del usuario. Son críticas para el funcionamiento del sistema:

#### Funciones disponibles:
- `showSystemErrorToast(message, duration)` - Errores críticos del sistema (duración: 6000ms)
- `showSystemWarningToast(message, duration)` - Advertencias críticas del sistema (duración: 5000ms)
- `showSystemInfoToast(message, duration)` - Información crítica del sistema (duración: 4000ms)
- `showSystemAlert(message)` - Modales de alerta del sistema

#### Mensajes implementados como notificaciones del sistema:

**Errores de límites y cola:**
- "Usted ya posee la cantidad máxima de correos pendientes permitidos" → `showSystemWarningToast`
- "El ID del correo no se encuentra en la cola. Por favor comuníquese con su Supervisor" → `showSystemErrorToast`

**Errores de estados de correo:**
- "Error: El correo no está en estado pendiente" → `showSystemErrorToast`
- "Error al reactivar el correo. Intente nuevamente" → `showSystemErrorToast`
- "Error interno al retomar el correo" → `showSystemErrorToast`

**Errores de funcionalidades:**
- "Error al enviar acuse de recibo" → `showSystemErrorToast`
- "No se pudo obtener el ID del correo para impresión" → `showSystemErrorToast`
- "No se pudo obtener el ID del correo para descarga" → `showSystemErrorToast`

**Validaciones críticas:**
- "Para cerrar esta atención debe registrar un motivo y submotivo" → `showSystemWarningToast`
- "Para finalizar la atención debe ingresar motivo y submotivo" → `showSystemAlert`

## Cuándo usar cada tipo

### Usar Notificaciones Configurables cuando:
- La notificación es informativa y no afecta el funcionamiento
- El usuario puede optar por no verla sin consecuencias
- Es una confirmación de acción exitosa opcional
- Son notificaciones de llegada de nuevos elementos (correos, chats, llamadas)

### Usar Notificaciones del Sistema cuando:
- La notificación indica un error que requiere acción del usuario
- Es una advertencia sobre límites o restricciones del sistema
- La información es crítica para el correcto funcionamiento
- El usuario DEBE ver el mensaje para entender qué está pasando
- Son errores de validación que impiden continuar una operación

## Implementación Técnica

### Ubicación en el código:
**Archivo:** `/var/www/html/agent/interacciones.php`
**Líneas:** ~800-830 (definición de funciones)

### Funciones definidas:
```javascript
// Funciones del sistema (líneas 800-815)
function showSystemErrorToast(message, duration = 6000) {
    console.log('Notificación de sistema (ERROR):', message);
    return showToast(message, 'error', duration);
}

function showSystemWarningToast(message, duration = 5000) {
    console.log('Notificación de sistema (WARNING):', message);
    return showToast(message, 'warning', duration);
}

function showSystemInfoToast(message, duration = 4000) {
    console.log('Notificación de sistema (INFO):', message);
    return showToast(message, 'info', duration);
}

// Función de modal del sistema (línea ~830)
function showSystemAlert(message) {
    console.log('Alert de sistema:', message);
    document.getElementById('alert_text').innerHTML = message;
    $("#modal_alert").modal("show");
}
```

### En JavaScript:
```javascript
// Notificación configurable (respeta configuración del usuario)
showSuccessToast('Operación completada exitosamente.');

// Notificación del sistema (siempre se muestra)
showSystemErrorToast('Error crítico que requiere atención.');

// Modal del sistema (siempre se muestra)
showSystemAlert('Debe completar todos los campos obligatorios.');
```

### Logs de debugging:
- **Notificaciones bloqueadas**: `console.log('Notificación bloqueada (TIPO):', message);`
- **Notificaciones del sistema**: `console.log('Notificación de sistema (TIPO):', message);`
- **Modales del sistema**: `console.log('Alert de sistema:', message);`

## Archivo de Pruebas

Se ha creado un archivo de pruebas para verificar el funcionamiento:
**Ubicación:** `/var/www/html/agent/test_notificaciones_sistema.html`

Este archivo permite probar:
1. Notificaciones configurables (que se bloquean cuando valor=0)
2. Notificaciones del sistema (que siempre se muestran)
3. Modales del sistema (que siempre se muestran)

## Migración de Código Existente

### Cambios realizados:

#### Línea 5820: Límite de correos pendientes
```javascript
// Antes
showWarningToast('Usted ya posee la cantidad máxima de correos pendientes permitidos...');
// Después  
showSystemWarningToast('Usted ya posee la cantidad máxima de correos pendientes permitidos...');
```

#### Línea 5822: Error de cola
```javascript
// Antes
showErrorToast('El ID del correo no se encuentra en la cola...');
// Después
showSystemErrorToast('El ID del correo no se encuentra en la cola...');
```

#### Líneas 5869, 5872: Errores de reactivación
```javascript
// Antes
showErrorToast('Error: El correo no está en estado pendiente.');
showErrorToast('Error al reactivar el correo. Intente nuevamente.');
// Después
showSystemErrorToast('Error: El correo no está en estado pendiente.');
showSystemErrorToast('Error al reactivar el correo. Intente nuevamente.');
```

#### Línea 5892: Error interno
```javascript
// Antes
showErrorToast('Error interno al retomar el correo.');
// Después
showSystemErrorToast('Error interno al retomar el correo.');
```

#### Línea 5955: Validación de motivo (Principal)
```javascript
// Antes
showWarningToast('Para cerrar esta atención debe registrar un motivo y submotivo.');
// Después
showSystemWarningToast('Para cerrar esta atención debe registrar un motivo y submotivo.');
```

#### Líneas 6008, 6073, 6088: Errores de funcionalidades
```javascript
// Antes
showErrorToast('Error al enviar acuse de recibo.');
showErrorToast('No se pudo obtener el ID del correo para impresión');
showErrorToast('No se pudo obtener el ID del correo para descarga');
// Después
showSystemErrorToast('Error al enviar acuse de recibo.');
showSystemErrorToast('No se pudo obtener el ID del correo para impresión');
showSystemErrorToast('No se pudo obtener el ID del correo para descarga');
```

## Estado de Implementación

### ✅ COMPLETADO:
- [x] Funciones del sistema definidas (showSystemErrorToast, showSystemWarningToast, showSystemInfoToast, showSystemAlert)
- [x] Todos los mensajes críticos migrados a funciones del sistema
- [x] Validación principal "Para cerrar esta atención debe registrar un motivo y submotivo" usando showSystemWarningToast
- [x] Errores de correo (límites, cola, reactivación, funcionalidades) usando funciones del sistema
- [x] Archivo de pruebas creado para verificar funcionamiento
- [x] Sin errores de sintaxis detectados

### 📋 PRUEBAS RECOMENDADAS:

#### Con notificaciones deshabilitadas (valor=0):
1. **Intentar cerrar interacción sin motivo/submotivo**
   - ✅ **Debe mostrar**: "Para cerrar esta atención debe registrar un motivo y submotivo"
   - ❌ **No debe mostrar**: Notificaciones informativas como "Nuevo correo recibido"

2. **Exceder límite de correos pendientes**
   - ✅ **Debe mostrar**: "Usted ya posee la cantidad máxima de correos pendientes permitidos"

3. **Errores de reactivación de correos**
   - ✅ **Debe mostrar**: Todos los errores del sistema
   - ❌ **No debe mostrar**: Confirmaciones de éxito configurables

#### Con notificaciones habilitadas (valor=1):
- ✅ **Debe mostrar**: Todas las notificaciones (configurables + sistema)

## Configuración de Base de Datos

Para probar el sistema:

```sql
-- Deshabilitar notificaciones configurables (solo sistema se muestra)
UPDATE omega.interacciones 
SET valor = 0 
WHERE tipo_interaccion = 2 AND categoria = 13;

-- Habilitar todas las notificaciones
UPDATE omega.interacciones 
SET valor = 1 
WHERE tipo_interaccion = 2 AND categoria = 13;
```

## Notas Importantes

1. **Duraciones diferenciadas**: Las notificaciones del sistema tienen duraciones más largas para asegurar visibilidad
2. **Logging completo**: Todos los mensajes se registran en console.log para debugging
3. **Compatibilidad total**: No afecta funcionalidad existente, es completamente retrocompatible
4. **Funciones críticas protegidas**: Los errores que impiden operaciones siempre usan funciones del sistema
5. **Separación clara**: Notificaciones informativas vs. críticas del sistema claramente diferenciadas
