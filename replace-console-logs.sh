#!/bin/bash
# Script para reemplazar console.log por debugLog en archivos PHP con múltiples scripts

ARCHIVO="${1:-email_outbound.php}"  # Usar parámetro o email_outbound.php por defecto

echo "🔧 Procesando archivo: $ARCHIVO"

# Verificar que el archivo existe
if [ ! -f "$ARCHIVO" ]; then
    echo "❌ Error: El archivo $ARCHIVO no existe"
    echo "💡 Uso: $0 [nombre_archivo.php]"
    exit 1
fi

# Hacer backup con timestamp
BACKUP="${ARCHIVO}.backup.$(date +%Y%m%d_%H%M%S)"
cp "$ARCHIVO" "$BACKUP"
echo "✅ Backup creado: $BACKUP"

# Verificar si ya existe el sistema de debug
if grep -q "debugLog" "$ARCHIVO"; then
    echo "⚠️  El archivo ya contiene funciones debugLog"
    read -p "¿Continuar con el reemplazo? (y/n): " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        echo "❌ Operación cancelada"
        exit 1
    fi
fi

# Buscar el primer <script> tag y agregar el sistema de debug
echo "📝 Agregando sistema de debug..."

# Crear archivo temporal con el sistema de debug
cat > /tmp/debug_system.js << 'EOF'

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

EOF

# Insertar el sistema de debug después del primer <script>
awk '
/<script[^>]*>/ && !debug_added {
    print $0
    while ((getline line < "/tmp/debug_system.js") > 0) {
        print line
    }
    close("/tmp/debug_system.js")
    debug_added = 1
    next
}
{ print }
' "$ARCHIVO" > "${ARCHIVO}.tmp"

mv "${ARCHIVO}.tmp" "$ARCHIVO"

# Reemplazar console.log por debugLog (preservar console.error y console.warn)
echo "🔄 Reemplazando console.log por debugLog..."
sed -i 's/console\.log(/debugLog(/g' "$ARCHIVO"

# Opcional: Reemplazar console.info también
sed -i 's/console\.info(/debugInfo(/g' "$ARCHIVO"

# Limpiar archivo temporal
rm -f /tmp/debug_system.js

echo "✅ Procesamiento completado!"
echo "📋 Resumen:"
echo "   - Backup: $BACKUP"
echo "   - Sistema de debug agregado al primer <script>"
echo "   - console.log reemplazado por debugLog"
echo "   - console.info reemplazado por debugInfo"
echo ""
echo "🎛️  Para controlar los logs:"
echo "   - Cambiar DEBUG_MODE = false para deshabilitar"
echo "   - Usar Logger.debug('mensaje', 'modulo') para logs con módulo"
echo ""
echo "🧪 Para probar:"
echo "   debugLog('Test message');"
echo "   Logger.debug('Ajax call', 'ajax');"