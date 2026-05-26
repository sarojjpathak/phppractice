<?php
$fp = fopen("error.txt","r");
// $result = fread($fp,filesize("error.txt"));
// echo $result;
while(!feof($fp)){
  echo  fgetc($fp);
  echo "<br>";

}
$data = file_get_contents("notes.txt");
echo $data;
readfile("saroj.txt");

fclose($fp)
?>