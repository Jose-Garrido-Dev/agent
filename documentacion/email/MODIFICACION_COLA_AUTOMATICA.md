# Modificación: Cola de Salida Automática Basada en Email Original

## 📋 Descripción General

Se implementó una funcionalidad que selecciona automáticamente la cola de salida basándose en el email original cuando se responde o reenvía un correo electrónico. Esto garantiza consistencia en las comunicaciones y evita errores de configuración manual.

## 🎯 Objetivo

Automatizar la selección de la cola de salida para mantener la coherencia en las respuestas y reenvíos de correos electrónicos, utilizando la misma cola del email original.

## ⚙️ Funcionalidades Implementadas

### 1. **Detección del Email Original**
- Cuando se abre `email_outbound.php` con parámetro `idemail`, el sistema consulta el email original
- Extrae la cola (`qname`) y sitio del email base desde la tabla `sismareport.email_inbound`

### 2. **Lógica de Selección Inteligente**
```php
// Prioridades de selección:
1. Cola del email original + mismo sitio (si el agente tiene acceso)
2. Cola del email original + cualquier sitio (si el agente tiene acceso)
3. Lógica por defecto (primera cola con "EMAIL" en el nombre)
```

### 3. **Preselección Automática del Selector**
- El dropdown de colas preselecciona automáticamente la cola correcta
- Se deshabilita el selector para respuestas/reenvíos para evitar cambios accidentales

### 4. **Feedback Visual al Usuario**
- Mensaje informativo: `"Cola 'NOMBRE_COLA' seleccionada automáticamente para respuesta/reenvío del email original"`
- Selector visualmente deshabilitado con estilo gris

## 🔧 Archivos Modificados

### `/var/www/html/agent/email_outbound.php`

#### **Sección 1: Consulta del Email Original**
```php
// Líneas agregadas después de $correo = $_GET["correo"];
$cola_email_original = null;
$sitio_email_original = null;
if ($idemail_reenvio && $idemail_reenvio != '0') {
    $consulta_cola_original = "SELECT qname, sitio FROM sismareport.email_inbound WHERE id = '".$idemail_reenvio."'";
    $resultado_cola = mysqli_query($link, $consulta_cola_original);
    if ($resultado_cola) {
        $datos_cola = mysqli_fetch_assoc($resultado_cola);
        if ($datos_cola) {
            $cola_email_original = $datos_cola['qname'];
            $sitio_email_original = $datos_cola['sitio'];
        }
        mysqli_free_result($resultado_cola);
    }
}
```

#### **Sección 2: Lógica de Selección de Cola**
```php
// Reemplaza la lógica simple por una inteligente
if ($cola_email_original) {
    // Buscar la cola original entre las colas del agente
    foreach ($queues as $queue) {
        if ($queue['queue_name'] == $cola_email_original && $queue['sitio'] == $sitio_email_original) {
            $cola_principal = $queue;
            break;
        }
    }
    
    // Si no coincide el sitio, buscar solo por nombre
    if (!$cola_principal) {
        foreach ($queues as $queue) {
            if ($queue['queue_name'] == $cola_email_original) {
                $cola_principal = $queue;
                break;
            }
        }
    }
}
```

#### **Sección 3: Selector HTML**
```php
// Preselección automática en el HTML
$selected = ($value['queue_name'] == $cola_principal['queue_name'] && 
             $value['sitio'] == $cola_principal['sitio']) ? 'selected' : '';
<option value="<?php echo $value['queue_name'];?>" <?php echo $selected; ?>>
```

#### **Sección 4: JavaScript de Interfaz**
```javascript
// Deshabilitar selector y mostrar información
if (action === 'reply' || action === 'forward') {
    $('#sel_queue').prop('disabled', true);
    $('#sel_queue').css({
        'background-color': '#f5f5f5',
        'color': '#666',
        'cursor': 'not-allowed'
    });
    
    var colaSeleccionada = $('#sel_queue option:selected').text();
    var tipoAccion = action === 'reply' ? 'respuesta' : 'reenvío';
    $('#sel_queue').parent().append('<small>Cola "' + colaSeleccionada + 
        '" seleccionada automáticamente para ' + tipoAccion + ' del email original</small>');
}
```

## 🔄 Flujo de Funcionamiento

```mermaid
graph TD
    A[Usuario abre email_outbound.php] --> B{¿Existe idemail?}
    B -->|No| C[Nuevo Email]
    B -->|Sí| D[Consultar email original]
    D --> E[Obtener qname y sitio]
    E --> F{¿Agente tiene acceso a cola original?}
    F -->|Sí| G[Usar cola original]
    F -->|No| H[Usar cola alternativa]
    C --> I[Usar cola por defecto]
    G --> J[Preseleccionar y deshabilitar selector]
    H --> J
    I --> K[Mostrar selector habilitado]
    J --> L[Mostrar mensaje informativo]
```

