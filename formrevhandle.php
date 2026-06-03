<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_POST['submit'])){
        echo"form submitted sucessfully";
        $hobbies= (isset($_POST['hobbies']))?$_POST['hobbies']:"";
        echo implode(',',$hobbies);
    }
}

?>