
<?php

include './user_status.php';
include './functions/testing.php';


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <?php header("Content-type: text/html; charset=UTF-8"); ?>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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

    $current_page = isset($_GET['pagina']) ? $_GET['pagina'] : 1;

    ?>
    <link rel="stylesheet" href="./assets/bootstrap-4.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/font-awesome.min.css">
    <!--    <link href="./css/email_inbox.css" rel="stylesheet">-->
    <link href="./css/toastr.min.css" rel="stylesheet">
    <style>
        .badge1 {
            position:relative;
        }
        .badge1[data-badge]:after {
            content:attr(data-badge);
            position:absolute;
            top:-30px;
            right:-3px;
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
<body>
<!--Loading de carga para pagina-->
<div id="loader_page"></div>
<br>
<div class="container-fluid">
    <div class="row">
        <!-- left Side -->
        <div class="col-sm-6">
            <div class="row">
                <div class="col">

                </div>
                <div class="col">
                    <form class="form-inline float-right">
                        <label class="my-1 mr-2 col-form-label-sm" for="inlineFormCustomSelectPref">Ver</label>
                        <select class="custom-select my-1 mr-sm-2 form-control-sm" id="inlineFormCustomSelectPref">
                            <option value="1">5</option>
                            <option value="12">12</option>
                            <option value="20">20</option>
                        </select>
                </div>
            </div>
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link active" id="inbox_queues-tab" data-toggle="tab" href="#inbox_queues" role="tab" aria-controls="inbox_queues" aria-selected="true"><i class="fa fa-inbox" aria-hidden="true"></i>
                        Inbox Cola <span class="badge badge-light">60</span></a>
                    <a class="nav-item nav-link" id="inbox_agent-tab" data-toggle="tab" href="#inbox_agent" role="tab" aria-controls="inbox_agent" aria-selected="false"><i class="fa fa-user-circle-o" aria-hidden="true"></i>
                        Mi Inbox <span class="badge badge-light">10</span></a>
                    <a class="nav-item nav-link" id="inbox_pending-tab" data-toggle="tab" href="#inbox_pending" role="tab" aria-controls="inbox_pending" aria-selected="false"><i class="fa fa-at" aria-hidden="true"></i> Pendientes <span class="badge badge-light">1</span></a>
                    <a class="nav-item nav-link" id="inbox_response-tab" data-toggle="tab" href="#inbox_response" role="tab" aria-controls="inbox_response" aria-selected="false"><i class="fa fa-at" aria-hidden="true"></i> Respondiendo <span class="badge badge-light">0</span></a>
                </div>
            </nav>

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="inbox_queues" role="tabpanel" aria-labelledby="inbox_queues-tab">
                    <div class="list-group">
                        <div id="list_inbox_queues"></div>
                    </div>
                    <nav class="mt-4">
                        <ul class="pagination justify-content-end"></ul>
                    </nav>

                </div>
                <div class="tab-pane fade" id="inbox_agent" role="tabpanel" aria-labelledby="inbox_agent-tab">...</div>
                <div class="tab-pane fade" id="inbox_pending" role="tabpanel" aria-labelledby="inbox_pending-tab">...</div>
                <div class="tab-pane fade" id="inbox_response" role="tabpanel" aria-labelledby="inbox_response-tab">...</div>
            </div>

        </div>
        <!-- Right Side -->
        <div class="col-sm-6 ">
            <div id="email_inbox_view"></div>
        </div>
    </div>
</div>
<input type="hidden" id="value_email" value="<?php echo $total_correos; ?>" onchange="charge_view_emails()">
<script src="./js/jquery-3.3.1.min.js"></script>
<script src="./assets/bootstrap-4.1.3/js/bootstrap.min.js"></script>
<script src="./app/js/email_inbox.js"></script>
<script src="./js/toastr.js"></script>



</body>
</html>
