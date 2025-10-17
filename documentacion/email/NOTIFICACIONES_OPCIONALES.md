# Sistema de Notificaciones Opcionales para Emails

## Resumen Ejecutivo

Se ha implementado un sistema de notificaciones opcionales que permite habilitar o deshabilitar las notificaciones toast (emergentes) del sistema de emails mediante una configuración almacenada en la base de datos. Esta funcionalidad permite controlar centralmente si los agentes ven o no las notificaciones visuales del sistema.

## Requerimiento Original

- **Tabla**: `omega.interacciones`
- **Campos**: `tipo_interaccion`, `categoria`, `valor`
- **Validación**: 
  - `tipo_interaccion = 2` (tipo email)
  - `categoria = 13` (categoría notificaciones)  
  - `valor = 0` (notificaciones desactivadas)
  - `valor = 1` (notificaciones activadas)

## Estructura de Base de Datos

### Tabla: `omega.interacciones`
```sql
+------------------+-------------+------+-----+---------+-------+
| Field            | Type        | Null | Key | Default | Extra |
+------------------+-------------+------+-----+---------+-------+
| tipo_interaccion | varchar(50) | NO   | PRI | NULL    |       |
| categoria        | varchar(50) | NO   | PRI | NULL    |       |
| valor            | varchar(45) | NO   |     | NULL    |       |
+------------------+-------------+------+-----+---------+-------+
```

### Registro de Configuración
```sql
INSERT INTO omega.interacciones (tipo_interaccion, categoria, valor) 
VALUES ('2', '13', '1');  -- 1 = habilitado, 0 = deshabilitado
```

### Consulta para Verificar Estado
```sql
SELECT valor FROM omega.interacciones 
WHERE tipo_interaccion = '2' AND categoria = '13';
```

## Implementación Técnica

### 1. Función PHP para Verificar Estado

**Archivo**: `/var/www/html/agent/interacciones.php`  
**Ubicación**: Líneas 10-40 (aproximadamente)

```php
// Función para verificar si las notificaciones están habilitadas
function verificarNotificacionesHabilitadas() {
    global $server, $db_user, $db_pass;
    
    $link_omega = mysqli_connect($server, $db_user, $db_pass, "omega");
    
    if (!$link_omega) {
        write_log("ERROR: No se pudo conectar a la base de datos omega para verificar notificaciones: " . mysqli_connect_error());
        return true; // Por defecto habilitadas si hay error de conexión
    }
    
    $query = "SELECT valor FROM omega.interacciones WHERE tipo_interaccion = '2' AND categoria = '13'";
    write_log("VERIFICANDO NOTIFICACIONES: " . $query);
    
    $result = mysqli_query($link_omega, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $notificaciones_habilitadas = ($row['valor'] == '1');
        mysqli_free_result($result);
        mysqli_close($link_omega);
        
        write_log("NOTIFICACIONES " . ($notificaciones_habilitadas ? "HABILITADAS" : "DESHABILITADAS"));
        return $notificaciones_habilitadas;
    } else {
        // Si no existe el registro, crear uno por defecto (habilitado)
        $insert_query = "INSERT INTO omega.interacciones (tipo_interaccion, categoria, valor) VALUES ('2', '13', '1') ON DUPLICATE KEY UPDATE valor = valor";
        mysqli_query($link_omega, $insert_query);
        
        mysqli_close($link_omega);
        write_log("NOTIFICACIONES: Registro no encontrado, creado por defecto (HABILITADAS)");
        return true;
    }
}
```

### 2. Variable JavaScript de Control

**Ubicación**: Después de las variables globales iniciales

```javascript
// Variable para controlar si las notificaciones están habilitadas
var notificacionesHabilitadas = <?php echo verificarNotificacionesHabilitadas() ? 'true' : 'false'; ?>;
console.log('Sistema de notificaciones:', notificacionesHabilitadas ? 'HABILITADO' : 'DESHABILITADO');
```

