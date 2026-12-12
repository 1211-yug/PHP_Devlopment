<form method="POST">
    <table border="1">
        <tr>
        <td>Enter A number: </td>
        <td><input type="number" name="num1"></td>
    </tr>
    <tr>
        <td>Enter B number: </td>
        <td><input type="number" name="num2" required></td>
    </tr>

    <tr>
        <td><input type="submit" value="find Greater"></td>
    </tr>

</table>
</form>

<?php

if($_POST){

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];

    if($num1 > $num2){
        echo "$num1 is greater than $num2";
    } else {
        echo "$num2 is greater than $num1";
    }

}

?>