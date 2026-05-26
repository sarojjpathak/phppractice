<?php
function myerrorhandler($errno,$errstr,$strline,$errfile){
    error_log("\nHEY Saroj ERROR occur on file on $errfile  line [$errno] $errstr $strline<br>",3,"error.txt");
}
set_error_handler("myerrorhandler");
echo $v;
echo $c;
?>