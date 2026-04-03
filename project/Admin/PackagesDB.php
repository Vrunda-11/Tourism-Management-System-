<?php
    // error_reporting(0);  
    if (isset($_POST['s'])) {
       
        $city_name = $_POST['city_name'];
        $price = $_POST['price'];
        $facility = $_POST['facility'];
       
        // Create a connection
        $connect = mysqli_connect("localhost", "root", "", "tournest");

        // Check connection
        if (!$connect) {
            die("Connection failed: " .mysqli_connect_error());
        }

        // Correct SQL query (no spaces in column names)
        $q = "INSERT INTO packages (city_name, price, facility) VALUES ('$city_name', '$price', '$facility')";

        // Execute the query using the correct connection variable
        if (mysqli_query($connect, $q)) {
            include('PackagesAddedSuccessfully.php');
        } else {
            echo "Error: " . mysqli_error($connect);
        }

        // Close the connection
        mysqli_close($connect);
    }
?>
