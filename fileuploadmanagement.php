<?php
if(isset($_POST['upload'])){
    $filename = $_FILES['myfile']['name'];
    $tempname = $_FILES['myfile']['tmp_name'];
   if(move_uploaded_file($tempname,"filecollection/".$filename)){
    echo "file uploaded sucessfully";
   }
   else{
    echo "failed";
   }
}