# DOCUMENTACIÓN: FLUJO COMPLETO DEL SISTEMA DE EMAILS

## 📋 ÍNDICE
1. [Arquitectura del Sistema](#arquitectura-del-sistema)
2. [Tablas de Base de Datos](#tablas-de-base-de-datos)
3. [Flujo de Correo Entrante](#flujo-de-correo-entrante)
4. [Sistema de Horarios](#sistema-de-horarios)
5. [Asignación de Correos](#asignación-de-correos)
6. [Gestión por el Agente](#gestión-por-el-agente)
7. [Cierre de Atención](#cierre-de-atención)
8. [Estados y Transiciones](#estados-y-transiciones)
9. [Archivos Críticos](#archivos-críticos)
10. [Casos de Error y Soluciones](#casos-de-error-y-soluciones)

---

## 🏗️ ARQUITECTURA DEL SISTEMA

```mermaid
graph TD
    A[Correo Entrante] --> B[email_inbound]
    B --> C[interacciones_activas]
    C --> D{¿Hay Horario?}
    D -->|Sí| E[Asignar Agente]
    D -->|No| F[Esperar Horario]
    E --> G[Bandeja Agente]
    F --> D
    G --> H[Responder Correo]
    H --> I[Registrar Motivo]
    I --> J[Cerrar Atención]
```

---

## 🗄️ TABLAS DE BASE DE DATOS

### **1. sismareport.email_inbound**
**Propósito**: Registro principal de correos entrantes
```sql
Campo           Tipo        Descripción
id              INT         ID único del correo
from_email      VARCHAR     Email del remitente
to_email        VARCHAR     Email de destino
subject         VARCHAR     Asunto del correo
body            TEXT        Cuerpo del correo
datetime        DATETIME    Fecha/hora de recepción
state           INT         Estado del correo (0=nuevo, 1=en cola, 2=asignado, 3=respondido)
idagente        INT         ID del agente asignado
queue           VARCHAR     Cola de destino
sitio           INT         ID del sitio
```

### **2. omega_report.interacciones_activas**
**Propósito**: Control de correos en proceso de asignación
```sql
Campo           Tipo        Descripción
id              INT         ID único de la interacción
id_gestion      INT         ID del correo (foreign key a email_inbound.id)
uniqueid        VARCHAR     Identificador único del correo
nombre_cola     VARCHAR     Nombre de la cola
tipo_cola       INT         Tipo de canal (2=EMAIL)
idsitio         INT         ID del sitio
estado          INT         Estado principal (2=activo)
estado2         INT         Estado secundario (0=espera, 1=procesando, 2=asignado, 3=trabajado)
id_agente       INT         ID del agente asignado
nombre_agente   VARCHAR     Nombre del agente asignado
asignacion      DATETIME    Fecha/hora de asignación
hora_fecha      DATETIME    Fecha/hora de creación
weight          INT         Prioridad de la cola
```

### **3. sismareport.report_email**
**Propósito**: Registro de gestión y motivos de correos
```sql
Campo           Tipo        Descripción
id              INT         ID único
id_email_inbound INT        ID del correo (foreign key a email_inbound.id)
idagente        INT         ID del agente que gestiona
agente          VARCHAR     Nombre del agente
motivo          VARCHAR     Motivo de atención
submotivo       VARCHAR     Submotivo de atención
comentario      TEXT        Comentarios adicionales
estadoatencion  VARCHAR     Estado (NUEVO, ASIGNADO, ENVIADO)
duracion        INT         Duración en segundos
tiemporespuesta INT         Tiempo total de respuesta
```

### **4. sismareport.queue_stats**
**Propósito**: Log de eventos del correo
```sql
Campo           Tipo        Descripción
uniqueid        VARCHAR     Identificador único del correo
datetime        DATETIME    Fecha/hora del evento
qname           VARCHAR     Nombre de la cola
qagent          VARCHAR     Agente (si aplica)
sitio           INT         ID del sitio
qevent          INT         Tipo de evento (0=ingreso, 1=en cola, 2=asignado, 3=inicio, 4=fin)
info1           VARCHAR     ID del correo
info2           VARCHAR     Información adicional
info3           VARCHAR     Tiempos acumulados
info6           VARCHAR     Información extra
tipo            VARCHAR     Tipo de asignación (MANUAL/AUTO)
```

### **5. sisma.horarios**
**Propósito**: Definición de horarios de atención por cola
```sql
Campo           Tipo        Descripción
id              INT         ID único
idsite          INT         ID del sitio
servicio        VARCHAR     Nombre de la cola
dia             INT         Día de la semana (1=Lunes, 7=Domingo)
desde           TIME        Hora de inicio
hasta           TIME        Hora de fin
activo          INT         Estado activo (1=activo, 0=inactivo)
```

---

## 📬 FLUJO DE CORREO ENTRANTE

### **Paso 1: Recepción del Correo**
```php
// Script: apps/email_receive.php (ejemplo)
1. Correo llega al servidor
2. Se procesa el contenido
3. Se determina la cola de destino
4. Se inserta en sismareport.email_inbound
   - state = 0 (nuevo)
   - datetime = NOW()
   - queue = cola determinada
```

### **Paso 2: Creación de Interacción**
```php
// Script: apps/get_valida_correo.php
1. Lee email_inbound con state = 0
2. Crea registro en omega_report.interacciones_activas
   - estado = 2 (activo)
   - estado2 = 0 (esperando asignación)
   - tipo_cola = 2 (email)
3. Crea registro en sismareport.report_email
4. Actualiza email_inbound.state = 1 (en cola)
5. Inserta evento qevent=0 en queue_stats (ingreso a cola)
```

### **Paso 3: Puesta en Cola**
```php
// Evento: qevent=1 en queue_stats
1. Se registra que el correo está esperando asignación
2. El correo queda visible para el sistema de asignación
```

---

## ⏰ SISTEMA DE HORARIOS

### **Verificación de Horario Activo**
```php
// En get_asigna_correo.php
$texto_horarios = "SELECT idsite, servicio 
                   FROM sisma.horarios 
                   WHERE activo = 1 
                   AND dia = DAYOFWEEK(NOW()) 
                   AND TIME(NOW()) BETWEEN desde AND hasta";

// Se crea array $h_queues[sitio][cola] = true para colas en horario
```

### **Comportamiento por Horario**

#### **✅ DENTRO DE HORARIO**
- Los correos se asignan automáticamente a agentes disponibles
- `estado2` cambia de 0 → 1 → 2 (espera → procesando → asignado)

#### **❌ FUERA DE HORARIO**
- Los correos permanecen con `estado2 = 0` (espera)
- No se asignan a agentes
- Quedan en cola hasta que vuelva el horario activo

#### **🔄 TRANSICIÓN A HORARIO ACTIVO**
- Correos en espera (`estado2 = 0`) se procesan automáticamente
- Se ejecuta la asignación normal

---

## 👥 ASIGNACIÓN DE CORREOS

### **Criterios de Asignación**
```php
// Script: apps/get_asigna_correo.php

1. VERIFICAR HORARIO
   if (!isset($h_queues[$i_idsitio][$i_nombre_cola])) {
       // Mantener en espera
       UPDATE interacciones_activas SET estado2='0' WHERE id=X
       continue;
   }

2. BUSCAR AGENTES DISPONIBLES
   - Sin pausa
   - Con la cola asignada
   - Menor cantidad de interacciones activas
   - Mayor prioridad en la cola

3. ASIGNAR AL AGENTE SELECCIONADO
   - UPDATE interacciones_activas (agente, estados)
   - INSERT queue_stats qevent=2 (asignación)
   - UPDATE email_inbound (state=2, idagente)
   - UPDATE report_email (idagente, agente, estadoatencion)
```

### **Estados Durante Asignación**
```
estado2=0  →  estado2=1  →  estado2=2
(espera)     (procesando)   (asignado)
```

---

## 🎯 GESTIÓN POR EL AGENTE

### **Correo en Bandeja del Agente**
```php
// El agente ve el correo cuando:
1. interacciones_activas.estado2 = 2 (asignado)
2. interacciones_activas.id_agente = [ID del agente]
3. email_inbound.state = 2 (asignado)
```

### **Responder Correo**
```php
// Scripts involucrados:
1. agent/ajax/ajax_email_outbound.php - Envío de respuesta
2. Se actualiza email_inbound.state = 3 (respondido)
3. Se puede insertar qevent=3 (inicio de atención)
```

### **Acciones Permitidas**
- ✅ Ver contenido del correo
- ✅ Responder al remitente
- ✅ Asignar motivo y submotivo
- ✅ Agregar comentarios
- ✅ Cerrar la atención
- ✅ Dejar pendiente (con validaciones)

### **Acciones NO Permitidas**
- ❌ Cerrar sin motivo/submotivo
- ❌ Transferir a otra cola (requiere funcionalidad específica)
- ❌ Reasignar a otro agente directamente

---

## ✅ CIERRE DE ATENCIÓN

### **Validaciones Previas**
```php
// Script: agent/ajax/ajax_finalizar_atencion.php

1. VERIFICAR MOTIVO
   SELECT motivo FROM sismareport.report_email 
   WHERE id_email_inbound = X AND idagente = Y
   
   if (motivo == NULL || motivo == '') {
       return "1"; // Error: requiere motivo
   }

2. VERIFICAR EVENTOS
   SELECT * FROM queue_stats 
   WHERE qevent='3' AND info1 = X  // Buscar inicio de atención
```

### **Proceso de Cierre**
```php
if (motivo_existe) {
    1. INSERT queue_stats qevent=4 (fin de atención)
    2. UPDATE report_email SET estadoatencion='ENVIADO'
    3. DELETE FROM interacciones_activas WHERE id=X
    4. return "0"; // Éxito
}
```

### **Posibles Errores**
- **"Esta atención no ha sido trabajada..."**: Falta motivo en `report_email`
- **"El ID del correo no se encuentra en la cola"**: Problemas en `queue_stats`

---

## 🔄 ESTADOS Y TRANSICIONES

### **email_inbound.state**
```
0 = NUEVO      → Correo recién llegado
1 = EN_COLA    → En proceso de asignación
2 = ASIGNADO   → Asignado a agente
3 = RESPONDIDO → Agente respondió
```

### **interacciones_activas.estado2**
```
0 = ESPERA     → Esperando horario/agente
1 = PROCESANDO → En proceso de asignación
2 = ASIGNADO   → Asignado a agente
3 = TRABAJADO  → Agente trabajando/respondió
```

### **queue_stats.qevent**
```
0 = INGRESO    → Correo ingresa al sistema
1 = EN_COLA    → Correo en cola esperando
2 = ASIGNADO   → Correo asignado a agente
3 = INICIO     → Agente inicia atención
4 = FIN        → Agente termina atención
```

### **report_email.estadoatencion**
```
NUEVO     → Correo creado
ASIGNADO  → Asignado a agente
ENVIADO   → Atención finalizada
```

---

## 📁 ARCHIVOS CRÍTICOS

### **Procesamiento de Correos**
```
/var/www/html/apps/
├── get_valida_correo.php      # Crea interacciones desde email_inbound
├── get_asigna_correo.php      # Asigna correos a agentes (CON HORARIOS)
├── send_email_control.php     # Control de envíos
└── config_get_asigna_correo.php # Configuración DB
```

### **Interfaz del Agente**
```
/var/www/html/agent/
├── interacciones.php                    # Interfaz principal del agente
├── ajax/ajax_finalizar_atencion.php     # Cierre de atenciones
├── ajax/ajax_edit_motivo_submotivo.php  # Asignación de motivos
├── ajax_email_inb_dejarpendiente.php    # Funcionalidad "Dejar Pendiente"
└── ajax/ajax_email_outbound.php         # Envío de respuestas
```

### **Configuración**
```
/var/www/html/
├── config_omega.php           # Configuración principal
└── omega_report/              # Tablas de gestión
```

---

## ⚠️ CASOS DE ERROR Y SOLUCIONES

### **Error: "Esta atención no ha sido trabajada..."**
**Causa**: `report_email.idagente` no coincide con el agente de la sesión
```sql
-- Solución:
UPDATE sismareport.report_email 
SET idagente = [ID_AGENTE], agente = '[NOMBRE_AGENTE]' 
WHERE id_email_inbound = [ID_CORREO];
```

### **Error: "El ID del correo no se encuentra en la cola"**
**Causa**: Falta evento `qevent=1` en `queue_stats`
```sql
-- Verificar:
SELECT * FROM sismareport.queue_stats 
WHERE info1 = [ID_CORREO] AND qevent = '1';
```

### **Correos no se asignan automáticamente**
**Causa**: 
1. Cola fuera de horario
2. No hay agentes disponibles
3. Script `get_asigna_correo.php` no está ejecutándose

```sql
-- Verificar horario:
SELECT * FROM sisma.horarios 
WHERE servicio = '[COLA]' 
AND dia = DAYOFWEEK(NOW()) 
AND TIME(NOW()) BETWEEN desde AND hasta;
```

### **Agente no puede registrar motivos**
**Causa**: `report_email.idagente` es NULL o incorrecto
```sql
-- Verificar:
SELECT id_email_inbound, idagente, agente 
FROM sismareport.report_email 
WHERE id_email_inbound = [ID_CORREO];
```

---

## 🚀 FLUJO COMPLETO - DIAGRAMA DETALLADO

```mermaid
sequenceDiagram
    participant Email as 📧 Correo Entrante
    participant EI as email_inbound
    participant IA as interacciones_activas  
    participant QS as queue_stats
    participant RE as report_email
    participant H as horarios
    participant A as 👤 Agente

    Email->>EI: 1. Insertar correo (state=0)
    EI->>IA: 2. Crear interacción (estado2=0)
    EI->>RE: 3. Crear registro gestión
    EI->>QS: 4. qevent=0 (ingreso)
    IA->>QS: 5. qevent=1 (en cola)
    
    loop Verificación Automática
        IA->>H: 6. ¿Hay horario activo?
        alt Horario Activo
            H-->>IA: ✅ Sí
            IA->>IA: 7. estado2=1 (procesando)
            IA->>A: 8. Buscar agente disponible
            A-->>IA: 9. Agente encontrado
            IA->>IA: 10. Asignar agente (estado2=2)
            IA->>QS: 11. qevent=2 (asignado)
            IA->>EI: 12. state=2, idagente
            IA->>RE: 13. idagente, agente
        else Fuera de Horario
            H-->>IA: ❌ No
            IA->>IA: 14. Mantener estado2=0
        end
    end
    
    A->>A: 15. Ver correo en bandeja
    A->>A: 16. Responder correo
    A->>QS: 17. qevent=3 (inicio atención)
    A->>RE: 18. Asignar motivo/submotivo
    A->>QS: 19. qevent=4 (fin atención)
    A->>IA: 20. DELETE interacción
```

---

## 📊 MÉTRICAS Y MONITOREO

### **Consultas Útiles para Monitoreo**

#### **Correos en Espera por Horario**
```sql
SELECT ia.nombre_cola, ia.idsitio, COUNT(*) as correos_espera
FROM omega_report.interacciones_activas ia
WHERE ia.tipo_cola = 2 AND ia.estado = 2 AND ia.estado2 = 0
GROUP BY ia.nombre_cola, ia.idsitio;
```

#### **Correos Asignados por Agente**
```sql
SELECT ia.id_agente, ia.nombre_agente, COUNT(*) as correos_asignados
FROM omega_report.interacciones_activas ia
WHERE ia.tipo_cola = 2 AND ia.estado2 = 2
GROUP BY ia.id_agente, ia.nombre_agente;
```

#### **Horarios Activos Actuales**
```sql
SELECT idsite, servicio, desde, hasta
FROM sisma.horarios
WHERE activo = 1 
AND dia = DAYOFWEEK(NOW()) 
AND TIME(NOW()) BETWEEN desde AND hasta;
```

#### **Tiempos de Respuesta**
```sql
SELECT AVG(tiemporespuesta) as tiempo_promedio,
       MIN(tiemporespuesta) as tiempo_minimo,
       MAX(tiemporespuesta) as tiempo_maximo
FROM sismareport.report_email
WHERE estadoatencion = 'ENVIADO'
AND DATE(fecha_hora_creacion) = CURDATE();
```

---

## ✨ CONCLUSIONES

Este sistema de emails maneja un flujo complejo que incluye:

1. **Gestión Temporal**: Horarios de atención por cola y sitio
2. **Estados Múltiples**: Diferentes tablas con estados sincronizados
3. **Asignación Inteligente**: Distribución equitativa entre agentes
4. **Validaciones Estrictas**: Motivos obligatorios para cierre
5. **Trazabilidad Completa**: Log detallado en `queue_stats`

### **Puntos Críticos**
- La sincronización entre `email_inbound`, `interacciones_activas` y `report_email` es fundamental
- Los horarios determinan completamente el flujo de asignación
- La validación de motivos es obligatoria para el cierre
- El campo `idagente` debe estar correctamente poblado en todas las tablas

### **Mejoras Implementadas**
- ✅ Verificación de horarios antes de asignación
- ✅ Corrección de actualización de `report_email.idagente`
- ✅ Logging detallado para debug
- ✅ Manejo de correos fuera de horario

---

**📝 Documento generado el**: 11 de agosto de 2025  
**🔧 Versión del sistema**: Sistema EMAIL_DEMO con horarios integrados  
**👨‍💻 Última modificación**: Corrección de asignación `idagente` en `report_email`
