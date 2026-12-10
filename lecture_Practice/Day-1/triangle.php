<?php

$l = 10;
$h = 12;
$ans = $l * $h / 2;
echo "Area of Triangle is $ans";

?>

<form>

    <table>

        <tr>
            <td>Enter a triangle Length :- </td>
            <td><input type="text" name="length"></td>
        </tr>
        
        <tr>
            <td>Enter a triangle Height :- </td>
            <td><input type="text" name="height"></td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Area of Triangle">
            </td>
        </tr>

    </table>

</form>

<?php

if(isset($_GET['submit'])){
    $length = $_GET['length'];
    $height = $_GET['height'];
    $area = $length * $height / 2;

    echo "Area of Triangle is :- $area";
    echo "<br>-------------------------------<br>";
}

?>
