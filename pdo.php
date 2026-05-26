<?php
$pdo = new PDO("mysql:host=localhost;dbname=students","root","");
try{
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "successful connection";
}
catch(PDOException $e){
    echo "connection failed ".$e->getMessage();
}
?>