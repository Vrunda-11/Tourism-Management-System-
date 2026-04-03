<?php
    // error_reporting(0);  
    if (isset($_POST['s'])) {
        // Create a connection
        $connect = mysqli_connect("localhost", "root", "", "tournest");

        // Check connection
        if (!$connect) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Correct SQL query (no spaces in column names)
        $q = "INSERT INTO deluxe_payment(Package_Amount, Room_Charges, Discount, Grand_Total) VALUES ('$999','$29.93','-','$1028.93')";

        // Execute the query using the correct connection variable
        if (mysqli_query($connect, $q)) {
            include('ConfirmBooking.php');
        } else {
            echo "Error: " . mysqli_error($connect);
        }

        // Close the connection
        mysqli_close($connect);
    }
?>
