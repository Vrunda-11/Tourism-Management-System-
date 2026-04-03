<?php
if (isset($_POST['s'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $Phone_no = $_POST['Phone_no']; 
    $pwd = $_POST['pwd'];

    include('connectivity.php');
    
    // SQL query to insert data into the login table
    $q = "INSERT INTO login(name, Email, Phone_no, Password) VALUES ('$name', '$email', '$Phone_no', '$pwd')";

    // Execute the query and check if the insertion was successful
    if (mysqli_query($con, $q)) {
        header('Location: index.php');
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>





