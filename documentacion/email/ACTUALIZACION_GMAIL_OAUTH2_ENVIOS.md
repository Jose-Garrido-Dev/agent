# Actualización Gmail OAuth2 para Envío de Emails

## Resumen de la Actualización

Se implementó soporte completo para Gmail OAuth2 en el sistema de envío de emails (`send_email.php`), resolviendo el problema donde los emails configurados con Gmail se enviaban usando el provider de Azure OAuth2, causando fallos en la autenticación.

**Fecha:** 26 de agosto de 2025 
**Desarrollado por:** José Garrido Silva 
**Archivos Modificados:** `/var/www/html/apps/send_email.php`  
**Problema Original:** Los emails de Gmail OAuth2 se quedaban colgados durante el envío debido a configuración incorrecta.

## Problema Identificado

### Síntomas
- Los emails con configuración Gmail OAuth2 (`tenant = 'gmail'`) se quedaban bloqueados después de mostrar la configuración SMTP
- Los logs mostraban configuración correcta pero el proceso no continuaba
- El sistema intentaba usar Azure OAuth2 provider para todas las cuentas OAuth2, incluyendo Gmail

### Logs del Error Original
```
2025-08-26 11:41:00 2318359 LOG => INGRESO A ENVIAR EL CORREO
2025-08-26 11:41:00 2318359 CLIENT ID 1002693864065-eohikl1045204mpjm0appeo1u197lde7.apps.googleusercontent.com
2025-08-26 11:41:00 2318359 userName  desarrollo@sisma.cl
2025-08-26 11:41:00 2318359 PORT 
2025-08-26 11:41:00 2318359 HOST smtp.gmail.com
2025-08-26 11:41:00 2318359 LOG => SET mail->variables
[El proceso se colgaba aquí]
```

### Causa Raíz
El código original usaba `new Azure()` para todos los casos OAuth2:
```php
$provider = new Azure([
    'clientId' => $e_client_id,
    'clientSecret' => $e_client_secret,
    'tenantId' => $e_tenant,  // 'gmail' no es compatible con Azure
]);
```

## Solución Implementada

### 1. Detección de Provider por Tenant

Se modificó la lógica para detectar el tipo de OAuth2 basado en el campo `tenant`:

```php
if ($e_tenant == 'gmail') {
    // Gmail OAuth2 - Configuración especial
    write_log('CONFIGURANDO GMAIL OAUTH2');
    // ... implementación Gmail
} else {
    // Azure/Office365 OAuth2
    write_log('CONFIGURANDO AZURE/OFFICE365 OAUTH2');
    // ... implementación Azure existente
}
```

### 2. Creación de Provider Personalizado para Gmail

Se implementó una clase provider personalizada que extiende `AbstractProvider`:

```php
class SimpleGmailProvider extends \League\OAuth2\Client\Provider\AbstractProvider {
    private $accessToken;
    
    public function __construct($accessToken) {
        $this->accessToken = $accessToken;
    }
    
    public function getBaseAuthorizationUrl() {
        return 'https://accounts.google.com/o/oauth2/v2/auth';
    }
    
    public function getBaseAccessTokenUrl(array $params) {
        return 'https://oauth2.googleapis.com/token';
    }
    
    public function getAccessToken($grant, array $options = []) {
        return new AccessToken(['access_token' => $this->accessToken]);
    }
    
    // ... otros métodos requeridos
}
```

### 3. Función para Renovación de Tokens Gmail

Se añadió una función para renovar automáticamente los tokens de acceso expirados:

```php
function renovar_token_gmail($client_id, $client_secret, $refresh_token) {
    write_log('RENOVANDO TOKEN GMAIL - CLIENT_ID: ' . $client_id);
    
    $url = 'https://oauth2.googleapis.com/token';
    $data = array(
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'refresh_token' => $refresh_token,
        'grant_type' => 'refresh_token'
    );
    
    $options = array(
        'http' => array(
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        )
    );
    
    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    if ($result !== FALSE) {
        $response = json_decode($result, true);
        if (isset($response['access_token'])) {
            return $response['access_token'];
        }
    }
    
    return false;
}
```

### 4. Configuración Robusta con Fallback

Se implementó un sistema de fallback para casos donde OAuth2 no funcione:

```php
if (!$access_token) {
    write_log('ERROR: No se pudo obtener un token de acceso válido para Gmail');
    // Fallback a credenciales básicas
    $mail->isSMTP();
    $mail->Host = $emailHost;
    $mail->SMTPAuth = true;
    $mail->Username = $emailLogin;
    $mail->Password = $emailPassword; // Password de aplicación
} else {
    // Configuración OAuth2 completa
    $mail->AuthType = 'XOAUTH2';
    $gmail_provider = new SimpleGmailProvider($access_token);
    $mail->setOAuth(new OAuth([
        'provider' => $gmail_provider,
        'clientId' => $e_client_id,
        'clientSecret' => $e_client_secret,
        'refreshToken' => $e_refresh_token,
        'userName' => $emailLogin,
    ]));
}
```

