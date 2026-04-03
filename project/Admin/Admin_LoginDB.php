  
<?php
if (isset($_POST['s'])) 
{
    $Name = "Vrunda";
    $pwd = "123";
    include('connectivity.php');

    $q = "Select * from admin_login where Name='.$Name.' and Password='.$pwd'";
    if(mysqli_query($con, $q))
    { 
        // header('index.php');
        header('Location: index.php');
    } 
    else 
    {
        echo "Error: " . mysqli_error($con);
    }    
}
?>