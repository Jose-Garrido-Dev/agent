# Configuración de Tipificación Obligatoria para Emails

## Descripción
Sistema de configuración flexible para determinar cuándo el motivo es obligatorio al cerrar interacciones de email.

## Ubicación de Configuración
**Base de Datos:** `omega.interacciones`  
**Filtros:** `tipo_interaccion = 2` AND `categoria = 14`  
**Campo Valor:** `valor` (0 o 1)

## Modos de Configuración

### Modo 0: Solo Obligatorio Sin Respuesta (Comportamiento Original)
```sql
UPDATE omega.interacciones SET valor = 0 WHERE tipo_interaccion = 2 AND categoria = 14;
```

**Comportamiento:**
- ✅ **Con respuesta:** Si el agente respondió el email → Motivo NO requerido
- ❌ **Sin respuesta:** Si el agente NO respondió → Motivo SÍ requerido

### Modo 1: Siempre Obligatorio
```sql
UPDATE omega.interacciones SET valor = 1 WHERE tipo_interaccion = 2 AND categoria = 14;
```

**Comportamiento:**
- 🔒 **Todos los casos:** Motivo ALWAYS requerido, independiente si se respondió o no

## Scripts de Gestión

### Consultar Configuración Actual
```bash
cd /var/www/html/agent/scripts
php config_tipificacion_email.php
```

### Configurar Modo 0 (Solo sin respuesta)
```bash
cd /var/www/html/agent/scripts
php config_tipificacion_email.php 0
```

### Configurar Modo 1 (Siempre obligatorio)
```bash
cd /var/www/html/agent/scripts
php config_tipificacion_email.php 1
```

## Implementación Técnica

### Archivo Modificado
- **`/var/www/html/agent/ajax/ajax_finalizar_atencion.php`**

### Lógica Implementada
```php
// Consultar configuración
$texto_config = "SELECT valor FROM omega.interacciones WHERE tipo_interaccion = 2 AND categoria = 14 LIMIT 1";
$result_config = mysqli_query($link, $texto_config);
$motivo_siempre_obligatorio = 0; // Valor por defecto

if ($result_config && mysqli_num_rows($result_config) > 0) {
    $fila_config = mysqli_fetch_array($result_config);
    $motivo_siempre_obligatorio = intval($fila_config['valor']);
}

// Determinar si se requiere motivo
$requiere_motivo = false;
if ($motivo_siempre_obligatorio == 1) {
    // Motivo SIEMPRE obligatorio para todos los emails
    $requiere_motivo = (trim($motivo) == '');
} else {
    // Comportamiento actual: Solo obligatorio si no se ha contestado
    $requiere_motivo = ((trim($motivo) == '') && ($cant <= 0));
}
```

### Variables de Control
- **`$motivo_siempre_obligatorio`**: 0 o 1 según configuración
- **`$cant`**: Número de respuestas enviadas (queue_stats con qevent='3')
- **`$motivo`**: Motivo ingresado en report_email
- **`$requiere_motivo`**: Boolean que determina si debe rechazar el cierre

## Logs de Depuración

El sistema genera logs detallados para troubleshooting:

```log
Consultando configuración tipificación: SELECT valor FROM omega.interacciones WHERE tipo_interaccion = 2 AND categoria = 14 LIMIT 1
Configuración encontrada - motivo_siempre_obligatorio: 1
Modo: SIEMPRE OBLIGATORIO - Requiere motivo: SI
No puede terminar la atencion - MOTIVO SIEMPRE OBLIGATORIO configurado
```

## Casos de Uso

### Caso 1: Cliente Requiere Tipificación Completa
**Configuración:** Modo 1 (Siempre obligatorio)
**Resultado:** Todos los emails requieren motivo sin excepción

### Caso 2: Cliente Flexible con Tipificación
**Configuración:** Modo 0 (Solo sin respuesta)  
**Resultado:** Solo emails no contestados requieren motivo

## Ventajas del Sistema

1. **🔧 Configurable:** Se cambia desde base de datos o script
2. **🔄 Dinámico:** No requiere restart ni redeployment
3. **📝 Trazable:** Logs detallados de decisiones
4. **⚡ Compatible:** Mantiene comportamiento original como opción
5. **🎛️ Granular:** Control específico por tipo de interacción

## Estructura de Datos

```sql
-- Verificar configuración actual
SELECT * FROM omega.interacciones 
WHERE tipo_interaccion = 2 AND categoria = 14;

-- Campos relevantes:
-- tipo_interaccion: 2 (Email)
-- categoria: 14 (Tipificaciones motivo)  
-- valor: 0 (Solo sin respuesta) | 1 (Siempre obligatorio)
```

## Compatibilidad

- ✅ **Mantiene funcionalidad existente** cuando valor = 0
- ✅ **Extiende capacidades** cuando valor = 1  
- ✅ **Sin impacto en otros tipos** de interacciones (Chat, WhatsApp, etc.)
- ✅ **Fallback seguro** si no hay configuración (comportamiento original)

---
**Fecha de Implementación:** 29 de agosto de 2025  
**Versión:** 1.0  
**Estado:** Productivo
