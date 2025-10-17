// Sistema de logging avanzado
const Logger = {
    // Niveles: 0=OFF, 1=ERROR, 2=WARN, 3=INFO, 4=DEBUG
    level: 4, // Cambiar a 0 para deshabilitar todo
    
    // Configuración por módulos (opcional)
    modules: {
        'ajax': true,
        'ui': true,
        'email': true,
        'interacciones': true
    },
    
    // Métodos de logging
    debug: function(message, module = 'general') {
        if (this.level >= 4 && this.modules[module] !== false) {
            console.log(`[DEBUG][${module}]`, message);
        }
    },
    
    info: function(message, module = 'general') {
        if (this.level >= 3 && this.modules[module] !== false) {
            console.info(`[INFO][${module}]`, message);
        }
    },
    
    warn: function(message, module = 'general') {
        if (this.level >= 2 && this.modules[module] !== false) {
            console.warn(`[WARN][${module}]`, message);
        }
    },
    
    error: function(message, module = 'general') {
        if (this.level >= 1 && this.modules[module] !== false) {
            console.error(`[ERROR][${module}]`, message);
        }
    },
    
    // Método para cambiar nivel dinámicamente
    setLevel: function(newLevel) {
        this.level = newLevel;
        console.log(`Logger level changed to: ${newLevel}`);
    },
    
    // Método para habilitar/deshabilitar módulos
    toggleModule: function(module, enabled) {
        this.modules[module] = enabled;
        console.log(`Module ${module} ${enabled ? 'enabled' : 'disabled'}`);
    }
};

// Alias para compatibilidad
const log = Logger.debug;
const logInfo = Logger.info;
const logWarn = Logger.warn;
const logError = Logger.error;