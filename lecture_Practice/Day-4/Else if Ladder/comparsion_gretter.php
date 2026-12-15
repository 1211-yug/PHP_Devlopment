<?php

$a=120;
$b=120;
$c=250;

if($a==$b && $b==$c){
    echo "A,B and C are same.<br>";
}
else if($a==$b){
    echo "A and B are same.<br>";
}
else if($b==$c){
    echo "B and C are same.<br>";
}
else if($a==$c){
    echo "A and C are same.<br>";
}


if($a>$b && $a>$c){
    echo "A is gretter.<br>";
}
else if($b>$a && $b>$c){
    echo "b is gretter.<br>";
}
else{
    echo "C is gretter.<br>";
}

?>