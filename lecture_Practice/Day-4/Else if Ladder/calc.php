<form method="POST">
    <table border="1">
        <tr>
            <td>A : </td>
            <td><input type="text" name="a"/></td>
        </tr>
        <tr>
            <td>B : </td>
            <td><input type="text" name="b"/></td>
        </tr>
        <tr>
            <td>Choice : </td>
            <td>
                <select name="choice">
                    <option value="">---Select choice---</option>        
                    <option value="+">Addition</option>        
                    <option value="-">Substration</option>        
                    <option value="*">Multiplication</option>       
                    <option value="/">Division</option>       
                </select>
            </td>
        </tr>
        <tr>
            <td><input type="Submit" name="submit" value="Calc"></td>
</tr>
    </table>

</form>

<?php

if(!empty($_POST['submit'])){

    $a=!empty($_POST['a'])?$_POST['a']:0;
    $b=!empty($_POST['b'])?$_POST['b']:0;
    $choice=!empty($_POST['choice'])?$_POST['choice']:0;

    if($choice=='+'){
        $add = $a + $b;
        echo "Addition = $add <br>";
        }
    else if($choice=='-'){
        $sub = $a - $b;
        echo "Substration = $sub <br>";
    }
    else if($choice=='*'){
        $mul = $a * $b;
        echo "Multiplication = $mul <br>";
    }
    else if($choice=='/'){
        $div = $a / $b;
        echo "Division = $div <br>";
    }else{
        echo "No Choice Selected.";
    }

}

?>