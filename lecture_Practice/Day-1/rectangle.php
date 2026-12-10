<?php

$l = 10;
$h = 12;
$ans = $l * $h;

echo "Area of Rectangle is $ans";

?>

<form>

    <table>

        <tr>
            <td>Enter a rectangle Length :- </td>
            <td><input type="text" name="length"></td>
        </tr>
        
        <tr>
            <td>Enter a rectangle Height :- </td>
            <td><input type="text" name="height"></td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Area of Rectangle">
            </td>
        </tr>

    </table>

</form>

<?php

if(isset($_GET['submit'])){
    $length = $_GET['length'];
    $height = $_GET['height'];
    $area = $length * $height;

    echo "Area of Rectangle is :- $area";
    echo "<br>-------------------------------<br>";
}

?>
