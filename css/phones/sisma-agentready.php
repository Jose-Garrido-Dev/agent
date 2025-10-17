<?php

$ip = $_GET['ip'];

$xml = "<YealinkIPPhoneExecute Beep=\"yes\">\n";
$xml .= "<ExecuteItem URI=\"Led:LINE3=fastflash\" /> \n";
$xml .= "</YealinkIPPhoneExecute>\n";

$xml .= "<?xml version=\"1.0\" encoding=\"ISO-8859-1\"?> \n";
$xml .= "<YealinkIPPhoneTextScreen Beep=\"yes\" \n";
$xml .= "   cancelAction=\"http://192.168.2.50/phones/cancel.php\" \n";
$xml .= "   doneAction=\"http://10.1.0.105/menu.php\" \n";
$xml .= "	Timeout=\"15\" \n";
$xml .= "	LockIn=\"yes\"> \n";
$xml .= "<Title wrap=\"no\">ESTADO AGENTE</Title> \n";
$xml .= "<Text>Today I am very glad, as you pleased? Testing is being done is not familiar with the equipment, Every skyscraper starts.</Text> \n";
$xml .= "<SoftKey index=\"1\"> \n";
$xml .= "   <Label>Select</Label> \n";
$xml .= "   <URI>SoftKey:Select</URI> \n";
$xml .= "</SoftKey> \n";
$xml .= "<SoftKey index=\"2\"> \n";
$xml .= "   <Label>Custom</Label> \n";
$xml .= "   <URI>http://10.1.0.105/menu1.xml</URI> \n";
$xml .= "</SoftKey> \n";
$xml .= "<SoftKey index=\"4\"> \n";
$xml .= "   <Label>Remove</Label> \n";
$xml .= "   <URI>http://D:eclipseworkspaceaastramenumymenu.php?menu_source=menu2&amp;menu_user=201&amp;menu_action=remove&amp;menu_page=1</URI> \n";
$xml .= "</SoftKey> \n";
$xml .= "<SoftKey index=\"5\"> \n";
$xml .= "   <Label>exit</Label> \n";
$xml .= "   <URI>SoftKey:Exit</URI> \n";
$xml .= "</SoftKey> \n";
$xml .= "<SoftKey index=\"6\"> \n";
$xml .= "   <Label>More</Label> \n";
$xml .= "   <URI>http://D:eclipseworkspaceaastramenumymenu.php?menu_source=menu2&amp;menu_user=201&amp;menu_set=2&amp;menu_page=1</URI> \n";
$xml .= "</SoftKey> \n";
$xml .= "</YealinkIPPhoneTextScreen> \n";


print $xml;

#$xml = "<YealinkIPPhoneTextScreen Beep=\"yes\">\n";
#$xml .= "<Title>Push test</Title>\n";
#$xml .= "<Text>This is a test for pushing text to a phone.</Text>\n";
#$xml .= "</YealinkIPPhoneTextScreen>\n";


#push2phone("192.168.2.50","192.168.2.100",$xml);
#replace 10.1.3.8 with your Apache ip address
#replace 10.1.3.180 with your phone ip address
?>
