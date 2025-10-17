<?php
session_name('omegacrm');
session_start();

include("./user_status.php");
include './functions/testing.php';
include("./config_sisma.php");

write_log("termina sesion");
?>
