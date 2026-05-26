<?php
function divide($n,$d){
try{
    if($d == 0){
        throw new Exception("denomenator cant be zero <br>");
    }
      echo  "<br>".$n/$d."<br>";
}
catch(Exception $e){
    echo $e->getMessage();
}

finally{
    static $count = 0;
    $count++;
  echo"<br>exception task completed<br>".$count;
}

}

divide(4,0);
divide(4,2);
divide(4,8);


?>