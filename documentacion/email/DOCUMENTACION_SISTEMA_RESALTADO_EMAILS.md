# Documentación: Sistema de Resaltado de Correos No Leídos

## 📧 Resumen General

Este documento describe las modificaciones realizadas al sistema legacy de correos electrónicos para implementar un sistema de resaltado visual que permita a los agentes identificar fácilmente los correos no leídos.

### 🎯 Objetivo
Implementar un sistema que resalte visualmente los correos electrónicos asignados a un agente que no han sido abiertos/leídos, mejorando la experiencia del usuario y la eficiencia operativa.

---

## 🔧 Modificaciones Realizadas

### 1. Base de Datos

#### Tabla: `sismareport.email_inbound`
**Campo agregado:**
```sql
ALTER TABLE sismareport.email_inbound 
ADD COLUMN leido TINYINT(1) DEFAULT 0 AFTER state;
```

**Descripción:**
- `leido = 0`: Correo no leído por el agente (se resalta)
- `leido = 1`: Correo leído por el agente (apariencia normal)

### 2. Archivos PHP Modificados

#### 2.1 `/var/www/html/agent/ajax/ajax_email_mark_read.php` ✨ NUEVO

**Propósito:** Marcar correos como leídos cuando el agente los abre.

**Funcionalidad:**
- Actualiza el campo `leido` de 0 a 1 en la tabla `email_inbound`
- Solo marca correos asignados al agente actual
- Retorna JSON con resultado de la operación

**Código principal:**
```php
$texto = "UPDATE sismareport.email_inbound 
          SET leido = 1 
          WHERE id = '$idemail' AND idagente = '$idagente' AND leido = 0";
```

#### 2.2 `/var/www/html/agent/atenciones.php` 🔄 MODIFICADO

**Modificaciones realizadas:**

**A. Case 2 (Emails) - Línea ~102:**
```php
case 2: 	
    $icono='mail_40px';
    $ejecutar="inbound_click_2('".$id_interaccion."')";
    
    // Obtener información del email incluyendo estado de lectura
    $texto_email = "SELECT correo_subject, correo_from, leido FROM sismareport.email_inbound WHERE id = '{$id_gestion}'";
    $result_email = mysqli_query($link, $texto_email);
    $email_leido = 1; // Por defecto asumimos que está leído
    $correo_subject = '';
    $correo_from = '';
    
    if ($fila_email = mysqli_fetch_assoc($result_email)) {
        $email_leido = $fila_email['leido'];
        $correo_subject = $fila_email['correo_subject'];
        $correo_from = $fila_email['correo_from'];
    }
    mysqli_free_result($result_email);
    
    $nombre_apellido = $correo_from ? $correo_from : $ani;
    $ani=$fila_activos['nombre_cola'];
    $mostrar=1;
    break;
```

**B. Construcción HTML con resaltado - Línea ~283:**
```php
// Determinar si es un email no leído para aplicar resaltado
$email_no_leido = ($tipo_cola == 2 && isset($email_leido) && $email_leido == 0);

if ( (($tipo_cola==3) or ($tipo_cola==4) or ($tipo_cola==10) or ($tipo_cola==11)) && ($cant_msjes > 0))
    $aux .= '<a href="#"  class="list-group-item badge2" data-badge="'.$cant_msjes.'" onclick="'.$ejecutar.'" id="a_'.$fila_activos['id'].'">';
elseif ($email_no_leido)
    $aux .= '<a href="#"  class="list-group-item list-group-item-warning" style="font-weight: bold; background-color: #fff3cd; border-left: 4px solid #ffc107;" onclick="'.$ejecutar.'" id="a_'.$fila_activos['id'].'">';
else
    $aux .= '<a href="#"  class="list-group-item" onclick="'.$ejecutar.'" id="a_'.$fila_activos['id'].'">';
```

#### 2.3 `/var/www/html/agent/interacciones.php` 🔄 MODIFICADO

**Modificación en función inbound_click - Línea ~5058:**

