
<form method="POST">
    <label >Enter your age:</label>
    <input type="number" name="age">
    <input type="submit" value="Check Eligibility">
</form>

<?php

if(isset($_POST['age'])) {
    $age = $_POST['age'];
    if($age >= 18){
        echo " You are eligible to vote $age";
    }else{
        echo " You are not eligible to vote $age";
    }
}

?>