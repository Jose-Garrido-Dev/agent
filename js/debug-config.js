// === SISTEMA DE DEBUG GLOBAL ===
// Este archivo debe cargarse PRIMERO en todas las páginas

// Configuración global
window.DEBUG_CONFIG = {
    enabled: true, // Cambiar a false para producción
    level: 'debug', // debug, info, warn, error, off
    modules: {
        'ajax': true,
        'ui': true,
        'email': true,
        'interacciones': true,
        'general': true
    }
};

// Función principal de debug
window.debugLog = function(...args) {
    if (window.DEBUG_CONFIG.enabled) {
        console.log('[DEBUG]', ...args);
    }
};

window.debugInfo = function(...args) {
    if (window.DEBUG_CONFIG.enabled && ['debug', 'info'].includes(window.DEBUG_CONFIG.level)) {
        console.info('[INFO]', ...args);
    }
};

window.debugWarn = function(...args) {
    if (window.DEBUG_CONFIG.enabled && ['debug', 'info', 'warn'].includes(window.DEBUG_CONFIG.level)) {
        console.warn('[WARN]', ...args);
    }
};

window.debugError = function(...args) {
    if (window.DEBUG_CONFIG.enabled && window.DEBUG_CONFIG.level !== 'off') {
        console.error('[ERROR]', ...args);
    }
};

// Logger con módulos
window.Logger = {
    debug: function(message, module = 'general') {
        if (window.DEBUG_CONFIG.enabled && window.DEBUG_CONFIG.modules[module] !== false) {
            console.log(`[DEBUG][${module.toUpperCase()}]`, message);
        }
    },
    
    info: function(message, module = 'general') {
        if (window.DEBUG_CONFIG.enabled && window.DEBUG_CONFIG.modules[module] !== false && 
            ['debug', 'info'].includes(window.DEBUG_CONFIG.level)) {
            console.info(`[INFO][${module.toUpperCase()}]`, message);
        }
    },
    
    warn: function(message, module = 'general') {
        if (window.DEBUG_CONFIG.enabled && window.DEBUG_CONFIG.modules[module] !== false && 
            ['debug', 'info', 'warn'].includes(window.DEBUG_CONFIG.level)) {
            console.warn(`[WARN][${module.toUpperCase()}]`, message);
        }
    },
    
    error: function(message, module = 'general') {
        if (window.DEBUG_CONFIG.enabled && window.DEBUG_CONFIG.modules[module] !== false && 
            window.DEBUG_CONFIG.level !== 'off') {
            console.error(`[ERROR][${module.toUpperCase()}]`, message);
        }
    },
    
    // Utilidades para control dinámico
    setLevel: function(level) {
        window.DEBUG_CONFIG.level = level;
        console.log(`Debug level changed to: ${level}`);
    },
    
    toggleModule: function(module, enabled) {
        window.DEBUG_CONFIG.modules[module] = enabled;
        console.log(`Module ${module} ${enabled ? 'enabled' : 'disabled'}`);
    },
    
    disable: function() {
        window.DEBUG_CONFIG.enabled = false;
        console.log('Debug disabled');
    },
    
    enable: function() {
        window.DEBUG_CONFIG.enabled = true;
        console.log('Debug enabled');
    }
};

// Mostrar estado inicial
if (window.DEBUG_CONFIG.enabled) {
    console.log('🐛 Debug System Initialized - Level:', window.DEBUG_CONFIG.level);
}