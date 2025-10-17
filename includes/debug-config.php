<?php
// Configuración de debugging desde PHP
$debug_config = [
    'enabled' => true, // Cambiar a false en producción
    'level' => 'debug', // debug, info, warn, error, off
    'modules' => [
        'ajax' => true,
        'ui' => true,
        'email' => true,
        'interacciones' => true
    ]
];

// Función para generar el JavaScript de configuración
function generateDebugConfig($config) {
    $js_config = json_encode($config);
    return "
    <script>
    // Configuración de debug generada desde PHP
    const DEBUG_CONFIG = {$js_config};
    
    const Logger = {
        isEnabled: function(module = 'general') {
            if (!DEBUG_CONFIG.enabled) return false;
            if (DEBUG_CONFIG.modules[module] === false) return false;
            return true;
        },
        
        log: function(message, module = 'general') {
            if (this.isEnabled(module)) {
                console.log(`[${module.toUpperCase()}]`, message);
            }
        },
        
        info: function(message, module = 'general') {
            if (this.isEnabled(module) && ['debug', 'info'].includes(DEBUG_CONFIG.level)) {
                console.info(`[INFO][${module.toUpperCase()}]`, message);
            }
        },
        
        warn: function(message, module = 'general') {
            if (this.isEnabled(module) && ['debug', 'info', 'warn'].includes(DEBUG_CONFIG.level)) {
                console.warn(`[WARN][${module.toUpperCase()}]`, message);
            }
        },
        
        error: function(message, module = 'general') {
            if (this.isEnabled(module) && DEBUG_CONFIG.level !== 'off') {
                console.error(`[ERROR][${module.toUpperCase()}]`, message);
            }
        }
    };
    
    // Alias globales
    window.debugLog = Logger.log;
    window.logInfo = Logger.info;
    window.logWarn = Logger.warn;
    window.logError = Logger.error;
    </script>";
}
?>

<!-- Incluir en tus páginas PHP -->
<?= generateDebugConfig($debug_config) ?>