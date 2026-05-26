<?php

$str = "hello world this is world 1 2 3 ";
if (preg_match("/worlds/",$str))
    {
        print "found";
    }
else {
    echo "not found";
}

$str2 = "hieveryonenyy9A";
if (preg_match("/^[a-zA-Z0-9]+.{5}$/",$str2))
    {
        print "found";
    }
else {
    echo "not found";
}
echo "email verification <br>";
$email = "pathaksaroj333@gmail.com";
$pattern = "/^[a-zA-Z0-9]+@[a-z]+\.[a-z]{2,}$/";
if(preg_match("/^[a-zA-Z0-9]+@[a-z]+\.[a-z]{2,}$/" , $email)){
    echo "match";
}
else{
    echo "dont match";
}




echo "pregreplace <br>";
$str = "hello my name is @saroj@   good morning";
$pattern = "/@[a-z]+@/";
 echo preg_replace($pattern,"sameer",$str);




echo "pass verificatiom <br>";
$pass = "Aa9@1234jfk";
$pattern = "/(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*[\W]).{8,}/";
if(preg_match($pattern,$pass)){
    echo "valid password";
}
else{
    echo "invalid password";
}

echo "preg match all <br>";
$str = "a1 b2 34m4m3m32n4j2 c3 a4";

preg_match_all("/[a-z][0-9]/", $str, $matches);

print_r($matches);
