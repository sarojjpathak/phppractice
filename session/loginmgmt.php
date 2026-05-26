<?php
session_start();

if(isset($_POST["login"])){
$user = $_POST['username'];
$pass = $_POST['password'];
}
$_SESSION['user']= "$user";
$_SESSION['pass']= "$pass";
if(isset($_SESSION['user']))
    {
    header("Location:dashboard.php");
    exit;
}
echo "login sucessfully";


?>
