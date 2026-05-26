<?php
$address = "C:\\Users\\patha\\OneDrive\\Desktop\\saroj.txt";
$file = fopen($address,"r");
echo fread($file,filesize($address));
$file = fopen($address,"a+");
fwrite($file,"\nThis is new line");
echo fread($file,filesize($address));
fclose($file);



?>