Agregado después de la obtención de información del email:
```javascript
// Marcar email como leído
$.ajax({
    data: {'idemail': id_gestion},
    url: 'ajax/ajax_email_mark_read.php',
    dataType: 'json',
    type: 'post',
    success: function(markReadResponse) {
        console.log('Email marcado como leído:', markReadResponse);
        
        // Remover resaltado visual del elemento
        var emailElement = document.getElementById('a_' + id_inter_activa);
        if (emailElement) {
            emailElement.classList.remove('list-group-item-warning');
            emailElement.style.fontWeight = 'normal';
            emailElement.style.backgroundColor = '';
            emailElement.style.borderLeft = '';
        }
    },
    error: function() {
        console.log('Error al marcar email como leído');
    }
});
```

### 3. Sistema de Bandeja Independiente

#### 3.1 `/var/www/html/agent/ajax/ajax_email_inbox.php` 🔄 MODIFICADO

**Consulta actualizada - Línea ~34:**
```php
$texto = "SELECT i.id,i.correo_id,i.correo_uuid,i.correo_subject,i.correo_date,i.correo_from,i.qname,i.sitio,i.correo_cc,i.correo_to,i.state,i.idagente,i.leido,i.acuse,s.nombre as nombre_sitio, DATE_FORMAT(correo_date,'%d-%c-%Y') AS fecha, DATE_FORMAT(correo_date,'%k:%i') AS hora FROM sismareport.email_inbound AS i LEFT JOIN sisma.site AS s ON i.sitio = s.id WHERE (i.state = 2 AND i.idagente = '".$idagente."') AND ";
```

#### 3.2 `/var/www/html/agent/email_inbox.php` 🔄 MODIFICADO

**JavaScript actualizado - Línea ~120:**
```javascript
// Determinar estilo basado en si el correo está leído o no
var emailClass = 'list-group-item';
var emailStyle = '';

if (value["leido"] == '0') {
    // Correo asignado al agente pero no leído - resaltado
    emailClass += ' list-group-item-warning';
    emailStyle = ' style="font-weight: bold; background-color: #fff3cd; border-left: 4px solid #ffc107;"';
}
```

**Función viewEmail actualizada - Línea ~235:**
```javascript
// Marcar correo como leído antes de mostrar contenido
$.ajax({
    data: {'idemail': id},
    url: 'ajax/ajax_email_mark_read.php',
    dataType: 'json',
    type: 'post',
    success: function(markReadResponse) {
        console.log('Correo marcado como leído:', markReadResponse);
        
        if (markReadResponse.success && markReadResponse.affected_rows > 0) {
            // Remover resaltado visual
            var $emailElement = $('a[onclick*="viewEmail(' + id + ')"]');
            $emailElement.removeClass('list-group-item-warning');
            $emailElement.removeAttr('style');
            $emailElement.css('font-weight', 'normal');
            $emailElement.css('background-color', '');
            $emailElement.css('border-left', '');
        }
    },
    error: function() {
        console.log('Error al marcar correo como leído');
    }
});
```

---

## 🎯 Flujo de Estados del Sistema

### Estados de Correos Electrónicos

| Estado | Descripción | Comportamiento |
|--------|-------------|----------------|
| `0` | Nuevo (sin validar) | Se valida automáticamente |
| `1` | Encolado (después de validaciones) | Espera asignación |
| `2` | **Asignado al agente** | **Se puede resaltar si `leido=0`** |
| `3` | En trabajo | - |
| `4` | Finalizado | - |
| `5` | Lista negra | - |
| `6` | Pendiente | - |

### Campo `leido`

| Valor | Descripción | Apariencia |
|-------|-------------|------------|
| `0` | No leído por el agente | **Resaltado amarillo** |
| `1` | Leído por el agente | Normal |

---

## 🚀 Funcionamiento del Sistema

### 1. Correos Nuevos que Llegan
1. Correo llega al sistema (estado `0`)
2. Se valida y encola (estado `1`) 
3. Se asigna automáticamente al agente (estado `2`, `leido=0`)
4. **Aparece resaltado en interacciones.php**

### 2. Cuando el Agente Hace Clic en un Correo
1. Se ejecuta `inbound_click_2()` en `interacciones.php`
2. Se llama a `ajax_email_mark_read.php`
3. Se actualiza `leido = 1` en la base de datos
4. **Se remueve el resaltado visual instantáneamente**
5. Se muestra el contenido del correo

### 3. Actualización Visual
- **Resaltado**: Fondo amarillo (`#fff3cd`), borde izquierdo dorado (`#ffc107`), texto en negrita
- **Remoción**: Se eliminan todas las clases y estilos de resaltado
- **Tiempo real**: Los cambios se aplican inmediatamente sin recargar la página

