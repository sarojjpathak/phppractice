<!-- $file1content =C:\\Users\\patha\\OneDrive\\Desktop\\saroj.txt -->


<?php
$address1 = "C:\\Users\\patha\\OneDrive\\Desktop\\saroj.txt";
$copyaddress = "C:\\Users\\patha\\OneDrive\\Desktop\\upper.txt";


$file1 = fopen($address1,"r");
$content = fread($file1,filesize($address1));
$file2 = fopen($copyaddress,"w+");
fwrite($file2,strtoupper($content));
echo file_get_contents($copyaddress);
fclose($file1);
fclose($file2);
?>