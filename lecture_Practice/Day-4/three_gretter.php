<?php

$a = 10;
$b = 0;
$c = 90;
$d = 121;

if($a>$b){
    if($a>$c){
        if($a>$d){
            echo 'A is gretter.';
        }else{
            echo 'D is gretter.';
        }
    }else{
        if($c>$d){
            echo 'C is gretter.';
        }else{
            echo 'D is gretter.';
        }
    }
}else{
    if($b>$c){
        if($b>$d){
            echo 'B is gretter.';
        }else{
            echo 'D is gretter.';
        }
    }else{
        if($c>$d){
            echo 'C is gretter.';
        }else{
            echo 'D is gretter.';
        }
    }
}

?>