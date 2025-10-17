# Análisis Completo del Sistema WhatsApp - OmegaCCS

## Fecha: 30 de septiembre de 2025

---

## 📋 ÍNDICE
1. [Visión General del Sistema](#visión-general-del-sistema)
2. [Arquitectura y Flujo de Datos](#arquitectura-y-flujo-de-datos)
3. [Componentes del Backend (Apps)](#componentes-del-backend-apps)
4. [Componentes del Frontend (Agent)](#componentes-del-frontend-agent)
5. [Base de Datos](#base-de-datos)
6. [Webhooks y Conectores](#webhooks-y-conectores)
7. [Configuración y BSPs](#configuración-y-bsps)
8. [Sistema de Archivos y Multimedia](#sistema-de-archivos-y-multimedia)
9. [Logs y Monitoreo](#logs-y-monitoreo)
10. [Problemas Conocidos y Soluciones](#problemas-conocidos-y-soluciones)
11. [Documentación Técnica](#documentación-técnica)

---

## 🎯 VISIÓN GENERAL DEL SISTEMA

El sistema WhatsApp de OmegaCCS es una solución integral de atención al cliente que integra:

- **WhatsApp Business API** con múltiples proveedores (BSPs)
- **Sistema IVR avanzado** para WhatsApp
- **Interface de agente** web para atención
- **Motor de routing inteligente** 
- **Soporte multimedia completo**
- **Reportería y analytics**

### Arquitectura Principal
```
Cliente WhatsApp ←→ BSP (Vonage/ITD/Gupshup) ←→ Webhook ←→ Backend (Apps) ←→ Frontend (Agent) ←→ Agente
```

---

## 🏗️ ARQUITECTURA Y FLUJO DE DATOS

### Flujo de Mensaje Entrante
1. **Cliente** envía mensaje WhatsApp
2. **BSP** recibe mensaje y envía webhook
3. **Webhook** (`itd_webhook_inbound.php`) procesa payload
4. **Queue Processor** (`get_wsqueue.php`) analiza y enruta
5. **Validator** (`get_valida_whatsapp.php`) valida condiciones
6. **Assignator** (`get_asigna_whatsapp.php`) asigna a agente
7. **Agent Interface** (`interacciones.php`) muestra conversación

### Flujo de Mensaje Saliente
1. **Agente** escribe mensaje en interface
2. **AJAX Handler** (`ajax_inserta_mensaje.php`) inserta en BD
3. **Send Processor** (`send_ws.php`) toma mensaje pendiente
4. **BSP API** envía mensaje a WhatsApp
5. **Cliente** recibe mensaje

---

## 🔧 COMPONENTES DEL BACKEND (Apps)

### `/var/www/html/apps/`

#### 📥 Procesamiento de Entrada

**`get_wsqueue.php`** 
- **Propósito**: Procesador principal de mensajes WhatsApp
- **Funciones**: 
  - Procesa webhooks de entrada
  - Implementa lógica IVR
  - Crea registros en `interacciones_activas`
  - Maneja derivación a colas
- **Estado**: ✅ Funcionando (modificado para estado2)
- **Logs**: `/var/omega/logs/apps/get_wsqueue.php_YYYYMMDD.log`

**`get_valida_whatsapp.php`**
- **Propósito**: Validador de condiciones de atención
- **Funciones**:
  - Valida horarios de atención
  - Verifica disponibilidad de agentes
  - Aplica reglas de negocio
- **Estado**: ✅ Funcionando
- **Dependencias**: Tabla `sisma.horarios`

**`get_asigna_whatsapp.php`**
- **Propósito**: Asignador de conversaciones a agentes
- **Funciones**:
  - Busca conversaciones pendientes (`estado='2' AND estado2='0'`)
  - Asigna agentes disponibles
  - Actualiza estado de interacciones
- **Estado**: ✅ Funcionando como proceso automático
- **Ejecución**: Proceso continuo en background

#### 📤 Procesamiento de Salida

**`send_ws.php`**
- **Propósito**: Enviador de mensajes salientes
- **Funciones**:
  - Procesa cola de mensajes salientes
  - Soporte multi-BSP (Vonage, ITD, Gupshup)
  - Maneja formatos multimedia
  - Control de codificación UTF-8
- **Estado**: ✅ Funcionando (mejorado UTF-8)
- **Formatos soportados**: text, image, file, audio, video

**`send_ws_ivr.php`**
- **Propósito**: Enviador específico para mensajes IVR
- **Funciones**:
  - Envía respuestas automáticas del IVR
  - Maneja menús estructurados
  - Soporte para botones y opciones
- **Estado**: ✅ Funcionando

#### 🔄 Webhooks y Conectores

**Ubicación**: `/var/www/link/wswh/`

**`itd_webhook_inbound.php`**
- **Propósito**: Receptor de webhooks ITD
- **Funciones**:
  - Recibe payloads de ITD BSP
  - Normaliza formato de mensajes
  - Inserta en `ws_message`
- **Estado**: ✅ Funcionando

**`vonage_webhook_inbound.php`**
- **Propósito**: Receptor de webhooks Vonage
- **Estado**: ✅ Funcionando

**`gupshup_webhook_inbound.php`**
- **Propósito**: Receptor de webhooks Gupshup
- **Estado**: ✅ Funcionando

---

## 💻 COMPONENTES DEL FRONTEND (Agent)

### `/var/www/html/agent/`

#### 🖥️ Interface Principal

**`interacciones.php`**
- **Propósito**: Interface principal del agente
- **Funciones**:
  - Muestra conversaciones de WhatsApp (tipo_cola=4)
  - Manejo de sesiones con `uniqueid_llenado`
  - Interface de chat en tiempo real
  - Controles multimedia
- **Estado**: ✅ Funcionando (corregido establecimiento de sesión)
- **Líneas críticas**: ~5485 (establecimiento sesión WhatsApp)

**`obtiene_conversacion.php`**
- **Propósito**: Cargador de historiales de conversación
- **Funciones**:
  - Carga mensajes de `ws_message`
  - Renderiza multimedia (imágenes, documentos, audio)
  - Diferencia mensajes entrantes/salientes
- **Estado**: ✅ Funcionando (corregido campos mensaje2)

#### ✉️ Manejo de Mensajes

**`ajax_inserta_mensaje.php`**
- **Propósito**: Insertor de mensajes de agente
- **Funciones**:
  - Recibe mensajes del agente
  - Inserta en `ws_message` con `tipo='2'`
  - Establece secuencias de conversación
- **Estado**: ✅ Funcionando (mejorado UTF-8 y escape)
- **Codificación**: UTF-8 con `mysqli_real_escape_string()`

**`chat_escribiendo_mensaje_detalle.php`**
- **Propósito**: Indicador de "escribiendo" para agente
- **Funciones**:
  - Actualiza estado `estado_agente=1` en `chats`
  - Indica actividad del agente
- **Estado**: ✅ Funcionando (corregido fetch_array)

**`chat_escribiendo_mensajeEdit_detalle.php`**
- **Propósito**: Indicador de edición de mensaje
- **Estado**: ✅ Funcionando (corregido fetch_array)

**`llenar_uniqueid.php`**
- **Propósito**: Establecedor de sesión para conversaciones
- **Funciones**:
  - Recibe `codigo` por POST
  - Establece `$_SESSION['uniqueid_llenado']`
  - Actualiza estado de mensajes
- **Estado**: ✅ Funcionando

#### 📎 Sistema de Archivos Multimedia

**`ws_subir_imagen.php`**
- **Propósito**: Subida de imágenes para WhatsApp
- **Formatos**: jpg, jpeg, png, gif, webp
- **Límite**: 10MB
- **Estado**: ✅ Funcionando

**`ws_subir_documentos.php`**
- **Propósito**: Subida de documentos
- **Formatos**: pdf, doc, docx, xls, xlsx, ppt, pptx, txt
- **Límite**: 100MB
- **Estado**: ✅ Funcionando

**`ws_subir_audio.php`**
- **Propósito**: Subida de archivos de audio
- **Formatos**: mp3, wav, ogg, m4a, aac
- **Límite**: 16MB
- **Estado**: ✅ Funcionando

#### 🔍 Monitoreo y Utilidades

**`get_est_ws.php`**
- **Propósito**: Estadísticas de WhatsApp en tiempo real
- **Estado**: ✅ Funcionando

**`get_revisa_fallo_ws.php`**
- **Propósito**: Revisor de fallos en atención WhatsApp
- **Funciones**:
  - Detecta conversaciones no atendidas
  - Marca fallos con `fallo_atender=1`
  - Libera conversaciones bloqueadas
- **Estado**: ✅ Funcionando

---

## 🗄️ BASE DE DATOS

### Esquema Principal: `omega_report`

#### `ws_message`
```sql
- id (PK)
- uniqueid (Identificador de conversación)
- ani (Número cliente)
- ws_date (Fecha/hora mensaje)
- tipo (1=entrada, 2=salida, 3=interno)
- formato (text, image, file, audio, video)
- mensaje (Contenido principal - utf8mb4)
- mensaje2 (Contenido secundario/caption)
- direction (inbound/outbound)
- webhook (0=pendiente, 1=enviado, 2=error)
- estado_mensaje (Estado interno)
- id_secuencia (Secuencia conversación)
- idagente, nombre_agente
- id_cola, id_inbound
- message_uuid (UUID BSP)
```

#### `interacciones_activas`
```sql
- uniqueid (PK)
- tipo_cola (4=WhatsApp)
- estado (Estado conversación)
- estado2 (Estado asignación: 0=pendiente, 2=asignado)
- idagente, nombre_agente
- id_cola, nombre_cola
- fecha_inicio, fecha_fin
- fallo_atender (Indicador fallo)
```

#### `ws_inbound`
```sql
- id (PK)
- uniqueid
- ani, nombre_cliente
- fecha_hora
- id_cola
- estado_agente
- tiempo_espera
```

#### `ws_ivr_send`
```sql
- id (PK)
- uniqueid
- mensaje, formato
- webhook (Estado envío)
```

### Esquema Configuración: `omega`

#### `ws_config`
```sql
- id (PK)
- number (Número WhatsApp)
- bsp (Proveedor: vonage, itd, gupshup)
- url (URL API)
- jwt_apikey (Token autenticación)
- app (Nombre aplicación)
- activo (Estado)
```

### Esquema Sistema: `sisma`

#### `queue_member`
```sql
- membername (ID agente)
- queue_name (Nombre cola)
- tipo ('whatsapp')
- paused (Estado pausa)
- penalty (Prioridad)
```

#### `horarios`
```sql
- cola (Nombre cola)
- dia_semana (1-7)
- hora_inicio, hora_fin
- activo
```

---

## 🔗 WEBHOOKS Y CONECTORES

### Endpoints de Webhook

#### ITD
- **URL**: `/link/wswh/itd_webhook_inbound.php`
- **Método**: POST
- **Formato**: JSON
- **Autenticación**: Bearer token

#### Vonage (Nexmo)
- **URL**: `/link/wswh/vonage_webhook_inbound.php`
- **Método**: POST
- **Formato**: JSON
- **Autenticación**: JWT

#### Gupshup
- **URL**: `/link/wswh/gupshup_webhook_inbound.php`
- **Método**: POST
- **Formato**: JSON
- **Autenticación**: API Key

### Flujo de Webhook
1. BSP envía webhook a endpoint específico
2. Webhook valida autenticación
3. Normaliza formato del mensaje
4. Inserta en `ws_message`
5. Activa `get_wsqueue.php` si es necesario

---

## ⚙️ CONFIGURACIÓN Y BSPs

### Proveedores Soportados

#### Vonage (Nexmo)
- **API**: Messages API v1
- **Formatos**: text, image, file, audio, video
- **Límites**: Según plan Vonage
- **Configuración**: `ws_config.bsp='vonage'`

#### ITD
- **API**: ITD WhatsApp API
- **Formatos**: TEXT, IMAGE, FILE, AUDIO, VIDEO
- **Configuración**: `ws_config.bsp='itd'`

#### Gupshup
- **API**: Gupshup WhatsApp API
- **Formatos**: text, image, file, audio, video
- **Configuración**: `ws_config.bsp='gupshup'`

### Configuración Multi-Número
El sistema soporta múltiples números WhatsApp:
- Cada número tiene configuración independiente en `ws_config`
- El `uniqueid` incluye el número: `{number}_{timestamp}_{id}`
- Routing automático por número de destino

---

## 📁 SISTEMA DE ARCHIVOS Y MULTIMEDIA

### Estructura de Directorios
```
/var/www/html/files/ws/out/     # Archivos salientes
/var/www/html/files/ws/in/      # Archivos entrantes (webhook)
```

### Tipos de Archivo Soportados

#### Imágenes
- **Formatos**: JPG, JPEG, PNG, GIF, WEBP
- **Límite**: 10MB
- **Proceso**: Subida → Validación → Inserción BD → Cola envío

#### Documentos
- **Formatos**: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, TXT
- **Límite**: 100MB
- **Caption**: Soportado en `mensaje2`

#### Audio
- **Formatos**: MP3, WAV, OGG, M4A, AAC
- **Límite**: 16MB
- **Compresión**: Automática si es necesario

#### Video
- **Formatos**: MP4, AVI, MOV, WMV
- **Límite**: Según BSP
- **Caption**: Soportado

### Gestión de URLs
- **URLs locales**: Convertidas a URLs públicas automáticamente
- **Función**: `ensure_full_url()` en `send_ws.php`
- **Dominio**: `omegalink.omegaccs.com`

---

## 📊 LOGS Y MONITOREO

### Ubicación de Logs
```
/var/omega/logs/apps/           # Logs backend
/var/omega/logs/link/           # Logs webhooks
/var/log/apache2/error.log      # Logs Apache/PHP
```

### Logs Principales

#### `get_wsqueue.php_YYYYMMDD.log`
- Procesamiento de mensajes
- Lógica IVR
- Derivaciones a cola
- Errores de validación

#### `send_ws.php_YYYYMMDD.log`
- Envío de mensajes
- Respuestas BSP
- Errores de conectividad
- Performance timing

#### `itd_webhook_inbound.php_YYYYMMDD.log`
- Webhooks recibidos
- Payloads procesados
- Errores de formato

#### `get_asigna_whatsapp.php_YYYYMMDD.log`
- Asignaciones realizadas
- Agentes disponibles
- Conversaciones procesadas

### Monitoreo en Tiempo Real
- **Estadísticas**: `get_est_ws.php`
- **Fallos**: `get_revisa_fallo_ws.php`
- **Dashboard**: Interface administrativa

---

## 🚨 PROBLEMAS CONOCIDOS Y SOLUCIONES

### Problemas Resueltos (29/09/2025)

#### 1. ❌ Mensajes no llegaban a agentes
- **Causa**: Campo `estado2` faltante en `interacciones_activas`
- **Solución**: `get_asigna_whatsapp.php` funcionando automáticamente
- **Estado**: ✅ RESUELTO

#### 2. ❌ Error de sesión en interface agente
- **Causa**: `uniqueid_llenado` no se establecía al hacer clic
- **Solución**: AJAX a `llenar_uniqueid.php` en `interacciones.php:5485`
- **Estado**: ✅ RESUELTO

#### 3. ❌ Errores fatales en chat_escribiendo_*
- **Causa**: `mysqli_fetch_array()` en consultas UPDATE
- **Solución**: Eliminado fetch incorrecto
- **Estado**: ✅ RESUELTO

#### 4. ❌ Emoticonos como ??? en mensajes salientes
- **Causa**: Codificación UTF-8 incorrecta
- **Solución**: Headers UTF-8 + `utf8mb4` + escape correcto
- **Estado**: ✅ RESUELTO

#### 5. ❌ Warnings campo mensaje2 no definido
- **Causa**: Acceso a array sin `isset()`
- **Solución**: Validación `isset()` en `obtiene_conversacion.php`
- **Estado**: ✅ RESUELTO

#### 6. ❌ Alertas sistema obsoletas
- **Causa**: `showSystemAlert` en lugar de toast moderno
- **Solución**: Cambiado a `showSystemWarningToast`
- **Estado**: ✅ RESUELTO

### Problemas Potenciales

#### ⚠️ Duplicación de Mensajes
- **Descripción**: Posible duplicación en alta concurrencia
- **Mitigación**: Implementado `cleanup_ws_duplicates.php`
- **Monitoreo**: Revisar `message_uuid` duplicados

#### ⚠️ Timeouts en Multimedia
- **Descripción**: Archivos grandes pueden causar timeout
- **Mitigación**: Límites de tamaño por tipo
- **Configuración**: Timeouts adaptativos en `send_ws.php`

#### ⚠️ Agentes Inactivos
- **Descripción**: Conversaciones asignadas a agentes desconectados
- **Mitigación**: `get_revisa_fallo_ws.php` libera conversaciones
- **Frecuencia**: Cada 30 segundos

---

## 📚 DOCUMENTACIÓN TÉCNICA

### Documentos Existentes

#### Archivos Multimedia
- `/var/www/html/agent/documentacion/whatsapp/DOCUMENTACION_ARCHIVOS_WHATSAPP.md`
- Funcionalidad completa de adjuntos
- Validaciones y límites
- Flujo de subida y envío

#### Configuración Centralizada
- `/var/www/html/agent/documentacion/whatsapp/CONFIGURACION_WHATSAPP_README.md`
- Sistema de configuración BSP
- Manejo multi-proveedor

#### IVR WhatsApp
- `/var/www/html/apps/README.md`
- Sistema IVR completo
- Menús estructurados
- Documentación técnica

#### Solución Duplicación
- `/var/www/html/apps/DOCUMENTACION_SOLUCION_DUPLICACION_WHATSAPP.md`
- Análisis de duplicación
- Herramientas de limpieza
- Monitoreo preventivo

### Scripts de Mantenimiento

#### `cleanup_ws_duplicates.php`
- **Propósito**: Limpieza automática de duplicados
- **Frecuencia**: Cron semanal
- **Logs**: `/var/omega/logs/apps/cleanup_ws_duplicates.php_YYYYMMDD.log`

#### `fix_permissions.sh`
- **Propósito**: Mantener permisos correctos
- **Ubicación**: `/var/www/html/agent/scripts/`
- **Ejecución**: Manual según necesidad

---

## 🔧 CONFIGURACIÓN DE DESARROLLO

### Variables de Entorno
```php
// config_omega.php
$server = "localhost";
$database = "sisma";
$db_user = "sisma";
$db_pass = "sismasoluciones802";
$db_report = "omega_report";

// Charset UTF-8
mysqli_set_charset($link, "utf8mb4");
```

### Dependencias
- **PHP 7.4+** con extensiones mysqli, curl, json
- **MySQL 5.7+** con soporte utf8mb4
- **Apache 2.4+** con mod_rewrite
- **cURL** para APIs BSP

### URLs de API
- **ITD**: Configurado en `ws_config.url`
- **Vonage**: `https://api.nexmo.com/v1/messages`
- **Gupshup**: Configurado en `ws_config.url`

---

## 📈 MÉTRICAS Y KPIs

### Métricas Disponibles
- **Mensajes procesados**: Total por período
- **Tiempo de respuesta**: Agente y sistema
- **Conversiones IVR**: Por opción de menú
- **Éxito de envío**: Por BSP
- **Disponibilidad agentes**: Por cola

### Dashboards
- **Tiempo Real**: Estadísticas en vivo
- **Histórico**: Reportes por período
- **BSP Performance**: Comparativo proveedores
- **Agent Performance**: Métricas individuales

---

## 🔒 SEGURIDAD

### Validaciones Implementadas
- **Input sanitization**: `mysqli_real_escape_string()`
- **File validation**: Tipos y tamaños permitidos
- **SQL injection**: Prepared statements donde posible
- **XSS protection**: Escape de output HTML

### Autenticación
- **Webhooks**: Token/JWT validation
- **Agentes**: Sesiones PHP seguras
- **APIs**: Bearer tokens y API keys

### Logs de Seguridad
- **Failed logins**: En logs de agente
- **Invalid webhooks**: En logs de webhook
- **Suspicious activity**: Monitoreado automáticamente

---

## 🚀 ROADMAP Y MEJORAS

### Mejoras Implementadas (2025)
- ✅ Soporte multi-BSP
- ✅ Sistema IVR avanzado
- ✅ Archivos multimedia
- ✅ Codificación UTF-8 completa
- ✅ Manejo de errores robusto

### Próximas Mejoras Sugeridas
- 🔄 **Chat bot integration**: AI/NLP para respuestas automáticas
- 🔄 **Message templates**: Templates pre-definidos
- 🔄 **Broadcast messaging**: Envío masivo
- 🔄 **Analytics avanzado**: Machine learning insights
- 🔄 **Mobile app**: App móvil para agentes

---

## 👨‍💻 INFORMACIÓN DEL DESARROLLO

**Sistema desarrollado por**: Equipo OmegaCCS
**Fecha de análisis**: 30 de septiembre de 2025  
**Versión del sistema**: 2.1  
**Estado general**: ✅ FUNCIONANDO COMPLETAMENTE  

### Contacto Técnico
- **Logs**: `/var/omega/logs/`
- **Documentación**: `/var/www/html/agent/documentacion/whatsapp/`
- **Configuración**: `/var/www/html/config_omega.php`

---

*Este documento representa el estado completo del sistema WhatsApp al 30 de septiembre de 2025. Todas las funcionalidades han sido validadas y están operativas.*