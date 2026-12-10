<form>
    <table border="1">
        <tr>
            <td colspan="2" align="center">Marksheets</td>    
        </tr>
        <tr>
            <td>Enter Name :- </td>
            <td><input type="text" name="name"> </td>
        </tr>

        <tr>
            <td>Enter Gujarati Marks :- </td>
            <td><input type="text" name="gujarati"> </td>
        </tr>
        
        <tr>
            <td>Enter English Marks :- </td>
            <td><input type="text" name="english"> </td>
        </tr>
        
        <tr>
            <td>Enter Maths Marks :- </td>
            <td><input type="text" name="maths"> </td>
        </tr>
        
        <tr>
            <td>Enter Science Marks :- </td>
            <td><input type="text" name="science"> </td>
        </tr>

        <tr>
            <td>Enter Social Science Marks :- </td>
            <td><input type="text" name="social_science"> </td>
        </tr>

        <tr>
            <td>Enter Hindi Marks :- </td>
            <td><input type="text" name="hindi"> </td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Sums">
            </td>
        </tr>

    </table>
</form>

<?php

if(isset($_GET['submit'])){
    $name = $_GET['name'];
    $gujarati = $_GET['gujarati'];
    $english = $_GET['english'];
    $maths = $_GET['maths'];
    $science = $_GET['science'];
    $social_science = $_GET['social_science'];
    $hindi = $_GET['hindi'];
    $total = $gujarati + $english + $maths + $science + $social_science + $hindi;
    $Per = ($total / 700) * 100;

    echo "Name is :- $name <br>";
    echo "Gujarati Marks is :- $gujarati<br>";
    echo "English Marks is :- $english<br>";
    echo "Maths Marks is :- $maths<br>";
    echo "Science Marks is :- $science<br>";
    echo "Social Science Marks is :- $social_science<br>";
    echo "Hindi Marks is :- $hindi<br>";
    echo "Total Marks is :- $total<br>";
    echo "Percentage is :- $Per%<br>";
    echo "<br>-------------------------------<br>";

    }
?>