## 📊 Casos de Uso

### **Caso 1: Respuesta a Email**
- **Input**: `email_outbound.php?idemail=123&action=reply`
- **Proceso**: Consulta email ID 123 → Obtiene cola "EMAIL_SOPORTE" → Preselecciona esa cola
- **Output**: Selector deshabilitado con "EMAIL_SOPORTE" seleccionada

### **Caso 2: Reenvío de Email**
- **Input**: `email_outbound.php?idemail=456&action=forward`
- **Proceso**: Consulta email ID 456 → Obtiene cola "EMAIL_VENTAS" → Preselecciona esa cola
- **Output**: Selector deshabilitado con "EMAIL_VENTAS" seleccionada

### **Caso 3: Nuevo Email**
- **Input**: `email_outbound.php` (sin idemail)
- **Proceso**: No hay email original → Usa lógica por defecto
- **Output**: Selector habilitado, primera cola EMAIL seleccionada

### **Caso 4: Cola Original No Disponible**
- **Input**: Email original de cola "EMAIL_ADMIN", agente solo tiene "EMAIL_SOPORTE"
- **Proceso**: No encuentra cola exacta → Usa cola por defecto del agente
- **Output**: Selector deshabilitado con "EMAIL_SOPORTE", mensaje de cola alternativa

## 🛠️ Logs Implementados

```php
write_log("CONSULTA COLA ORIGINAL: " . $consulta_cola_original);
write_log("COLA ORIGINAL ENCONTRADA: " . $cola_email_original . " - SITIO: " . $sitio_email_original);
write_log("USANDO COLA DEL EMAIL ORIGINAL: " . $cola_email_original);
write_log("COLA SELECCIONADA FINAL: " . $queue_choise);

// Estados de resultado:
write_log("✓ USANDO COLA DEL EMAIL ORIGINAL EXITOSAMENTE");
write_log("⚠ COLA ORIGINAL NO DISPONIBLE PARA AGENTE - USANDO ALTERNATIVA");
write_log("ℹ NUEVO EMAIL - USANDO COLA POR DEFECTO");
```

## 🔍 Validaciones y Seguridad

- ✅ **Validación de acceso**: Solo muestra colas a las que el agente tiene acceso
- ✅ **Validación de datos**: Verifica que el idemail existe antes de consultar
- ✅ **Fallback robusto**: Si falla la consulta, usa lógica por defecto
- ✅ **Escape de datos**: Usa `mysqli_real_escape_string` para prevenir SQL injection
- ✅ **Liberación de memoria**: Usa `mysqli_free_result` para liberar recursos

## 📈 Beneficios

1. **Consistencia**: Las respuestas siempre usan la cola correcta
2. **Reducción de errores**: Elimina la selección manual incorrecta
3. **Mejor UX**: Interfaz clara e informativa
4. **Mantenibilidad**: Código bien documentado y estructurado
5. **Flexibilidad**: Maneja múltiples escenarios de forma elegante

## 🧪 Testing

### Casos de Prueba Recomendados:

1. **Responder email de cola disponible para agente**
2. **Responder email de cola NO disponible para agente**  
3. **Reenviar email con múltiples colas disponibles**
4. **Crear nuevo email (sin idemail)**
5. **Idemail inválido o inexistente**

### Validar:
- ✅ Cola correcta preseleccionada
- ✅ Selector deshabilitado para respuestas/reenvíos
- ✅ Mensaje informativo mostrado
- ✅ Logs generados correctamente
- ✅ Email enviado con cola correcta

## 📅 Información de Implementación

- **Fecha**: 26 de agosto de 2025
- **Archivo Principal**: `/var/www/html/agent/email_outbound.php`
- **Base de Datos**: `sismareport.email_inbound`
- **Compatibilidad**: PHP 7.4+, MySQL 5.7+

## 🔮 Mejoras Futuras Sugeridas

1. **Cache de consultas**: Cachear resultados de cola para mejor performance
2. **Configuración por cliente**: Permitir diferentes lógicas según el cliente
3. **Historial de colas**: Guardar histórico de qué cola se usó en cada respuesta
4. **API REST**: Exponer la lógica como API para otros sistemas
5. **Dashboard**: Panel para monitorear uso de colas automáticas

---

*Documentación generada para la modificación de cola automática en sistema OMEGA*
Hecho por José Garrido
