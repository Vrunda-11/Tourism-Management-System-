<?php
    // error_reporting(0);  
    if (isset($_POST['s'])) {
        $card_no = $_POST['card_no'];
        $cardholdernm = $_POST['cardholdernm'];
        $expirydt = $_POST['expirydt'];
        $CVV = $_POST['CVV'];
        $paymethod = $_POST['paymethod'];
        
        // Create a connection
        $connect = mysqli_connect("localhost", "root", "", "tournest");

        // Check connection
        if (!$connect) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Correct SQL query (no spaces in column names)
        $q = "INSERT INTO luxury_payment(Package_Amount, Room_Charges, Discount, Grand_Total, Card_Number, Cardholder_Name, Expiry_Date, CVV, Payment_Method) VALUES ('$999','$29.93','-','$1028.93','$card_no','$cardholdernm','$expirydt','$CVV','$paymethod')";

        // Execute the query using the correct connection variable
        if (mysqli_query($connect, $q)) {
           echo "Inserted";
            // include('hoteldetails.php');
        } else {
            echo "Error: " . mysqli_error($connect);
        }

        // Close the connection
        mysqli_close($connect);
    }
?>
