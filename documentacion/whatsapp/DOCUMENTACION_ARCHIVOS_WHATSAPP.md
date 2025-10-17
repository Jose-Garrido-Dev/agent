# Funcionalidad de Adjuntar Archivos WhatsApp

## Descripción
Se implementó la funcionalidad completa para que los ejecutivos puedan enviar archivos multimedia (imágenes, documentos y audios) a través del chat de WhatsApp directamente desde la interfaz de agente.

## Archivos Modificados

### 1. interacciones.php
- **Agregado**: Controles de interfaz para subir archivos
- **Agregado**: Función JavaScript `insert()` mejorada para manejar múltiples tipos de archivo
- **Agregado**: Estilos CSS para mejor experiencia visual
- **Ubicación**: Sección de chat con íconos para imagen, documento y audio

### 2. obtiene_conversacion.php  
- **Modificado**: Caso '2' para mostrar archivos enviados por el agente
- **Agregado**: Soporte para mostrar imágenes, documentos y audios enviados
- **Mejorado**: Visualización diferenciada para archivos salientes vs entrantes

### 3. Nuevos archivos PHP creados:

#### ws_subir_imagen.php
- Maneja la subida de imágenes para WhatsApp
- Validaciones: tamaño máximo 10MB, formatos: jpg, jpeg, png, gif, webp
- Inserta en `ws_message` y `ws_ivr_send` para envío

#### ws_subir_documentos.php  
- Maneja la subida de documentos para WhatsApp
- Validaciones: tamaño máximo 20MB, formatos: pdf, doc, docx, xls, xlsx, ppt, pptx, txt, zip, rar
- Inserta en `ws_message` y `ws_ivr_send` para envío

#### ws_subir_audio.php
- Maneja la subida de archivos de audio para WhatsApp  
- Validaciones: tamaño máximo 15MB, formatos: mp3, wav, ogg, m4a, aac
- Inserta en `ws_message` y `ws_ivr_send` para envío

## Estructura de Archivos

```
/var/omega/files/ws/out/YYYYMMDD/
├── timestamp_imagen.jpg
├── timestamp_documento.pdf  
└── timestamp_audio.mp3
```

## Base de Datos

### Tabla: omega_report.ws_message
- `tipo`: '2' para mensajes salientes del agente
- `formato`: 'image', 'document', 'audio' según tipo de archivo
- `mensaje`: URL relativa del archivo (/files/ws/out/YYYYMMDD/archivo)
- `direction`: 'outbound' para archivos enviados por agente

### Tabla: omega_report.ws_ivr_send  
- Se inserta registro para procesar envío a WhatsApp
- `tipo`: 'image', 'document', 'audio'
- `url_imagen`: contiene la URL del archivo a enviar

## Funcionamiento

1. **Usuario selecciona archivo**: Click en ícono correspondiente (imagen/documento/audio)
2. **Validación frontend**: Tamaño y formato de archivo  
3. **Subida segura**: Archivo se sube a directorio con timestamp único
4. **Inserción BD**: Se registra en ws_message como mensaje saliente
5. **Cola de envío**: Se programa en ws_ivr_send para envío a WhatsApp
6. **Visualización**: El archivo aparece inmediatamente en el chat del agente

## Visualización en Chat

### Archivos Enviados (Agente)
- Fondo verde claro para diferenciación
- Íconos específicos por tipo de archivo
- Indicador "📤 [Tipo] enviado" 
- Botones de descarga/visualización

### Archivos Recibidos (Cliente)  
- Mantiene visualización existente
- Fondo neutro para contenido entrante

## Seguridad

- **Validación de tipos**: Solo formatos permitidos
- **Límites de tamaño**: Diferentes según tipo de archivo
- **Nombres únicos**: Timestamp previene colisiones
- **Sanitización**: Paths y nombres de archivo validados
- **PDO preparadas**: Prevención de SQL injection

## Logs

Todas las operaciones se registran en:
- `/var/omega/logs/apps/ws_subir_[tipo].php_YYYYMMDD.log`
- Incluye: subida exitosa, errores, inserción BD, programación envío

## Uso

1. Abrir conversación WhatsApp en interfaz agente
2. Click en ícono según tipo de archivo deseado:
   - 🖼️ Imagen 
   - 📎 Documento
   - 🎵 Audio
3. Seleccionar archivo del sistema
4. El archivo se envía automáticamente al cliente
5. Aparece confirmación visual en status

## Compatibilidad

- Navegadores: Chrome, Firefox, Safari, Edge
- Dispositivos: Desktop y móvil  
- Formatos de archivo: Estándar WhatsApp Business API
- Tamaños: Dentro de límites WhatsApp

## Próximas Mejoras

- [ ] Grabación de audio directa desde navegador
- [ ] Vista previa antes de enviar
- [ ] Progreso de subida para archivos grandes
- [ ] Historial de archivos enviados
- [ ] Compresión automática de imágenes
