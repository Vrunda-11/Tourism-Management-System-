<?php
if (isset($_POST['s'])) {
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];

    include('connectivity.php');

    // Use prepared statements to prevent SQL injection
    $select = $con->prepare("SELECT * FROM login WHERE email=? AND Password=?");
    $select->bind_param("ss", $email, $pwd);
    $select->execute();
    $result = $select->get_result();

    // Check if any rows are returned
    if ($result->num_rows > 0) {
        // User found, redirect to index.php
        header('Location: index.php');
        exit();
    } else {
        // No user found, redirect to signin.php
        header('Location: signin.php');
        exit();
    }
}
?>
