<?php
/**
 * Endpoint AJAX para actualizar el estado visual de correos padre cuando reciben respuestas
 * Permite resaltar correos en tiempo real sin refresh
 */

include '../user_status.php';
include '../functions/testing.php';
include '../config_sisma.php';

$idagente = $_SESSION['idagente'];
$sitio = $_SESSION['site'];

header('Content-Type: application/json');

try {
    mysqli_select_db($link, $db_report);
    
    /**************************************************************************************************/
    // Obtener colas del agente
    mysqli_select_db($link, $database);
    $query = "SELECT queue_name FROM queue_member WHERE sitio = '".$sitio."' AND membername = '".$idagente."' ";
    $result = mysqli_query($link, $query);
    $queue_belongs_agent = [];
    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['queue_name'] != '') {
            $queue_belongs_agent[] = $row['queue_name'];
        }
    }
    mysqli_free_result($result);
    
    if (empty($queue_belongs_agent)) {
        echo json_encode(['success' => false, 'message' => 'No hay colas asignadas']);
        exit;
    }
    
    mysqli_select_db($link, $db_report);
    
    /**************************************************************************************************/
    // Buscar correos padre que tienen respuestas nuevas (no leídas)
    $correos_padre_con_actividad = [];
    
    foreach ($queue_belongs_agent as $queue) {
        $query = "SELECT DISTINCT 
                        ei_padre.id,
                        ei_padre.correo_subject,
                        ei_padre.correo_from,
                        ei_padre.correo_date,
                        ei_padre.leido as padre_leido,
                        COUNT(ei_respuesta.id) as respuestas_nuevas
                  FROM sismareport.email_inbound ei_padre
                  INNER JOIN sismareport.email_inbound ei_respuesta 
                  ON ei_padre.id = ei_respuesta.correoid_padre
                  WHERE ei_padre.sitio = '".$sitio."' 
                  AND ei_padre.qname = '".$queue."'
                  AND ei_respuesta.leido = 0 
                  AND ei_respuesta.es_respuesta = 1
                  GROUP BY ei_padre.id, ei_padre.correo_subject, ei_padre.correo_from, ei_padre.correo_date, ei_padre.leido
                  ORDER BY ei_padre.correo_date DESC";
        
        $result = mysqli_query($link, $query);
        
        while ($row = mysqli_fetch_assoc($result)) {
            $correos_padre_con_actividad[] = [
                'id' => $row['id'],
                'subject' => $row['correo_subject'],
                'from' => $row['correo_from'],
                'date' => $row['correo_date'],
                'padre_leido' => $row['padre_leido'],
                'respuestas_nuevas' => $row['respuestas_nuevas'],
                'queue' => $queue
            ];
        }
        
        mysqli_free_result($result);
    }
    
    /**************************************************************************************************/
    // Respuesta JSON
    $response = [
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'correos_padre_con_actividad' => $correos_padre_con_actividad,
        'total_correos_padre' => count($correos_padre_con_actividad)
    ];
    
    write_log("Correos padre con actividad encontrados: " . count($correos_padre_con_actividad));
    
    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}

mysqli_close($link);
?>
