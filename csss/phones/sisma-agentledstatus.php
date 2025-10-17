<?php
require_once("config.php");

$ledstatus = $_GET['ledstatus'];


$xml = "<?xml version=\"1.0\" encoding=\"ISO-8859-1\"?> \n";
$xml .= "<YealinkIPPhoneExecute Beep=\"no\">\n";
$xml .= "<ExecuteItem URI=\"Led:LINE3=$ledstatus\" /> \n";
$xml .= "</YealinkIPPhoneExecute>\n";

print $xml;

?>
