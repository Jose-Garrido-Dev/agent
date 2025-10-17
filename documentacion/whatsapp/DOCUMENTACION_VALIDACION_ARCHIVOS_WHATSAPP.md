# Sistema de Validación de Archivos WhatsApp - Documentación Técnica

**Autor:** José Garrido Silva  
**Fecha:** 1 de octubre de 2025  
**Versión:** 1.0  
**Cliente:** HDI - Sistema Omega  

---

## Índice

1. [Resumen Ejecutivo](#resumen-ejecutivo)
2. [Arquitectura del Sistema](#arquitectura-del-sistema)
3. [Configuración de Base de Datos](#configuración-de-base-de-datos)
4. [Clases y Componentes](#clases-y-componentes)
5. [Flujo de Validación](#flujo-de-validación)
6. [Configuración de Archivos](#configuración-de-archivos)
7. [Respuestas Automáticas](#respuestas-automáticas)
8. [Logging y Monitoreo](#logging-y-monitoreo)
9. [Casos de Uso](#casos-de-uso)
10. [Funcionalidades Pendientes](#funcionalidades-pendientes)
11. [Troubleshooting](#troubleshooting)
12. [API de Referencia](#api-de-referencia)

---

## Resumen Ejecutivo

El Sistema de Validación de Archivos WhatsApp es una solución integral que permite:

- **Validación automática** de tipos y tamaños de archivos enviados por clientes
- **Respuestas automáticas** a clientes cuando se rechazan archivos
- **Configuración flexible** por tipo de archivo desde base de datos
- **Logging completo** de archivos rechazados para auditoría
- **Interfaz visual** clara para agentes que muestra archivos válidos/rechazados

### Características Principales

✅ **Validación en tiempo real** durante la visualización de conversaciones  
✅ **Base de datos centralizada** para configuración de políticas  
✅ **Mensajes personalizables** por tipo de error  
✅ **Respuestas automáticas** vía WhatsApp API  
✅ **Manejo de errores robusto** con fallback seguro  

---

## Arquitectura del Sistema

```
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   Cliente       │───▶│  ITD Webhook     │───▶│  Validación     │
│   WhatsApp      │    │  Inbound         │    │  de Archivos    │
└─────────────────┘    └──────────────────┘    └─────────────────┘
                                                        │
                                                        ▼
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   Agente        │◀───│  obtiene_        │◀───│  Base de Datos  │
│   Interface     │    │  conversacion.php│    │  omega          │
└─────────────────┘    └──────────────────┘    └─────────────────┘
                                                        │
                                                        ▼
                                               ┌─────────────────┐
                                               │  Respuesta      │
                                               │  Automática     │
                                               │  WhatsApp       │
                                               └─────────────────┘
```

### Componentes del Sistema

1. **Frontend (Agente)**: `obtiene_conversacion.php`
2. **Backend (Validación)**: `config_whatsapp_files.php`
3. **Base de Datos**: `omega.ws_file_config`
4. **API Externa**: ITD WhatsApp API
5. **Logging**: Sistema de logs centralizado

---

## Configuración de Base de Datos

### Tabla: `omega.ws_file_config`

```sql
CREATE TABLE `ws_file_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_archivo` varchar(10) NOT NULL,
  `categoria` enum('documento','imagen','audio','video','otros') NOT NULL DEFAULT 'otros',
  `permitido_envio` tinyint(1) NOT NULL DEFAULT 1,
  `permitido_recepcion` tinyint(1) NOT NULL DEFAULT 1,
  `tamano_maximo_mb` decimal(10,2) NOT NULL DEFAULT 10.00,
  `mensaje_error_tipo` text DEFAULT NULL,
  `mensaje_error_tamano` text DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_modificacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipo_archivo` (`tipo_archivo`),
  KEY `categoria` (`categoria`),
  KEY `activo` (`activo`)
);
```

### Configuraciones Actuales

| Tipo | Recepción | Tamaño Max | Mensaje Error |
|------|-----------|------------|---------------|
| `exe` | ❌ No | - | Por motivos de seguridad, no se permiten archivos ejecutables |
| `dll` | ❌ No | - | (Sin configurar - usa mensaje genérico) |
| `bin` | ❌ No | - | No se permiten archivos de este tipo por seguridad |
| `bat` | ❌ No | - | No se permiten archivos de script por seguridad |
| `pdf` | ✅ Sí | 10 MB | - |
| `doc` | ✅ Sí | 10 MB | - |
| `jpg` | ✅ Sí | 5 MB | - |

### Tabla: `omega.ws_config`

Configuración global del sistema:

```sql
-- Configuración global de validación
INSERT INTO ws_config (number, app, tipo_atencion, validacion, tipo_validacion, nombre_validacion) 
VALUES ('GLOBAL_FILES', 'CONFIG', 1, 1, 1, 'validacion_archivos_activa');
```

---

## Clases y Componentes

### Clase: `WhatsAppFileConfig`

**Ubicación:** `/var/www/html/apps/config_whatsapp_files.php`

#### Constructor
```php
public function __construct($mysql_connection)
```
- Recibe conexión MySQL activa
- Carga automáticamente configuración desde BD
- Inicializa cache interno

#### Métodos Principales

##### `validateClientFile($filename, $size_mb, $uniqueid, $client_number)`
```php
/**
 * Valida archivo enviado por cliente
 * @param string $filename Nombre del archivo
 * @param float $size_mb Tamaño en MB
 * @param string $uniqueid ID de conversación
 * @param string $client_number Número del cliente
 * @return array ['valid' => bool, 'auto_message' => string, 'code' => string]
 */
```

**Códigos de Respuesta:**
- `VALID`: Archivo válido
- `EXTENSION_NOT_CONFIGURED`: Extensión no configurada (tratado como `.bin`)
- `RECEPTION_NOT_ALLOWED`: Tipo no permitido
- `SIZE_EXCEEDED`: Tamaño excedido

##### `shouldSendAutoResponse()`
```php
/**
 * Verifica si las respuestas automáticas están habilitadas
 * @return bool
 */
```

##### `sendAutoResponseToClient($uniqueid, $client_number, $message)`
```php
/**
 * Envía respuesta automática al cliente
 * @param string $uniqueid ID de conversación
 * @param string $client_number Número del cliente
 * @param string $message Mensaje a enviar
 * @return bool Éxito del envío
 */
```

---

## Flujo de Validación

### 1. Carga de Conversación
```php
// En obtiene_conversacion.php
include($_SERVER['DOCUMENT_ROOT']."/apps/config_whatsapp_files.php");
$fileConfig = new WhatsAppFileConfig($link);
```

### 2. Detección de Archivo
```php
// Extracción de extensión
$extension = strtolower(pathinfo($url_documento_local, PATHINFO_EXTENSION));

// Cálculo de tamaño
if (file_exists($_SERVER['DOCUMENT_ROOT'] . $url_documento_local)) {
    $file_size_bytes = filesize($_SERVER['DOCUMENT_ROOT'] . $url_documento_local);
    $file_size_mb = $file_size_bytes / (1024 * 1024);
}
```

### 3. Proceso de Validación
```php
// Validación completa
$validation_result = $fileConfig->validateClientFile(
    $url_documento_local, 
    $file_size_mb, 
    $uniqueid, 
    $client_number
);
```

### 4. Manejo de Resultado

#### Archivo Rechazado
```php
if (!$validation_result['valid']) {
    // 1. Log del rechazo
    write_log("🚫 ARCHIVO RECHAZADO: " . $validation_result['auto_message']);
    
    // 2. Interfaz visual para agente
    $respuesta .= '<div class="chat-bubble-cliente" style="background: #ffebee; border-left: 4px solid #f44336;">';
    $respuesta .= '<div style="color: #d32f2f;">❌ Archivo Rechazado</div>';
    $respuesta .= '<div>Motivo: ' . $validation_result['auto_message'] . '</div>';
    $respuesta .= '</div>';
    
    // 3. Respuesta automática al cliente
    if ($fileConfig->shouldSendAutoResponse() && !empty($client_number)) {
        $fileConfig->sendAutoResponseToClient($uniqueid, $client_number, $validation_result['auto_message']);
    }
}
```

#### Archivo Válido
```php
else {
    // Procesamiento normal con descarga segura
    $filepath = getLocalFilePath($url_documento_local, basename($url_documento_local, '.'.$extension));
    $url_descargar = generateSecureMediaUrl($filepath, $uniqueid, 'download');
    
    // Interfaz normal para agente
    $respuesta .= '<div class="chat-bubble-cliente">';
    $respuesta .= '<a href="'.$url_descargar.'">💾 Descargar</a>';
    $respuesta .= '</div>';
}
```

---

## Configuración de Archivos

### Tipos Permitidos por Defecto

#### Documentos
- **PDF** (10 MB max)
- **Word** (.doc, .docx - 10 MB max)
- **Excel** (.xls, .xlsx - 10 MB max)
- **PowerPoint** (.ppt, .pptx - 10 MB max)
- **Texto** (.txt - 1 MB max)

#### Imágenes
- **JPEG** (.jpg, .jpeg - 5 MB max)
- **PNG** (.png - 5 MB max)
- **GIF** (.gif - 2 MB max)

#### Comprimidos
- **ZIP** (.zip - 20 MB max)
- **RAR** (.rar - 20 MB max)

### Tipos Bloqueados por Seguridad

#### Ejecutables
- **EXE** - Archivos ejecutables Windows
- **DLL** - Librerías dinámicas
- **BIN** - Archivos binarios genéricos
- **COM** - Archivos de comando DOS

#### Scripts
- **BAT** - Scripts de lote Windows
- **CMD** - Scripts de comando
- **SCR** - Protectores de pantalla ejecutables
- **PIF** - Archivos de información de programa

### Manejo de Extensiones No Configuradas

**⚠️ IMPORTANTE:** Cualquier archivo con extensión NO configurada en `ws_file_config` será **automáticamente tratado como `.bin`** y por tanto **RECHAZADO** por seguridad.

```php
// En validateClientFile()
if (!isset($this->config_cache[$extension])) {
    // Extensión no configurada = tratar como .bin = RECHAZAR
    $auto_message = $this->getGenericErrorMessage();
    return [
        'valid' => false,
        'auto_message' => $auto_message,
        'code' => 'EXTENSION_NOT_CONFIGURED'
    ];
}
```

---

## Respuestas Automáticas

### Configuración Global

Las respuestas automáticas se controlan desde `omega.ws_config`:

```sql
SELECT * FROM omega.ws_config WHERE number = 'GLOBAL_FILES';
```

### Mensajes por Tipo de Error

#### Archivo No Permitido
```
"Por motivos de seguridad, no se permiten archivos ejecutables. 
Por favor envíe su información en otro formato."
```

#### Tamaño Excedido
```
"El archivo que intenta enviar supera el tamaño máximo permitido de {X}MB."
```

#### Tipo No Configurado
```
"Lo sentimos, el tipo de archivo que intenta enviar no está permitido. 
Solo se permiten documentos PDF, Word, Excel, PowerPoint, archivos de texto y comprimidos."
```

### API de Envío

Las respuestas se envían a través de ITD WhatsApp API:

```php
// Configuración desde omega.ws_config
$api_url = "https://ida.itdchile.cl/api/v2/whatsapp/sendWhatsapp";
$jwt_token = "eyJhbGciOiJIUzUxMiJ9...";

// Payload
$data = [
    'number' => $client_number,
    'message' => $auto_message,
    'type' => 'text'
];
```

---

## Logging y Monitoreo

### Logs de Validación

**Ubicación:** `/var/omega/logs/link/`

#### Archivo Válido
```
[2025-10-01 14:30:15] ✅ ARCHIVO VÁLIDO: pdf (2.5MB)
[2025-10-01 14:30:15] 📁 Archivo: /whatsapp/documents/documento.pdf
[2025-10-01 14:30:15] 📞 Cliente: 56912345678
```

#### Archivo Rechazado
```
[2025-10-01 14:35:22] 🚫 ARCHIVO RECHAZADO: Por motivos de seguridad, no se permiten archivos ejecutables
[2025-10-01 14:35:22] 📁 Archivo: /whatsapp/documents/virus.exe (exe, 1.2MB)
[2025-10-01 14:35:22] 📞 Cliente: 56987654321
[2025-10-01 14:35:22] 📤 Enviando respuesta automática a cliente: 56987654321
[2025-10-01 14:35:23] ✅ Mensaje automático enviado exitosamente a WhatsApp
```

### Base de Datos de Rechazos

**Tabla:** `omega.ws_file_rejected_log`

```sql
CREATE TABLE `ws_file_rejected_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uniqueid` varchar(100) NOT NULL,
  `client_number` varchar(20) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `extension` varchar(10) NOT NULL,
  `size_mb` decimal(10,2) NOT NULL,
  `rejection_reason` varchar(50) NOT NULL,
  `auto_message_sent` text DEFAULT NULL,
  `fecha_rechazo` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_number` (`client_number`),
  KEY `fecha_rechazo` (`fecha_rechazo`)
);
```

---

## Casos de Uso

### Caso 1: Cliente Envía PDF Válido

**Flujo:**
1. Cliente envía PDF de 3MB via WhatsApp
2. ITD webhook almacena archivo en `/whatsapp/documents/`
3. Agente abre conversación
4. Sistema valida: PDF permitido, 3MB < 10MB límite
5. ✅ Archivo mostrado con botón "Descargar"
6. Sin respuesta automática (archivo válido)

### Caso 2: Cliente Envía Archivo .EXE

**Flujo:**
1. Cliente envía virus.exe via WhatsApp  
2. ITD webhook almacena archivo (convertido a .dll por BSP)
3. Agente abre conversación
4. Sistema valida: .dll no permitido en configuración
5. ❌ Archivo mostrado como "Rechazado" con mensaje
6. 📤 Respuesta automática enviada al cliente
7. 📝 Log de rechazo guardado

### Caso 3: Cliente Envía Archivo .UNKNOWN

**Flujo:**
1. Cliente envía archivo.unknown via WhatsApp
2. Sistema busca "unknown" en `ws_file_config` 
3. ❌ No encontrado → tratado como `.bin`
4. Archivo rechazado automáticamente
5. Mensaje genérico enviado al cliente

### Caso 4: Excel Demasiado Grande

**Flujo:**
1. Cliente envía reporte.xlsx de 15MB
2. Sistema valida: Excel permitido, pero 15MB > 10MB límite
3. ❌ Archivo rechazado por tamaño
4. Mensaje específico: "...supera el tamaño máximo de 10MB"

---

## Funcionalidades Pendientes

### 🚧 Configuración de Peso Cliente → Agente

**Estado:** PENDIENTE DE IMPLEMENTACIÓN

**Descripción:**
Actualmente el sistema solo valida archivos Cliente → Agente. Se requiere implementar validación bidireccional para archivos Agente → Cliente.

**Tareas Pendientes:**
- [ ] Extender `ws_file_config` con columna `permitido_envio_agente`
- [ ] Modificar interfaz de envío de archivos del agente
- [ ] Implementar validación pre-upload en JavaScript
- [ ] Crear mensajes de error para agentes
- [ ] Testing completo de flujo bidireccional

**Impacto:**
- Los agentes actualmente pueden enviar cualquier tipo de archivo
- No hay límites de tamaño para envíos de agentes
- Riesgo de política de WhatsApp por archivos no permitidos

### 🚧 Mejoras de Interfaz

**Estado:** PENDIENTE

**Tareas:**
- [ ] Indicador visual de políticas de archivos en chat
- [ ] Preview de archivos rechazados (sin descarga)
- [ ] Dashboard de archivos rechazados para supervisores
- [ ] Estadísticas de tipos de archivos más rechazados

### 🚧 Configuración Dinámica

**Estado:** PENDIENTE

**Tareas:**
- [ ] Panel de administración web para `ws_file_config`
- [ ] Hot-reload de configuración sin reinicio
- [ ] Versionado de políticas de archivos
- [ ] A/B testing de mensajes de rechazo

---

## Troubleshooting

### Error: "Table 'omega.configuracion' doesn't exist"

**Síntoma:**
```
Error verificando respuesta automática: Table 'omega.configuracion' doesn't exist
```

**Causa:** 
La clase intenta acceder a tabla de configuración legacy que no existe.

**Solución:**
Error no crítico - las respuestas automáticas siguen funcionando. Agregar tabla o modificar lógica:

```sql
CREATE TABLE `omega.configuracion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(50) NOT NULL,
  `valor` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`)
);

INSERT INTO configuracion (clave, valor) VALUES 
('whatsapp_auto_response_enabled', '1');
```

### Error: "WhatsAppFileConfig class not found"

**Síntoma:**
```
Fatal error: Class 'WhatsAppFileConfig' not found
```

**Solución:**
```php
// Verificar include correcto
include_once($_SERVER['DOCUMENT_ROOT']."/apps/config_whatsapp_files.php");

// Verificar permisos de archivo
chmod 644 /var/www/html/apps/config_whatsapp_files.php
```

### Respuestas Automáticas No Se Envían

**Diagnóstico:**
```php
// Test manual
$fileConfig = new WhatsAppFileConfig($link);
echo $fileConfig->shouldSendAutoResponse() ? 'Habilitado' : 'Deshabilitado';
```

**Verificaciones:**
1. Configuración en `omega.ws_config`
2. Credenciales ITD API válidas
3. Número de cliente en formato correcto
4. Conectividad con API externa

### Archivos Válidos Mostrados Como Rechazados

**Causa Común:** Configuración faltante en `ws_file_config`

**Solución:**
```sql
-- Agregar extensión faltante
INSERT INTO omega.ws_file_config 
(tipo_archivo, categoria, permitido_recepcion, tamano_maximo_mb, mensaje_error_tipo) 
VALUES 
('docx', 'documento', 1, 10.00, NULL);
```

---

## API de Referencia

### WhatsAppFileConfig::validateClientFile()

```php
/**
 * Valida archivo de cliente
 */
$result = $fileConfig->validateClientFile($filename, $size_mb, $uniqueid, $client_number);

// Retorna:
[
    'valid' => bool,           // true si válido
    'auto_message' => string,  // Mensaje para cliente
    'code' => string          // Código de resultado
]

// Códigos posibles:
// - VALID: Archivo válido
// - EXTENSION_NOT_CONFIGURED: Extensión no configurada (=bin)
// - RECEPTION_NOT_ALLOWED: Tipo no permitido  
// - SIZE_EXCEEDED: Tamaño excedido
```

### WhatsAppFileConfig::sendAutoResponseToClient()

```php
/**
 * Envía respuesta automática
 */
$sent = $fileConfig->sendAutoResponseToClient($uniqueid, $client_number, $message);

// Parámetros:
// $uniqueid: ID de conversación WhatsApp
// $client_number: Número en formato 56XXXXXXXXX
// $message: Texto del mensaje a enviar

// Retorna:
// bool: true si enviado exitosamente
```

### Base de Datos - Estructura de Consultas

```sql
-- Listar configuración actual
SELECT tipo_archivo, permitido_recepcion, tamano_maximo_mb, mensaje_error_tipo 
FROM omega.ws_file_config 
WHERE activo = 1 
ORDER BY categoria, tipo_archivo;

-- Archivos rechazados hoy
SELECT client_number, filename, rejection_reason, fecha_rechazo 
FROM omega.ws_file_rejected_log 
WHERE DATE(fecha_rechazo) = CURDATE() 
ORDER BY fecha_rechazo DESC;

-- Estadísticas de rechazo por tipo
SELECT extension, COUNT(*) as rechazos 
FROM omega.ws_file_rejected_log 
WHERE fecha_rechazo >= DATE_SUB(NOW(), INTERVAL 30 DAY) 
GROUP BY extension 
ORDER BY rechazos DESC;
```

---

## Conclusiones

El Sistema de Validación de Archivos WhatsApp proporciona una solución robusta y configurable para el control de archivos en conversaciones de servicio al cliente. 

### Fortalezas Actuales
✅ Validación automática en tiempo real  
✅ Configuración flexible por tipo de archivo  
✅ Respuestas automáticas personalizables  
✅ Logging completo para auditoría  
✅ Interfaz clara para agentes  
✅ Manejo seguro de archivos no configurados  

### Próximos Pasos
🚧 Implementar validación peso de cliente -> agente   
🚧 Implementar validación quie todos los archivos que no esten en la validacio+on los interprete como bin   
🚧 Panel de administración web  
🚧 Métricas y dashboard de gestión  

---

**Documentación generada el:** 1 de octubre de 2025  
**Última actualización:** Implementación completa de respuestas automáticas  
**Contacto técnico:** José Garrido Silva  
**Ambiente:** Sistema Omega desarrollo 
## ✅ LOGGING IMPLEMENTADO - 2 octubre 2025

### 📊 Base de Datos de Archivos Rechazados

**Tabla:** `omega.ws_file_rejected_log`

Los archivos rechazados ahora se registran automáticamente con:
- ✅ ID de conversación (uniqueid)
- ✅ Número del cliente (ani)  
- ✅ Nombre y extensión del archivo
- ✅ Tamaño en MB
- ✅ Motivo del rechazo
- ✅ Mensaje enviado al cliente
- ✅ Timestamp del rechazo

**Consulta de ejemplo:**
```sql
SELECT ani, nombre_archivo, extension, fecha_rechazo 
FROM omega.ws_file_rejected_log 
WHERE DATE(fecha_rechazo) = CURDATE();
```

**Estado:** ✅ FUNCIONANDO CORRECTAMENTE

