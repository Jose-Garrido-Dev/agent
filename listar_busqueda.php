<?php include './user_status.php';
include './functions/testing.php';
 ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>AGENTE OMEGA</title>
    <?php
    $sFecha2 = date ("d-m-Y");
    $pagina='BANDEJA DE ENTRADA OMEGA ';

    include './encabezado.php';
    include './fuentes.php';

    $sEjecutivo = $_SESSION['nombre'];
    $idagente = $_SESSION['idagente'];
    $sAnexo = $_SESSION['anexo'];
    $sitio=$_SESSION['site'];

    ?>
    <link href="./css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/email_inbox.css" rel="stylesheet">
    <link href="./css/toastr.min.css" rel="stylesheet">


    <style>
        body {
            margin-left: 0px;
            margin-top: 0px;
            margin-right: 0px;
            margin-bottom: 0px;

        }
        .badge1 {
            position:relative;
        }
        .badge1[data-badge]:after {
            content:attr(data-badge);
            position:absolute;
            top:27px;
            right:5px;
            font-size:.9em;
            background:#f76816;
            color:white;
            width:25px;height:25px;
            text-align:center;
            line-height:24px;
            border-radius:50%;
            box-shadow:0 0 1px #333;
        }

    </style>
</head>

<?php
include("./config_sisma.php");
mysqli_select_db($database, $link);
/******************************************************************************************/
// COLAS
$texto ="SELECT q1.nombre 
                 FROM queue_email q1 
                 INNER JOIN queue_member q2 
                 ON q1.nombre = q2.queue_name 
                 AND q1.site = q2.sitio 
                 AND q2.membername = ".$idagente;

$result = mysqli_query($link,$texto);
$queues = array();
while ($fila = mysqli_fetch_array($result,mysqli_ASSOC)){
    $queues[] = $fila;
}
mysqli_free_result($result);

/***************************************************************************************************/
mysqli_select_db($db_report, $link);
/***************************************************************************************************/
// CORREOS SEGUN COLA

$texto = "SELECT i.id, i.correo_id, i.correo_subject, i.correo_date, i.correo_from, i.correo_body, i.qname,i.id,i.correo_cc,i.correo_to,i.sitio,i.state,a.ruta,s.nombre
                  FROM email_inbound AS i
                  LEFT JOIN email_inbound_attach AS a
                  ON i.id = a.correo_id
                  LEFT JOIN $database.site AS s
                  ON i.sitio = s.id
                  WHERE state = 4
                  ORDER BY i.correo_date DESC";


$result = mysqli_query($link,$texto);
$emails = array();

while ($fila = mysqli_fetch_array($result,mysqli_ASSOC)){
    foreach ($queues as $queue => $key) {
        if ($key['nombre'] == $fila['qname']) {
            $emails[] = $fila;
            write_log(1);
        }
    }
}

mysqli_free_result($result);
/******************************************************************************************************/

/*Formato a Fecha*/
function emailDate($param){
    $emaildateinb = explode(" ", $param);
    echo '<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span> '.$emaildateinb[0];
}

/*Formato Hora*/
function emailHour($param){
    $emaildateinb = explode(" ", $param);
    echo '<span class="glyphicon glyphicon-time" aria-hidden="true"></span> '.$emaildateinb[1];
}

/*******PAGINACION DE EMAILS **********************/
//Cuandos registros devuelve la consula (emails totales)
/*******PAGINACION DE EMAILS **********************/
$per_page = 5;
$total_rows = count($emails);
$pages = ceil($total_rows / $per_page);
$current_page = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
$current_page = ($total_rows > 0) ? min($pages, $current_page) : 1;
$start = $current_page * $per_page - $per_page;

$slice = array_slice($emails, $start, $per_page);





?>
<body>
<br>

