<?php
session_start();
if(isset($_SESSION['user'])&&isset($_SESSION['pass']))
    {
        echo "welcome".$_SESSION['user'];
    }
else{
    echo "please login";
}

?>