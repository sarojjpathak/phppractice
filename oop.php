<?php
class bankmanagementsystem{
    public  $user;
    public $bankbalance;
    function __construct($name,$balance){
        $this->user = $name;
        $this->bankbalance = $balance;
        echo "User Name : $this->user <br> Available Balance : $this->bankbalance";
    
    }
    public function display(){
       echo "User Name : $this->user <br> Available Balance : $this->bankbalance";
    }

    public function withdraw($amt){
        echo "<br>you want to withdraw Rs. $amt <br>";
        echo "______________processing______________";
        if($this->bankbalance > $amt){
             echo "<br>__________you have sufficient balance to withdraw___________<br>";
            $this->bankbalance -= $amt;
        }
        else
            {
                echo "<br>**************insufficient balance ***************<br>";
            }
        echo "<br> Available Balance : $this->bankbalance<br>";
         }
   
    public function deposit($amt){
         echo "<br>__________processing for depositing Rs. $amt in $this->user acount___________<br>";
        $this->bankbalance += $amt;
         echo "<br> Available Balance : $this->bankbalance<br>";
    }
    function __destruct(){
        echo "<br>[----destructor called for $this->user]<br>";
    }

    
}

$obj = new bankmanagementsystem("saroj pathak",5000);
$obj->withdraw(6000);
$obj2 = new bankmanagementsystem("sameer pathak",200000);
$obj->withdraw(3000);
echo "hello";
$obj->deposit(16000);



echo "<br>---------------flow of constructor and destructor----------<br>";
class Student{
   public $sid;
   function __construct($n){
    $this->sid = $n;
    echo " <br> $n constructor called";
   }
   function __destruct(){
    echo " <br> $this->sid destructor called<br>";
   }



}

$obj1 = new Student(1);
$obj2 = new Student(2);
$obj3 = new Student(3);
$obj4 = new Student(4);
unset($obj4);

?>