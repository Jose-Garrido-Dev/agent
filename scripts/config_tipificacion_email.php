<?php
// Script para configurar la tipificación obligatoria de emails
// Uso: php config_tipificacion_email.php [modo]
// modo: 0 = Solo obligatorio sin respuesta (comportamiento actual)
// modo: 1 = Siempre obligatorio

include("../../config_omega.php");

$modo = isset($argv[1]) ? intval($argv[1]) : null;

echo "=== CONFIGURACIÓN TIPIFICACIÓN OBLIGATORIA PARA EMAILS ===\n\n";

// Consultar configuración actual
$query = "SELECT * FROM omega.interacciones WHERE tipo_interaccion = 2 AND categoria = 14";
$result = mysqli_query($link, $query);

echo "Consultando configuración actual:\n";
echo "Query: $query\n\n";

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo "CONFIGURACIÓN ACTUAL ENCONTRADA:\n";
    echo "- Tipo Interacción: " . $row['tipo_interaccion'] . " (2 = Email)\n";  
    echo "- Categoría: " . $row['categoria'] . " (14 = Tipificaciones motivo)\n";
    echo "- Valor: " . $row['valor'] . "\n\n";
    
    $valor_actual = intval($row['valor']);
    echo "COMPORTAMIENTO ACTUAL:\n";
    if ($valor_actual == 1) {
        echo "✅ MOTIVO SIEMPRE OBLIGATORIO - Para todos los emails sin excepción\n";
    } else {
        echo "✅ MOTIVO SOLO OBLIGATORIO SIN RESPUESTA - Solo cuando no se ha contestado el email\n";
    }
} else {
    echo "❌ NO SE ENCONTRÓ CONFIGURACIÓN - Usando comportamiento por defecto\n";
    echo "Comportamiento por defecto: Motivo solo obligatorio cuando no se ha contestado\n";
}

echo "\n" . str_repeat("=", 60) . "\n\n";

if ($modo !== null) {
    if ($modo == 0 || $modo == 1) {
        $descripcion_modo = ($modo == 1) ? 
            "Motivo siempre obligatorio para emails" : 
            "Motivo solo obligatorio cuando no se ha contestado email";
            
        echo "CONFIGURANDO NUEVO MODO: $modo\n";
        echo "Descripción: $descripcion_modo\n\n";
        
        // Verificar si existe el registro
        if ($result && mysqli_num_rows($result) > 0) {
            // Actualizar registro existente
            $update_query = "UPDATE omega.interacciones SET valor = $modo WHERE tipo_interaccion = 2 AND categoria = 14";
            echo "Actualizando registro existente...\n";
            echo "Query: $update_query\n";
            
            if (mysqli_query($link, $update_query)) {
                echo "✅ CONFIGURACIÓN ACTUALIZADA EXITOSAMENTE\n\n";
            } else {
                echo "❌ ERROR AL ACTUALIZAR: " . mysqli_error($link) . "\n\n";
                exit(1);
            }
        } else {
            // Crear nuevo registro
            $insert_query = "INSERT INTO omega.interacciones (tipo_interaccion, categoria, valor) VALUES (2, 14, $modo)";
            echo "Creando nuevo registro...\n";
            echo "Query: $insert_query\n";
            
            if (mysqli_query($link, $insert_query)) {
                echo "✅ CONFIGURACIÓN CREADA EXITOSAMENTE\n\n";
            } else {
                echo "❌ ERROR AL CREAR: " . mysqli_error($link) . "\n\n";
                exit(1);
            }
        }
        
        echo "NUEVA CONFIGURACIÓN APLICADA:\n";
        if ($modo == 1) {
            echo "🔒 MOTIVO SIEMPRE OBLIGATORIO - Para cerrar cualquier interacción de email\n";
        } else {
            echo "🔓 MOTIVO SOLO OBLIGATORIO SIN RESPUESTA - Solo cuando no se contestó el email\n";
        }
        
    } else {
        echo "❌ MODO INVÁLIDO - Use 0 o 1\n";
        echo "0 = Solo obligatorio sin respuesta\n";
        echo "1 = Siempre obligatorio\n";
        exit(1);
    }
} else {
    echo "OPCIONES DISPONIBLES:\n";
    echo "php config_tipificacion_email.php 0  # Solo obligatorio sin respuesta (comportamiento actual)\n";
    echo "php config_tipificacion_email.php 1  # Siempre obligatorio\n\n";
    
    echo "DESCRIPCIÓN DE MODOS:\n";
    echo "• Modo 0: Motivo obligatorio solo cuando el agente no ha contestado el email\n";
    echo "• Modo 1: Motivo siempre obligatorio, independiente si se contestó o no\n\n";
}

mysqli_close($link);
echo "Script completado.\n";
?>
