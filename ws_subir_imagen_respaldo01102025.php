<?php
session_start();
include("/var/www/html/config_omega.php");
include './functions/testing.php';

date_default_timezone_set("America/Santiago");

// Crear conexión PDO
try {
    $pdo = new PDO("mysql:host={$server};dbname=omega_report;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    write_log("Error de conexión PDO: " . $e->getMessage());
    echo "Error de conexión a la base de datos";
    exit;
}

if(isset($_FILES['image']['name'])) {
    try {
        // Datos del archivo
        $uniqueid = $_POST['uniqueid'];
        $mensaje = $_POST['mensaje'] ?? '';
        $tipo_cola = $_POST['tipo_cola'] ?? '4'; // WhatsApp por defecto
        
        // Información del agente
        $nombre_agente = $_SESSION['nombre'] ?? 'Sistema';
        $idagente = $_SESSION['idagente'] ?? 0;
        
        // Fechas
        $ws_date = date("Y-m-d H:i:s");
        $fecha = date("Y-m-d");
        
        // Validar archivo
        $archivo_nombre = basename($_FILES['image']['name']);
        $archivo_tmp = $_FILES['image']['tmp_name'];
        $archivo_size = $_FILES['image']['size'];
        
        // Validar tamaño (máximo 10MB para imágenes)
        if($archivo_size > 10 * 1024 * 1024) {
            throw new Exception("Imagen muy grande. Máximo 10MB permitido.");
        }
        
        // Validar tipo de archivo
        $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($archivo_nombre, PATHINFO_EXTENSION));
        
        if(!in_array($extension, $extensiones_permitidas)) {
            throw new Exception("Tipo de imagen no permitido. Solo: " . implode(', ', $extensiones_permitidas));
        }
        
        // Validar tipo MIME
        $tipos_mime_validos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $archivo_tipo = $_FILES['image']['type'];
        
        if(!in_array($archivo_tipo, $tipos_mime_validos)) {
            throw new Exception("Tipo MIME no válido: {$archivo_tipo}");
        }
        
        // Crear directorio de destino
        $fecha_dir = date('Ymd');
        $dir_destino = "/var/www/link/wswh/files/out/";
        
        if(!file_exists($dir_destino)) {
            mkdir($dir_destino, 0755, true);
        }
        
        // Generar nombre único para el archivo
        $timestamp = time();
        $archivo_final = $timestamp . '_' . $archivo_nombre;
        $ruta_completa = $dir_destino . $archivo_final;
        $url_completa = "https://omegalink.omegaccs.com/wswh/files/out/{$archivo_final}";
        
        // Mover archivo
        if(!move_uploaded_file($archivo_tmp, $ruta_completa)) {
            throw new Exception("Error al subir el archivo al servidor");
        }
        
        write_log("Imagen subida: {$ruta_completa}");
        write_log("URL accesible: {$url_completa}");
        
        // Insertar en ws_message
        $insert_sql = "INSERT INTO omega_report.ws_message (uniqueid, ani, ws_date, fecha, tipo, formato, mensaje, mensaje2, direction, id_cola, id_inbound) VALUES (?, ?, ?, ?, '2', 'image', ?, ?, 'outbound', (SELECT id_cola FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1), (SELECT id_gestion FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1))";
        
        $stmt = $pdo->prepare($insert_sql);
        $params = [
            $uniqueid,
            $idagente, // ani del agente
            $ws_date,
            $fecha,
            $url_completa, // mensaje con URL completa accesible públicamente
            $mensaje, // mensaje2 con caption/texto si existe
            $uniqueid,
            $uniqueid
        ];
        
        $stmt->execute($params);
        $id_registro = $pdo->lastInsertId();
        
        write_log("Registro insertado en ws_message con ID: {$id_registro}");
        
        // Obtener número de destino
        $dest_sql = "SELECT origen FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1";
        $stmt_dest = $pdo->prepare($dest_sql);
        $stmt_dest->execute([$uniqueid]);
        $dest_result = $stmt_dest->fetch();
        
        if($dest_result) {
            $to_number = $dest_result['origen'];
            
            // Obtener configuración de WhatsApp
            $config_sql = "SELECT number FROM omega.ws_config WHERE id_cola = (SELECT id_cola FROM omega_report.interacciones_activas WHERE uniqueid = ? LIMIT 1) LIMIT 1";
            $stmt_config = $pdo->prepare($config_sql);
            $stmt_config->execute([$uniqueid]);
            $config_result = $stmt_config->fetch();
            
            $from_number = $config_result ? $config_result['number'] : '56932028262';
            
            // Insertar en tabla de envío
            $send_sql = "INSERT INTO omega_report.ws_ivr_send (to_number, from_number, id_msje, texto, tipo, id_tabla, url_imagen, webhook, uniqueid, fecha) VALUES (?, ?, ?, ?, 'image', ?, ?, '', ?, ?)";
            
            $send_params = [
                $to_number,
                $from_number,
                $id_registro,
                $mensaje,
                $id_registro,
                "http://".$_SERVER['HTTP_HOST'].$url_relativa,
                $uniqueid,
                $ws_date
            ];
            
            $stmt_send = $pdo->prepare($send_sql);
            $stmt_send->execute($send_params);
            write_log("Imagen programada para envío a WhatsApp: {$to_number}");
        }
        
        echo "1"; // Éxito
        
    } catch (Exception $e) {
        write_log("Error en ws_subir_imagen.php: " . $e->getMessage());
        echo $e->getMessage(); // Devolver mensaje específico del error
    }
} else {
    echo "No se recibió ninguna imagen"; // Mensaje específico
}
?>