---

## 📍 Ubicaciones de Acceso

### Sistema Principal (interacciones.php)
**URL:** `http://servidor/agent/interacciones.php`
- Sistema integrado principal del agente
- Los correos aparecen en la sección "Atenciones" 
- Resaltado automático para correos no leídos

### Bandeja Independiente (email_inbox.php)
**URL:** `http://servidor/agent/email_inbox.php`
- Bandeja de entrada independiente
- Sistema de paginación
- Mismo sistema de resaltado implementado

---

## 🔍 Testing y Verificación

### Comandos de Verificación

**1. Ver correos no leídos de un agente:**
```sql
SELECT id, state, idagente, leido, correo_subject 
FROM sismareport.email_inbound 
WHERE idagente = 1042 AND leido = 0 
ORDER BY id DESC LIMIT 5;
```

**2. Ver estados de correos recientes:**
```sql
SELECT id, state, idagente, leido, correo_subject 
FROM sismareport.email_inbound 
ORDER BY id DESC LIMIT 10;
```

**3. Marcar manualmente un correo como no leído (para testing):**
```sql
UPDATE sismareport.email_inbound 
SET leido = 0 
WHERE id = 1114;
```

### Logs de Depuración

**Archivo:** `/var/omega/logs/agent/ajax_email_mark_read_YYYYMMDD.log`
- Registra todas las operaciones de marcado como leído
- Útil para depuración y monitoreo

---

## 🔒 Consideraciones de Seguridad

1. **Validación de Agente**: Solo se marcan como leídos correos asignados al agente actual
2. **Sanitización**: Se valida el ID del correo como entero
3. **Estados Consistentes**: No se interfiere con el flujo de estados del sistema
4. **Transacciones**: Las operaciones de base de datos son atómicas

---

## 🎨 Especificaciones de Diseño

### Estilos de Resaltado
```css
/* Correo no leído */
.list-group-item-warning {
    font-weight: bold;
    background-color: #fff3cd;
    border-left: 4px solid #ffc107;
}
```

### Colores Utilizados
- **Fondo**: `#fff3cd` (amarillo claro)
- **Borde**: `#ffc107` (dorado/amarillo)
- **Texto**: Negrita (bold)

---

## 🐛 Troubleshooting

### Problemas Comunes

**1. El correo no se resalta:**
- Verificar que `leido = 0` en la base de datos
- Confirmar que el correo está asignado al agente actual
- Revisar logs en `/var/omega/logs/agent/`

**2. El resaltado no desaparece al hacer clic:**
- Verificar que `ajax_email_mark_read.php` es accesible
- Revisar la consola del navegador para errores JavaScript
- Confirmar que la sesión del agente es válida

**3. Los correos nuevos no aparecen resaltados:**
- Verificar el proceso de asignación automática (`get_asigna_correo.php`)
- Confirmar que el campo `leido` se crea con valor por defecto `0`

### Comandos de Diagnóstico

**Reiniciar procesos de correo:**
```bash
cd /var/www/html/apps
php get_email_control.php &
php get_valida_correo.php &
php get_asigna_correo.php &
```

**Ver logs en tiempo real:**
```bash
tail -f /var/omega/logs/agent/ajax_email_mark_read_$(date +%Y%m%d).log
```

---

## 📅 Historial de Cambios

| Fecha | Cambio | Descripción |
|-------|---------|-------------|
| 2025-08-18 | Creación inicial | Sistema completo de resaltado implementado |
| 2025-08-18 | Campo `leido` agregado | Adición de columna en `email_inbound` |
| 2025-08-18 | Integración completa | Sistema funcionando en ambas interfaces |

---

## ✅ Estado del Proyecto

**Estado:** ✅ **COMPLETADO Y FUNCIONAL**

**Componentes implementados:**
- [x] Campo `leido` en base de datos
- [x] Resaltado visual en `interacciones.php`
- [x] Resaltado visual en `email_inbox.php`
- [x] Endpoint para marcar como leído
- [x] Integración con JavaScript
- [x] Remoción automática de resaltado
- [x] Documentación completa

**Próximos pasos sugeridos:**
- Monitoreo del sistema en producción
- Optimización de consultas si es necesario
- Feedback de usuarios para mejoras

---

*Documentación creada el 18 de agosto de 2025*
*Sistema implementado por: José Garrido Silva*
