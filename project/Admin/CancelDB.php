<?php
    // error_reporting(0);  
    if (isset($_POST['s'])) {
        $city_name = $_POST['citynm'];
        
        // Create a connection
        $connect = mysqli_connect("localhost", "root", "", "tournest");

        // Correct SQL query (no spaces in column names)
        $q = "Delete from packages where city_name = '$city_name'";

        // Execute the query using the correct connection variable
        if (mysqli_query($connect, $q)) {
            include('CancelBooking.php');
        } else {
            echo "Error: " . mysqli_error($connect);
        }

        // Close the connection
        mysqli_close($connect);
    }
?>