<div class="container-fluid">
    <div class="row">
        <!-- left Side -->
        <div class="col-xs-6 ">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#inbox" data-toggle="tab"><span class="glyphicon glyphicon-inbox">
                        </span> Bandeja de Entrada</a></li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
                <div class="tab-pane fade in active" id="inbox">
                    <div class="list-group">
                        <?php
                        if(!empty($emails)){
                            foreach ($slice as $email => $value) {
                                // foreach ($emails as $email => $value){
                                ?>
                                <a href="#" class="list-group-item"  onclick="viewEmail(<?php echo $value['id'] ?>)">
                                    <div class="row">
                                        <div class="col-xs-1 text-left">
                                            <input  type="checkbox" name="check_email[]" >
                                        </div>
                                        <div class="col-xs-11 text-right">
                                            <span class="label label-default ">
                                                cola: <?php echo $value['qname'] ?> | sitio: <?php echo $value['nombre'] ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-xs-12">

                                            <h3 class="Estilo8"><?php echo $value['correo_from'] ?></h3>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-xs-12">
                                            <span class="Estilo4"> <?php echo utf8_encode($value['correo_subject']) ?></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xs-12 text-right">
                                            <?php if(isset($value['ruta']) && !empty($value['ruta'])) { ?>
                                                <span class="glyphicon glyphicon-paperclip"></span>&nbsp;
                                            <?php } ?>
                                            <span class="badge badge-omega ">
                                            <?php emailDate($value['correo_date']) ?>&nbsp;  <?php emailHour($value['correo_date']) ?>
                                            </span>
                                        </div>
                                    </div>
                                </a>

                            <?php }
                        }else {?>
                            <div class="well">
                                No hay correo en la bandeja de entrada
                            </div>
                        <?php }?>
                    </div>
                </div>
            </div>
            <ul class="pagination pull-right">
                <?php if($current_page != 1){ ?>
                    <li><a href="?pagina=<?php echo $current_page - 1 ?>" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>
                <?php } ?>

                <?php
                for($i=1; $i<=$pages; $i++) {


                    if($current_page == $i){
                        echo '<li class="active"><a href="#">'.$i.'</a></li>';

                    }else {
                        echo '<li><a href="?pagina='.$i.'">'.$i.'</a></li>';
                    }
                }

                ?>
                <?php if($current_page != $pages){ ?>
                <li><a href="?pagina=<?php echo $current_page+1 ?>" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>
                <?php } ?>
            </ul>
        </div>
        <!-- Right Side -->
        <div class="col-xs-6 ">
            <div id="test"></div>
            <div id="email"></div>

        </div>
    </div>
</div>

<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./js/bootstrap.min.js"></script>
<script src="./js/toastr.js"></script>
<script src="./js/loading/src/loadingoverlay.min.js"></script>
<script src="./js/loading/extras/loadingoverlay_progress/loadingoverlay_progress.min.js"></script>

<script>

    function refresh() {
        location.reload();
    }


    /*Loading se ejecuta en peticion ajax*/
    $(document).ajaxStart(function(){
        $("#email").LoadingOverlay("show");
    });
    $(document).ajaxStop(function(){
        $("#email").LoadingOverlay("hide");
    });

    /*Trae email a la vista segun id*/
    function viewEmail(id){

        $.ajax({
            data:  {'idemail' : id},
            url:   './ajax_email_inbox.php',
            dataType: 'html',
            type:  'post',

            success:  function (response) {
                jQuery("#email").html(response);
            }

        });
    }

    /*paso correo a la cola del agente*/
    function encolaCorreo(id,sitio,qname){

        $.ajax({
            data:  {'idemail' : id, 'sitio' : sitio, 'qname' : qname},
            url:   './ajax_email_pendientecola.php',
            type:  'post',

            success:  function (response) {

                if (response == 1){
                    window.open('./email_inb.php','_blank');
                    setTimeout ("refresh()", 1000);
                }
                else if(response == 0) {

                    toastr.error('El correo ya fue agregado a la cola','OMEGA',{timeOut: 3000, positionClass: "toast-top-right" });
                    setTimeout ("refresh()", 3000);

                }
            },
            error: function(response) {
                alert(response);
            }
        });


    }

    /*Elimino correo desde la tabla inbound*/
    function eliminarCorreo(id){

        $.ajax({
            data:  {'idemail' : id},
            url:   './ajax_email_eliminarcorreo.php',
            type:  'post',

            success:  function (response) {

                if (response == 1){
                    location.href ="./email_inbox.php";
                }
            },
            /*  error: function(response) {
                  alert(response);
              }       */
        });

    }
</script>


</body>
</html>