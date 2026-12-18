<form style="text-align: center; background-color: #f0f0f0; padding: 20px; " method="GET">
    <h2>Day of the Week</h2>
    <h5>Enter a number between 1 and 7 :- </h5>
    <input type="number" name="day" min="1" max="7" required style="text-align: center; border: 1px solid #ccc; padding: 5px; "><br><br>
    <input type="submit" value="Submit" style="background-color: #4CAF50; color: white; border: none; padding: 10px 20px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; cursor: pointer; border-radius: 4px;"><br><br>
    
    <?php 
    
    $choice = isset($_GET['day']) ? $_GET['day'] : null;

    switch ($choice) {
        case 1:
            echo "Monday";
            break;
        case 2:
            echo "Tuesday";
            break;
        case 3:
            echo "Wednesday";
            break;
        case 4:
            echo "Thursday";
            break;
        case 5:
            echo "Friday";
            break;
        case 6:
            echo "Saturday";
            break;
        case 7:
            echo "Sunday";
            break;
        default:
            echo "Invalid choice.";
            break;
    }

?>
</form>