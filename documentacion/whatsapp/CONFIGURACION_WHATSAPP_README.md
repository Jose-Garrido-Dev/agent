# Sistema de Configuración Centralizada WhatsApp - Resumen de Implementación

## Archivos Modificados y Creados

### 1. Configuración Central
- **config_omega_whatsapp.php** - Sistema de configuración centralizada con:
  - 3 tipos de flujo (agente-only, cliente-only, bidireccional)
  - Configuración por tipo de archivo (imágenes, documentos, audio, videos, comprimidos)
  - Validación MIME type y extensiones
  - Sistema de logs integrado
  - Configuración por cola y número específico

### 2. Scripts de Subida Adaptados
- **ws_subir_imagen.php** - Adaptado para usar configuración central
- **ws_subir_audio.php** - Adaptado para usar configuración central  
- **ws_subir_documentos.php** - Adaptado para usar configuración central

### 3. Archivo de Pruebas
- **test_config_whatsapp.php** - Script de validación del sistema

## Funcionalidades Implementadas

### Control de Flujo
```php
// Tipo 1: Solo agente puede enviar archivos
// Tipo 2: Solo cliente puede enviar archivos  
// Tipo 3: Bidireccional (ambos pueden enviar)

obtener_tipo_flujo($id_cola, $numero_servidor)
agente_puede_enviar($id_cola, $numero_servidor)
cliente_puede_enviar($id_cola, $numero_servidor)
```

### Validación de Archivos
```php
validar_archivo($archivo_info, $tipo_archivo, $direccion)
// Valida: MIME type, extensión, tamaño, archivos bloqueados
```

### Configuración por Tipo de Archivo
- **Imágenes**: jpg, jpeg, png, gif, webp (10MB max)
- **Documentos**: pdf, doc, docx, xls, xlsx, etc. (20MB max)
- **Audio**: mp3, wav, ogg, m4a, aac (15MB max)
- **Videos**: mp4, avi, mov, wmv (50MB max)
- **Comprimidos**: zip, rar, 7z (25MB max)

### Sistema de Logs
```php
log_whatsapp_operacion($tipo_operacion, $datos)
// Registra todas las operaciones de archivos
```

## Configuración Jerárquica

1. **Configuración Global** (por defecto)
2. **Configuración por Cola** (override por id_cola)
3. **Configuración por Número** (override por número específico)

## Uso del Sistema

### Para Agentes
```php
// Verificar si puede enviar
if (!agente_puede_enviar($id_cola, $numero_servidor)) {
    throw new Exception($whatsapp_config['mensajes']['flujo_bloqueado_agente']);
}

// Validar archivo
$validacion = validar_archivo($archivo_info, 'imagenes', 'agente_a_cliente');
if (!$validacion['valido']) {
    throw new Exception($validacion['error']);
}
```

### Para Clientes (incoming)
```php
// Verificar si puede recibir
if (!cliente_puede_enviar($id_cola, $numero_servidor)) {
    // Rechazar archivo
}

// Validar archivo entrante
$validacion = validar_archivo($archivo_info, 'documentos', 'cliente_a_agente');
```

## Beneficios del Sistema

1. **Centralización Total**: Una sola configuración controla todo el flujo de archivos
2. **Flexibilidad**: Configuración por cola y número específico
3. **Seguridad**: Validación estricta de tipos MIME y extensiones bloqueadas
4. **Logging**: Registro completo de todas las operaciones
5. **Mantenibilidad**: Fácil modificación sin tocar múltiples archivos
6. **Escalabilidad**: Fácil agregar nuevos tipos de archivo o restricciones

## Testing

Usar `/test_config_whatsapp.php` para:
- Verificar configuración actual
- Probar validaciones de archivos
- Confirmar tipos de flujo
- Ver logs del sistema

## Próximos Pasos

1. Configurar tipos de flujo específicos por cola en la base de datos
2. Implementar interfaz administrativa para cambiar configuraciones
3. Extender a otros BSPs (Vonage, Gupshup) si es necesario
4. Agregar métricas y reportes de uso de archivos
