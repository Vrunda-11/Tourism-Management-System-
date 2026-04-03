<?php
    // error_reporting(0);  
    if (isset($_POST['s'])) {
        $username = $_POST['username'];
        $trip_type = $_POST['trip_type'];
        $dcity = $_POST['dcity'];
        $acity = $_POST['acity'];
        $chkindt = $_POST['chkindt'];
        $chkodt = $_POST['chkodt'];
        $adult = $_POST['adult'];
        $child = $_POST['child'];
        $infants = $_POST['infants'];
        $class = $_POST['class'];
        $amount = "$999";
        $charges = "$29.93";
        $disc = "-";
        $total = "$1028.93";

        // Create a connection
        $connect = mysqli_connect("localhost", "root", "", "tournest");

        // Check connection
        if (!$connect) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Correct SQL query (no spaces in column names)
        $q = "INSERT INTO tour_details(username, trip_type, departure_city, arrival_city, check_in_date, check_ot_date, adutls, children, infants, class, Package_Amount, Room_Charges, Discount, Grand_Total) VALUES ('$username','$trip_type', '$dcity', '$acity', '$chkindt', '$chkodt', '$adult', '$child', '$infants', '$class', '$amount', '$charges', '$disc', '$total')";

        // Execute the query using the correct connection variable
        if(mysqli_query($connect, $q)) {
            header('Location: Italy_hoteldetails.php');
        } else {
            echo "Error: " . mysqli_error($connect);
        }

        // Close the connection
        mysqli_close($connect);
    }
?>