### 5. Corrección de Problemas de Arrays

Se corrigieron warnings relacionados con arrays indefinidos en la configuración SMTP:

```php
// Antes (causaba warnings)
$emailSecurity = $datosEmail[1];
$emailPort = $datosHost[1];

// Después (con validación)
$emailSecurity = isset($datosEmail[1]) ? $datosEmail[1] : '';
$emailPort = isset($datosHost[1]) ? $datosHost[1] : 587;
```

## Pruebas y Validación

### Email de Prueba Exitoso
- **Email ID:** 56 (correoid_inb: 1162)
- **Cuenta:** desarrollo@sisma.cl
- **Destinatario:** jose.garrido@omegaccs.com
- **Resultado:** ✅ ENVIADO

### Logs de Envío Exitoso
```
2025-08-26 12:03:30 2324246 CONFIGURANDO GMAIL OAUTH2
2025-08-26 12:03:30 2324246 CLIENT ID 1002693864065-eohikl1045204mpjm0appeo1u197lde7.apps.googleusercontent.com
2025-08-26 12:03:30 2324246 userName  desarrollo@sisma.cl
2025-08-26 12:03:30 2324246 PORT 587
2025-08-26 12:03:30 2324246 HOST smtp.gmail.com
2025-08-26 12:03:30 2324246 TENANT gmail
2025-08-26 12:03:34 2324246 STATUS SEND EMAIL
2025-08-26 12:03:34 2324246 1
2025-08-26 12:03:34 2324246 LOG => CORREO ALMACENADO OK 1162
2025-08-26 12:03:34 2324246 FIN send_email.php HIJO 56 PID: 2324246
```

## Configuración de Base de Datos

### Tabla queue_email
Los emails de Gmail deben tener configurado:
- `tenant = 'gmail'`
- `client_id` con el ID de aplicación Google
- `client_secret` con el secreto de la aplicación
- `refresh_token` con el token de actualización
- `access_token` (opcional, se renueva automáticamente)

### Ejemplo de Configuración
```sql
UPDATE queue_email 
SET tenant = 'gmail',
    client_id = '1002693864065-eohikl1045204mpjm0appeo1u197lde7.apps.googleusercontent.com',
    client_secret = 'GOCSPX-...',
    refresh_token = '1//04...',
    access_token = 'ya29...'
WHERE login = 'desarrollo@sisma.cl';
```

## Beneficios de la Actualización

### ✅ Funcionalidades Mejoradas
1. **Soporte Completo Gmail OAuth2:** Los emails de Gmail ahora se envían correctamente
2. **Renovación Automática de Tokens:** Los tokens expirados se renuevan automáticamente
3. **Fallback Inteligente:** Si OAuth2 falla, intenta con credenciales básicas
4. **Mejor Logging:** Logs más detallados para debugging
5. **Compatibilidad Mantida:** Office365/Azure OAuth2 sigue funcionando igual

### ✅ Problemas Resueltos
1. **Emails Colgados:** Ya no se quedan bloqueados los procesos de envío Gmail
2. **Autenticación Fallida:** Se usa el provider correcto para cada tipo
3. **Warnings PHP:** Se eliminaron los warnings de arrays indefinidos
4. **Tokens Expirados:** Se manejan automáticamente

## Compatibilidad

### Sistemas Compatibles
- ✅ Gmail OAuth2 (nuevo)
- ✅ Office365/Azure OAuth2 (existente)
- ✅ SMTP tradicional con usuario/contraseña (existente)
- ✅ Cuentas mixtas en la misma instalación

### Dependencias
- PHPMailer (existente)
- League OAuth2 Client (existente)
- Greew Azure Provider (existente para Office365)

## Archivos Modificados

### `/var/www/html/apps/send_email.php`
- **Líneas añadidas:** ~100
- **Funciones nuevas:** `renovar_token_gmail()`, `SimpleGmailProvider` class
- **Lógica modificada:** Detección de provider OAuth2, configuración SMTP
- **Correcciones:** Validación de arrays, manejo de errores

## Próximos Pasos Recomendados

1. **Monitoreo:** Verificar logs durante los próximos días para asegurar estabilidad
2. **Documentación:** Actualizar manual de configuración de cuentas Gmail
3. **Backup:** Mantener backup del archivo original por seguridad
4. **Testing:** Probar con diferentes cuentas Gmail OAuth2 si están disponibles

## Contacto y Soporte

Para soporte técnico relacionado con esta actualización:
- Revisar logs en: `/var/omega/logs/apps/send_email.php_YYYYMMDD.log`
- Verificar configuración en tabla: `sisma.queue_email`
- Ejecutar manualmente: `php /var/www/html/apps/send_email.php [ID]`

---
*Actualización implementada exitosamente - Sistema de envío Gmail OAuth2 operativo*
