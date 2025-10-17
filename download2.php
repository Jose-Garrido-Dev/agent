<?php
$filename = $_GET['file'];

$filename2 = "/tmp/".time().rand(1,1000).".mp3";

$filename2 = ereg_replace("\.\.","",$filename2);
$filename2 = ereg_replace("%2e","",$filename2);
$filename2 = ereg_replace("/+","/",$filename2);

$filename3 = "/var/lib/asterisk/sounds/callback/".$filename;

$filename3 = ereg_replace("\.\.","",$filename3);
$filename3 = ereg_replace("%2e","",$filename3);
$filename3 = ereg_replace("/+","/",$filename3);

exec("/usr/bin/sox ".$filename3." ".$filename2);

// required for IE, otherwise Content-disposition is ignored
if(ini_get('zlib.output_compression'))
  ini_set('zlib.output_compression', 'Off');

// addition by Jorg Weske
$file_extension = strtolower(substr(strrchr($filename2,"."),1));

if( $filename2 == "" ) 
{
  echo "<html><title>Download</title><body>ERROR: download file NOT SPECIFIED. USE download.php?file=filepath</body></html>";
  exit;
} elseif ( ! file_exists( $filename2 ) ) 
{
  echo "<html><title>Download</title><body>ERROR: File not found. USE download.php?file=filepath</body></html>";
  exit;
};
switch( $file_extension )
{
  case "pdf": $ctype="application/pdf"; break;
  case "exe": $ctype="application/octet-stream"; break;
  case "zip": $ctype="application/zip"; break;
  case "doc": $ctype="application/msword"; break;
  case "xls": $ctype="application/vnd.ms-excel"; break;
  case "ppt": $ctype="application/vnd.ms-powerpoint"; break;
  case "gif": $ctype="image/gif"; break;
  case "png": $ctype="image/png"; break;
  case "jpeg":
  case "jpg": $ctype="image/jpg"; break;
  default: $ctype="application/force-download";
}
header("Pragma: public"); // required
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Cache-Control: private",false); // required for certain browsers 
header("Content-Type: $ctype");
// change, added quotes to allow spaces in filenames, by Rajkumar Singh
header("Content-Disposition: attachment; filename=\"".basename($filename2)."\";" );
header("Content-Transfer-Encoding: binary");
header("Content-Length: ".filesize($filename2));
readfile("$filename2");
exit();

?>