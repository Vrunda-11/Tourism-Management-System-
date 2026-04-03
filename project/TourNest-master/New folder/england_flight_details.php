<?php
    // error_reporting(0);  
    if (isset($_POST['s'])) {
        $trip_type = $_POST['trip_type'];
        $dcity = $_POST['dcity'];
        $acity = $_POST['acity'];
        $chkindt = $_POST['chkindt'];
        $chkodt = $_POST['chkodt'];
        $adult = $_POST['adult'];
        $child = $_POST['child'];
        $infants = $_POST['infants'];
        $class = $_POST['class'];

        // Create a connection
        $connect = mysqli_connect("localhost", "root", "", "tournest");

        // Check connection
        if (!$connect) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Correct SQL query (no spaces in column names)
        $q = "INSERT INTO flight_details (trip_type, departure_city, arrival_city, check_in_date, check_out_date, adults, children, infants, class) VALUES ('$trip_type', '$dcity', '$acity', '$chkindt', '$chkodt', '$adult', '$child', '$infants', '$class')";

        // Execute the query using the correct connection variable
        if (mysqli_query($connect, $q)) {
            include('england_hoteldetails.php');
        } else {
            echo "Error: " . mysqli_error($connect);
        }

        // Close the connection
        mysqli_close($connect);
    }
?>
