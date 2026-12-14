<?php

//interest

$price = 10000;
$num = 5;

if($num>0){
    if($num>3){
        if($num>6){
            if($num>9){
                if($num>12){
                    $rate = 9;
                }else{
                    $rate = 8;   
                }
            }else{
                $rate = 6;   
            }
        }else{
            $rate = 4;   
        }
    }else{
        $rate = 3;   
    }
}else{
    $rate = 2;
}

$int = ($price * $num * $rate)/100;
echo "Total interest = $int <br>";

$total = $price + $int;
echo "Total Amount = $total <br>";

?>