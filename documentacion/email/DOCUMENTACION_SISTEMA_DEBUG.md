# Sistema de Debug para JavaScript en PHP

## 📋 Tabla de Contenidos
1. [Descripción General](#descripción-general)
2. [Instalación](#instalación)
3. [Configuración](#configuración)
4. [Uso Básico](#uso-básico)
5. [Uso Avanzado](#uso-avanzado)
6. [Control del Sistema](#control-del-sistema)
7. [Ejemplos Prácticos](#ejemplos-prácticos)
8. [Troubleshooting](#troubleshooting)
9. [Migración desde console.log](#migración-desde-consolelog)

---

## Descripción General

Este sistema permite **controlar todos los logs de JavaScript** en archivos PHP con múltiples bloques `<script>` mediante una **única variable de configuración**. 

### ✅ **Ventajas:**
- **Un solo switch** para habilitar/deshabilitar todos los logs
- **No requiere comentar código** línea por línea
- **Funciona con múltiples bloques `<script>`**
- **Preserva console.error y console.warn** para errores críticos
- **Sistema de módulos** para control granular
- **Fácil migración** desde console.log existente

### 🎯 **Casos de Uso:**
- Desarrollo vs Producción
- Debugging específico por módulos
- Control dinámico desde consola del navegador
- Archivos PHP con múltiples scripts JavaScript

---

## Instalación

### Método 1: Script Automático (Recomendado)

1. **Crear el script de instalación:**
```bash
# Ubicarse en el directorio del proyecto
cd /var/www/html/agent

# El script replace-console-logs.sh ya está creado
chmod +x replace-console-logs.sh
```

2. **Ejecutar el script:**
```bash
./replace-console-logs.sh
```

3. **Verificar la instalación:**
```bash
# Verificar que se creó el backup
ls -la *.backup.*

# Verificar que se agregó el sistema
grep -n "DEBUG_MODE" interacciones.php
```

### Método 2: Manual

1. **Agregar el sistema al primer `<script>` del archivo:**
```javascript
<script>
// === SISTEMA DE DEBUG INTEGRADO ===
const DEBUG_MODE = true; // Cambiar a false para producción

function debugLog(...args) {
    if (DEBUG_MODE) {
        console.log('[DEBUG]', ...args);
    }
}

function debugInfo(...args) {
    if (DEBUG_MODE) {
        console.info('[INFO]', ...args);
    }
}

function debugWarn(...args) {
    if (DEBUG_MODE) {
        console.warn('[WARN]', ...args);
    }
}

function debugError(...args) {
    if (DEBUG_MODE) {
        console.error('[ERROR]', ...args);
    }
}

// Logger avanzado
const Logger = {
    debug: (msg, module = 'general') => DEBUG_MODE && console.log(`[${module.toUpperCase()}]`, msg),
    info: (msg, module = 'general') => DEBUG_MODE && console.info(`[INFO][${module.toUpperCase()}]`, msg),
    warn: (msg, module = 'general') => DEBUG_MODE && console.warn(`[WARN][${module.toUpperCase()}]`, msg),
    error: (msg, module = 'general') => DEBUG_MODE && console.error(`[ERROR][${module.toUpperCase()}]`, msg)
};

// === FIN SISTEMA DE DEBUG ===
</script>
```

2. **Reemplazar console.log existentes:**
```bash
# Reemplazar console.log por debugLog
sed -i 's/console\.log(/debugLog(/g' archivo.php

# Reemplazar console.info por debugInfo
sed -i 's/console\.info(/debugInfo(/g' archivo.php
```

---

## Configuración
```bash
#verificamos que exista el archivo

cd /var/www/html/agent && ls -la email_outbound.php


#ejecutamos el script para procesar el archivo

cd /var/www/html/agent && ./replace-console-logs.sh email_outbound.php

#verificamos que todo se aplico correctamente

#cuantos archivos se modificaron
cd /var/www/html/agent && grep -c "debugLog" email_outbound.php

#cuantos console log quedan


cd /var/www/html/agent && grep -c "console\.log" email_outbound.php

#entrar al archivo y envolver el script insertado al inicio con etiquetas script


```bash

### Variable Principal

La configuración se controla mediante una variable en la **línea 125** del archivo:

```javascript
const DEBUG_MODE = true;  // Para desarrollo
const DEBUG_MODE = false; // Para producción
```

### Ubicación en el Archivo

El sistema debe estar en el **primer bloque `<script>`** para que funcione en todos los scripts posteriores:

```php
<!DOCTYPE html>
<html>
<head>
    <script>
    // ⭐ SISTEMA DE DEBUG DEBE IR AQUÍ (PRIMER SCRIPT)
    const DEBUG_MODE = true;
    // ... resto del sistema
    </script>
</head>
<body>
    <!-- Contenido HTML -->
    
    <script>
    // ✅ Aquí ya funciona debugLog()
    debugLog("Este log funcionará");
    </script>
    
    <!-- Más contenido -->
    
    <script>
    // ✅ Y aquí también
    debugLog("Este también funcionará");
    </script>
</body>
</html>
```

---

## Uso Básico

### Funciones Disponibles

| Función Original | Nueva Función | Descripción |
|-----------------|---------------|-------------|
| `console.log()` | `debugLog()` | Logs generales de debug |
| `console.info()` | `debugInfo()` | Información general |
| `console.warn()` | `debugWarn()` | Advertencias |
| `console.error()` | `debugError()` | Errores |

### Ejemplos de Uso

```javascript
// Antes
console.log("Usuario logueado:", usuario);
console.info("Datos cargados:", datos);

// Después  
debugLog("Usuario logueado:", usuario);
debugInfo("Datos cargados:", datos);

// Estos NO cambian (siempre activos)
console.warn("Advertencia importante");
console.error("Error crítico");
```

### Control On/Off

```javascript
// Habilitar todos los logs
const DEBUG_MODE = true;

// Deshabilitar todos los logs
const DEBUG_MODE = false;
```

---

## Uso Avanzado

### Logger con Módulos

Para un control más granular, usa el objeto `Logger`:

```javascript
// Sintaxis: Logger.nivel(mensaje, módulo)
Logger.debug("Ajax iniciado", "ajax");
Logger.info("Usuario autenticado", "auth");  
Logger.warn("Token expirando pronto", "session");
Logger.error("Error en base de datos", "database");
```

### Salida en Consola

```
[AJAX] Ajax iniciado
[INFO][AUTH] Usuario autenticado
[WARN][SESSION] Token expirando pronto
[ERROR][DATABASE] Error en base de datos
```

### Módulos Sugeridos

| Módulo | Uso |
|--------|-----|
| `ajax` | Llamadas AJAX/API |
| `auth` | Autenticación y sesiones |
| `ui` | Eventos de interfaz |
| `email` | Procesamiento de emails |
| `database` | Operaciones de BD |
| `validation` | Validaciones de formularios |
| `interacciones` | Lógica específica del sistema |

---

## Control del Sistema

### 1. Control Estático (Archivo)

Editar línea 125 en `interacciones.php`:

```javascript
// Para desarrollo
const DEBUG_MODE = true;

// Para producción  
const DEBUG_MODE = false;
```

### 2. Control Dinámico (Consola del Navegador)

```javascript
// Deshabilitar temporalmente
DEBUG_MODE = false;

// Habilitar temporalmente
DEBUG_MODE = true;

// Verificar estado actual
console.log("Debug mode:", DEBUG_MODE);
```

### 3. Control por Entorno

```javascript
// Detección automática de entorno
const DEBUG_MODE = window.location.hostname === 'localhost' || 
                   window.location.hostname.includes('dev') ||
                   window.location.hostname.includes('test');
```

---

## Ejemplos Prácticos

### Ejemplo 1: Debug de AJAX

```javascript
// Antes
$.ajax({
    url: 'ajax_endpoint.php',
    type: 'POST',
    data: formData,
    success: function(response) {
        console.log("Respuesta recibida:", response);
        console.log("Procesando datos...");
    },
    error: function(xhr, status, error) {
        console.log("Error AJAX:", error);
    }
});

// Después
$.ajax({
    url: 'ajax_endpoint.php', 
    type: 'POST',
    data: formData,
    success: function(response) {
        Logger.debug("Respuesta recibida: " + JSON.stringify(response), "ajax");
        Logger.info("Procesando datos...", "ajax");
    },
    error: function(xhr, status, error) {
        Logger.error("Error AJAX: " + error, "ajax");
    }
});
```

### Ejemplo 2: Debug de Validaciones

```javascript
function validarFormulario() {
    debugLog("Iniciando validación de formulario");
    
    const email = $('#email').val();
    Logger.debug("Email a validar: " + email, "validation");
    
    if (!email.includes('@')) {
        Logger.warn("Email inválido detectado", "validation");
        return false;
    }
    
    Logger.info("Validación exitosa", "validation");
    return true;
}
```

### Ejemplo 3: Debug de Eventos UI

```javascript
$('#boton-enviar').click(function() {
    Logger.debug("Click en botón enviar", "ui");
    
    if (validarFormulario()) {
        Logger.info("Formulario válido, enviando...", "ui");
        enviarFormulario();
    } else {
        Logger.warn("Formulario inválido, deteniendo envío", "ui");
    }
});
```

---

## Troubleshooting

### Problema 1: debugLog no está definido

**Error:** `ReferenceError: debugLog is not defined`

**Causa:** El sistema de debug no está cargado antes de usarlo.

**Solución:**
1. Verificar que el sistema esté en el **primer** `<script>` del archivo
2. Verificar que no haya errores de sintaxis en el sistema de debug

```javascript
// ✅ Correcto - Sistema en primer script
<script>
const DEBUG_MODE = true;
function debugLog(...args) { /* ... */ }
</script>

<script>
debugLog("Esto funcionará"); // ✅
</script>

// ❌ Incorrecto - Sistema después del uso
<script>
debugLog("Esto fallará"); // ❌ ReferenceError
</script>

<script>
const DEBUG_MODE = true;
function debugLog(...args) { /* ... */ }
</script>
```

### Problema 2: Los logs no aparecen

**Causa:** `DEBUG_MODE = false`

**Solución:**
```javascript
// Verificar en consola del navegador
console.log("DEBUG_MODE actual:", DEBUG_MODE);

// Habilitar temporalmente
DEBUG_MODE = true;
debugLog("Test"); // Ahora debería aparecer
```

### Problema 3: Error de recursión infinita

**Error:** `RangeError: Maximum call stack size exceeded`

**Causa:** Función llamándose a sí misma.

**Solución:** Verificar que las funciones usen `console.log` y no `debugLog`:

```javascript
// ❌ Incorrecto (recursión infinita)
function debugLog(...args) {
    if (DEBUG_MODE) {
        debugLog('[DEBUG]', ...args); // ❌ Se llama a sí misma
    }
}

// ✅ Correcto
function debugLog(...args) {
    if (DEBUG_MODE) {
        console.log('[DEBUG]', ...args); // ✅ Llama a console.log
    }
}
```

### Problema 4: No funciona en todos los scripts

**Causa:** Variables no están en scope global.

**Solución:** Usar `window` para hacer las funciones globales:

```javascript
// Agregar al sistema de debug
window.debugLog = function(...args) {
    if (DEBUG_MODE) {
        console.log('[DEBUG]', ...args);
    }
};
```

---

## Migración desde console.log

### Paso a Paso

1. **Hacer backup del archivo:**
```bash
cp interacciones.php interacciones.php.backup
```

2. **Contar console.log existentes:**
```bash
grep -c "console\.log" interacciones.php
```

3. **Ejecutar migración automática:**
```bash
./replace-console-logs.sh
```

4. **Verificar resultados:**
```bash
# Verificar que se agregó el sistema
grep -n "DEBUG_MODE" interacciones.php

# Verificar que se reemplazaron los logs
grep -c "debugLog" interacciones.php

# Verificar que no quedan console.log
grep -c "console\.log" interacciones.php
```

### Migración Manual Selectiva

Si prefieres migrar gradualmente:

```bash
# Reemplazar solo en funciones específicas
sed -i '/function miFuncion/,/^}/ s/console\.log(/debugLog(/g' archivo.php

# Reemplazar solo en bloques específicos
sed -i '/<!-- INICIO BLOQUE -->/,/<!-- FIN BLOQUE -->/s/console\.log(/debugLog(/g' archivo.php
```

### Verificación Post-Migración

```javascript
// Agregar al final del primer script para verificar
if (DEBUG_MODE) {
    debugLog("✅ Sistema de debug cargado correctamente");
    Logger.debug("✅ Logger avanzado funcionando", "system");
}
```

---

## Mejores Prácticas

### 1. Nomenclatura de Módulos
- Usar nombres cortos y descriptivos
- Mantener consistencia en todo el proyecto
- Usar snake_case o camelCase

### 2. Niveles de Log
```javascript
// Para desarrollo detallado
Logger.debug("Variable X = " + x, "debug");

// Para información general  
Logger.info("Proceso completado", "process");

// Para advertencias importantes
Logger.warn("Recurso casi agotado", "system");

// Para errores críticos (siempre activos)
console.error("Error fatal:", error);
```

### 3. Estructuración de Mensajes
```javascript
// ✅ Bueno - Descriptivo y con contexto
Logger.debug("AJAX response received: " + JSON.stringify(data), "ajax");

// ✅ Bueno - Con identificadores  
Logger.info("User #" + userId + " authenticated successfully", "auth");

// ❌ Malo - Muy vago
debugLog("data");

// ❌ Malo - Sin contexto
Logger.debug(response, "ajax");
```

### 4. Control por Entorno
```javascript
// Configuración automática basada en URL
const DEBUG_MODE = (() => {
    const hostname = window.location.hostname;
    const isDev = hostname.includes('localhost') || 
                  hostname.includes('dev') || 
                  hostname.includes('test');
    
    console.log(`🐛 Debug mode: ${isDev ? 'ENABLED' : 'DISABLED'} (${hostname})`);
    return isDev;
})();
```

---

## Integración con IDEs

### Visual Studio Code

Agregar snippet para debugging rápido:

```json
// .vscode/snippets.code-snippets
{
    "Debug Log": {
        "prefix": "dlog",
        "body": [
            "debugLog('$1:', $2);"
        ],
        "description": "Debug log with label"
    },
    "Logger Debug": {
        "prefix": "ldbg", 
        "body": [
            "Logger.debug('$1', '$2');"
        ],
        "description": "Logger debug with module"
    }
}
```

### PHPStorm

Crear Live Template:
- **Abbreviation:** `dlog`
- **Template text:** `debugLog('$VAR$:', $VAR$);`

---

## Monitoreo y Estadísticas

### Contador de Logs

```javascript
// Agregar al sistema de debug
const DebugStats = {
    count: 0,
    
    increment() {
        this.count++;
        if (this.count % 100 === 0) {
            console.info(`📊 Debug logs emitidos: ${this.count}`);
        }
    },
    
    reset() {
        this.count = 0;
        console.info('📊 Contador de debug reseteado');
    }
};

// Modificar debugLog para incluir contador
const originalDebugLog = debugLog;
debugLog = function(...args) {
    DebugStats.increment();
    return originalDebugLog(...args);
};
```

### Filtros en Consola

```javascript
// Para filtrar por módulo en consola del navegador
console.log('%c Filtrar por [AJAX]', 'color: blue; font-weight: bold');
```

---

## Casos de Uso Específicos

### Debug de Performance

```javascript
function debugPerformance(label, fn) {
    if (!DEBUG_MODE) return fn();
    
    const start = performance.now();
    Logger.debug(`⏱️ Iniciando: ${label}`, "performance");
    
    const result = fn();
    
    const end = performance.now();
    Logger.debug(`⏱️ Completado: ${label} (${(end - start).toFixed(2)}ms)`, "performance");
    
    return result;
}

// Uso
debugPerformance("Carga de datos", () => {
    // código a medir
    return cargarDatos();
});
```

### Debug Condicional

```javascript
// Debug solo para usuarios específicos
const DEBUG_MODE = window.currentUser?.role === 'admin' || 
                   window.currentUser?.debug === true;

// Debug solo en horarios específicos  
const DEBUG_MODE = new Date().getHours() >= 9 && new Date().getHours() <= 17;
```

---

## Archivos de Configuración

### debug-config.js (Opcional)

Para proyectos grandes, crear archivo separado:

```javascript
// /js/debug-config.js
window.DebugConfig = {
    enabled: true,
    modules: {
        ajax: true,
        ui: true, 
        auth: true,
        email: false  // Deshabilitar módulo específico
    },
    
    // Método para control dinámico
    toggle(module, state) {
        if (module) {
            this.modules[module] = state;
            console.log(`📝 Módulo ${module}: ${state ? 'ON' : 'OFF'}`);
        } else {
            this.enabled = !this.enabled;
            console.log(`📝 Debug general: ${this.enabled ? 'ON' : 'OFF'}`);
        }
    }
};
```

---

*Documentación del Sistema de Debug v1.0*  
*Actualizado: 22 de septiembre de 2025*  
*Proyecto: Sistema OMEGA CCS*