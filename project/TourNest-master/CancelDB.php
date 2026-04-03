<?php
    // error_reporting(0);  
    if (isset($_POST['s'])) {
        $user = $_POST['usernm'];
        
        // Create a connection
        $connect = mysqli_connect("localhost", "root", "", "tournest");

        // Correct SQL query (no spaces in column names)
        $q = "Delete from tour_details where username = '$user'";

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