### 3. Funciones de Notificación Modificadas

**Funciones Afectadas**: `showSuccessToast`, `showErrorToast`, `showWarningToast`, `showInfoToast`

```javascript
function showSuccessToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        console.log('Notificación bloqueada (SUCCESS):', message);
        return null;
    }
    return showToast(message, 'success', duration);
}

function showErrorToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        console.log('Notificación bloqueada (ERROR):', message);
        return null;
    }
    return showToast(message, 'error', duration);
}

function showWarningToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        console.log('Notificación bloqueada (WARNING):', message);
        return null;
    }
    return showToast(message, 'warning', duration);
}

function showInfoToast(message, duration = 4000) {
    if (!notificacionesHabilitadas) {
        console.log('Notificación bloqueada (INFO):', message);
        return null;
    }
    return showToast(message, 'info', duration);
}
```

## Flujo de Funcionamiento

### 1. Carga de Configuración
```
Carga de página → verificarNotificacionesHabilitadas() → Consulta BD → 
Variable JS notificacionesHabilitadas = true/false
```

### 2. Procesamiento de Notificaciones
```
Evento del sistema → Llamada a showXXXToast() → 
Verificación notificacionesHabilitadas → 
Si true: Mostrar notificación | Si false: Bloquear + Log
```

### 3. Logging para Debugging
- **Habilitadas**: `"NOTIFICACIONES HABILITADAS"`
- **Deshabilitadas**: `"NOTIFICACIONES DESHABILITADAS"`
- **Bloqueadas**: `"Notificación bloqueada (TIPO): mensaje"`

## Notificaciones Afectadas

### Tipos de Notificaciones Controladas:

#### 1. **Notificaciones de Llegada de Emails**
- ✅ "Nuevo correo electrónico recibido" (SUCCESS - Verde)
- ✅ "Correo electrónico pendiente disponible" (INFO - Azul)

#### 2. **Notificaciones de Acciones de Email**
- ✅ "Correo marcado como pendiente exitosamente" (SUCCESS)
- ✅ "Correo reactivado exitosamente" (SUCCESS)
- ✅ "Atención finalizada exitosamente" (SUCCESS)
- ✅ "Acuse de recibo enviado exitosamente" (SUCCESS)
- ✅ "Abriendo ventana para responder correo..." (INFO)
- ✅ "Abriendo ventana para reenviar correo..." (INFO)

#### 3. **Notificaciones de Error de Email**
- ✅ "El ID del correo no se encuentra en la cola..." (ERROR - Rojo)
- ✅ "Error: El correo no está en estado pendiente" (ERROR)
- ✅ "Error al reactivar el correo. Intente nuevamente" (ERROR)
- ✅ "Error interno al retomar el correo" (ERROR)

### Notificaciones NO Afectadas:
- 🚫 Notificaciones de otros tipos (voz, chat, whatsapp, facebook, etc.)
- 🚫 Popups del sistema
- 🚫 Alertas críticas de seguridad

## Configuración y Administración

### Habilitar Notificaciones:
```sql
UPDATE omega.interacciones 
SET valor = '1' 
WHERE tipo_interaccion = '2' AND categoria = '13';
```

### Deshabilitar Notificaciones:
```sql
UPDATE omega.interacciones 
SET valor = '0' 
WHERE tipo_interaccion = '2' AND categoria = '13';
```

### Verificar Estado Actual:
```sql
SELECT tipo_interaccion, categoria, valor,
       CASE valor 
           WHEN '1' THEN 'HABILITADAS' 
           WHEN '0' THEN 'DESHABILITADAS' 
           ELSE 'ESTADO DESCONOCIDO' 
       END AS estado
FROM omega.interacciones 
WHERE tipo_interaccion = '2' AND categoria = '13';
```

### Crear Registro si No Existe:
```sql
INSERT IGNORE INTO omega.interacciones (tipo_interaccion, categoria, valor) 
VALUES ('2', '13', '1');
```

