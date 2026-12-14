<?php

$maths = 83;
$science = 80;
$social_science = 88;
$gujarati = 83;
$hindi = 87;

$total = $maths + $science + $social_science + $gujarati + $hindi;
echo "Total = $total/500<br>";

$per = $total / 500 * 100;
echo "Per = $per%<br>";


if($per >= 30){
    if($per >= 50){
        if($per >= 70){
            if($per >= 80){
                if($per >= 90){
                    echo '<span style="color:green">A+ Grade.</span><br>';
                }else{
                    echo '<span style="color:green">A Grade.</span><br>';
                }
            }else{
                echo '<span style="color:blue">B Grade.</span><br>';
            }
        }else{
            echo '<span style="color:blue">C Grade.</span><br>';
        }
    }else{
        echo '<span style="color:skyblue">D Grade.</span><br>';
    }
}else{
    echo '<span style="color:red">You Are Fail.</span>';
}

?>