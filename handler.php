<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["user"])||empty($_POST["pass"])){
        echo "you need to write both user and pass";
    }
    else{
        if($_POST["user"]=="saroj"&& $_POST["pass"]=="1234"){
            echo "welcome".htmlspecialchars($_POST["user"]);
        }
        else{
            if($_POST["user"]!="saroj" && $_POST["pass"]=="1234"){
                echo "wrong username";
            }
            else{
                echo "wrong pass";
            }
        }
    }
}



echo "<br><a href="notesdownloadhandler.php">note download</a>";



?>