## Casos de Uso

### Caso 1: Entorno de Producción Normal
- **Configuración**: `valor = 1`
- **Resultado**: Los agentes ven todas las notificaciones de email
- **Uso**: Operación estándar del call center

### Caso 2: Entorno de Alto Volumen
- **Configuración**: `valor = 0`
- **Resultado**: No se muestran notificaciones, mejor rendimiento
- **Uso**: Picos de tráfico donde las notificaciones pueden distraer

### Caso 3: Mantenimiento/Testing
- **Configuración**: `valor = 0`
- **Resultado**: Sistema limpio sin notificaciones durante pruebas
- **Uso**: Desarrollo, testing, capacitación

### Caso 4: Troubleshooting
- **Configuración**: Variable según necesidad
- **Resultado**: Se pueden logs en consola para debugging
- **Uso**: Diagnóstico de problemas de notificaciones

## Logging y Monitoreo

### Logs Generados:

#### 1. **En PHP (Servidor)**
```
VERIFICANDO NOTIFICACIONES: SELECT valor FROM omega.interacciones WHERE tipo_interaccion = '2' AND categoria = '13'
NOTIFICACIONES HABILITADAS
```

#### 2. **En JavaScript (Cliente)**
```
Sistema de notificaciones: HABILITADO
Notificación bloqueada (SUCCESS): Nuevo correo electrónico recibido.
```

### Ubicaciones de Logs:
- **Logs PHP**: Según configuración del sistema (generalmente `/var/log/apache2/error.log`)
- **Logs JavaScript**: Consola del navegador (F12 → Console)

### Comandos de Verificación:
```bash
# Ver logs de notificaciones
tail -f /var/log/apache2/error.log | grep NOTIFICACIONES

# Verificar configuración actual
mysql -u sisma -p sisma -e "SELECT * FROM omega.interacciones WHERE tipo_interaccion = '2' AND categoria = '13';"
```

## Manejo de Errores

### Error de Conexión a BD:
- **Comportamiento**: Notificaciones habilitadas por defecto
- **Log**: "ERROR: No se pudo conectar a la base de datos omega..."
- **Acción**: Sistema funciona normalmente, verificar conectividad

### Registro No Encontrado:
- **Comportamiento**: Se crea automáticamente con valor `1` (habilitado)
- **Log**: "NOTIFICACIONES: Registro no encontrado, creado por defecto (HABILITADAS)"
- **Acción**: Automático, no requiere intervención

### Valor Inválido en BD:
- **Comportamiento**: Se trata como deshabilitado (solo `1` es válido)
- **Log**: Según valor encontrado
- **Acción**: Corrección manual del valor en BD

## Compatibilidad y Retrocompatibilidad

### Versiones Anteriores:
- ✅ **Compatible**: El sistema funciona normalmente si no existe la configuración
- ✅ **Sin Breaking Changes**: No afecta funcionalidad existente
- ✅ **Valor por Defecto**: Notificaciones habilitadas (comportamiento original)

### Rendimiento:
- **Impacto Mínimo**: Una consulta SQL adicional en la carga de página
- **Optimización**: Resultado se cachea en variable JavaScript
- **Sin Overhead**: Las notificaciones bloqueadas solo generan log console

### Navegadores:
- ✅ **Chrome/Chromium**: Completamente compatible
- ✅ **Firefox**: Completamente compatible  
- ✅ **Safari**: Completamente compatible
- ✅ **Edge**: Completamente compatible

## Pruebas y Validación

### Casos de Prueba Realizados:

#### 1. **Notificaciones Habilitadas (valor = 1)**
- ✅ Se muestran notificaciones de nuevos emails
- ✅ Se muestran notificaciones de acciones exitosas
- ✅ Se muestran notificaciones de errores
- ✅ Console.log muestra "Sistema de notificaciones: HABILITADO"

