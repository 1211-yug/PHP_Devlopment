<?php

$a = 120;
$b = 30;
$c = 190;

if($a<$b){
    if($a<$c){
        echo 'A is Smaller.';
    }else{
        echo 'C is Smaller.';
    }
}else{
    if($b<$c){
        echo 'B is Smaller.';
    }else{
        echo 'C is Smaller.';
    }
}

?>