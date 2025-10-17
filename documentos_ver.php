<?PHP


$file = basename(urldecode($_GET['archivo']));
$filedir = '/var/omega/files/ws/out/';
if (file_exists($filedir.$file)) {
$contents = file_get_contents($filedir . $file);

  // $imginfo = getimagesize($filedir . $file);
  //  $mimetype = $imginfo['mime'];
   header('Content-type: application');
   echo $contents;
}
?>

