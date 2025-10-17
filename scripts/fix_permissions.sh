#!/bin/bash
# Script para mantener permisos correctos en directorios de WhatsApp

# Directorios a verificar
DIRS=(
    "/var/www/link/wswh/files/"
    "/var/www/link/wswh/files/in/"
    "/var/www/link/wswh/files/out/"
)

for dir in "${DIRS[@]}"; do
    if [ -d "$dir" ]; then
        # Cambiar propietario a www-data
        chown -R www-data:www-data "$dir"
        # Establecer permisos correctos
        chmod -R 755 "$dir"
        echo "Permisos corregidos en: $dir"
    else
        echo "Directorio no existe: $dir"
    fi
done

echo "Verificación de permisos completada."