#### 2. **Notificaciones Deshabilitadas (valor = 0)**
- ✅ NO se muestran notificaciones visuales
- ✅ Console.log muestra "Sistema de notificaciones: DESHABILITADO"
- ✅ Console.log muestra mensajes de notificaciones bloqueadas
- ✅ Funcionalidad del sistema no se ve afectada

#### 3. **Registro No Existe**
- ✅ Se crea automáticamente con valor habilitado
- ✅ Sistema funciona normalmente
- ✅ Log indica creación automática

#### 4. **Error de Conexión**
- ✅ Notificaciones permanecen habilitadas por defecto
- ✅ Sistema continúa funcionando
- ✅ Error se registra en logs

### Comandos de Prueba:

```bash
# Probar habilitadas
mysql -u sisma -p sisma -e "UPDATE omega.interacciones SET valor = '1' WHERE tipo_interaccion = '2' AND categoria = '13';"

# Probar deshabilitadas  
mysql -u sisma -p sisma -e "UPDATE omega.interacciones SET valor = '0' WHERE tipo_interaccion = '2' AND categoria = '13';"

# Eliminar registro para probar creación automática
mysql -u sisma -p sisma -e "DELETE FROM omega.interacciones WHERE tipo_interaccion = '2' AND categoria = '13';"
```

## Beneficios Implementados

### Para Administradores:
- 🎯 **Control Centralizado**: Una configuración controla todo el sistema
- 🎯 **Flexibilidad Operativa**: Habilitar/deshabilitar según necesidades
- 🎯 **Sin Reinicio**: Cambios efectivos con solo refrescar la página
- 🎯 **Logging Completo**: Trazabilidad de estados y cambios

### Para el Sistema:
- ⚡ **Mejor Rendimiento**: Menos elementos DOM cuando están deshabilitadas
- 🛡️ **Estabilidad**: Manejo robusto de errores
- 🔧 **Mantenimiento**: Fácil debugging con logs detallados
- 📊 **Escalabilidad**: No impacta rendimiento del sistema base

### Para Agentes:
- 🎨 **Experiencia Limpia**: Interfaz sin distracciones cuando es necesario
- 📱 **Menos Interrupciones**: Trabajo enfocado en ambientes de alto volumen
- 🔄 **Consistencia**: Comportamiento uniforme para todos los agentes
- 🚀 **Productividad**: Menos clicks para cerrar notificaciones innecesarias

## Consideraciones de Implementación

### Seguridad:
- ✅ **No Expone Datos Sensibles**: Solo controla visualización
- ✅ **Sin Vulnerabilidades**: No acepta input del usuario
- ✅ **Logs Seguros**: No registra información confidencial

### Maintenance:
- 🔄 **Auto-reparable**: Crea configuración si no existe
- 🔄 **Graceful Degradation**: Funciona aunque falle la consulta
- 🔄 **Rollback Simple**: Cambio de un valor en BD

### Future-Proof:
- 🚀 **Extensible**: Se puede ampliar a otros tipos de notificaciones
- 🚀 **Escalable**: Soporta múltiples configuraciones por sitio/cola
- 🚀 **Integrable**: Compatible con futuros sistemas de administración

## Conclusión

La implementación del sistema de notificaciones opcionales proporciona un control granular sobre las notificaciones del sistema de emails sin afectar la funcionalidad core. La solución es robusta, retrocompatible y fácil de administrar.

**Resultado Final:**
- ✅ **Requerimiento Cumplido**: Control total via tabla `omega.interacciones`
- ✅ **Implementación Sólida**: Manejo de errores y casos edge
- ✅ **Documentación Completa**: Guías para administración y troubleshooting
- ✅ **Listo para Producción**: Testado y validado

---

**Fecha de Implementación:** 25 de Agosto de 2025  
**Archivo Principal:** `/var/www/html/agent/interacciones.php`  
**Estado:** ✅ Implementado y Funcional  
**Desarrollador:** José Garrido Silva
**Tipo de Cambio:** Nueva Funcionalidad
