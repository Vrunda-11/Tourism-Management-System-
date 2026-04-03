<?php
    // Connect to the database
    $con = mysqli_connect('localhost', 'root', '', 'tournest');

    // Check if connection was successful
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Correct the table name if it's incorrect
    $q = "SELECT * FROM tour_details"; // Correct the table name

    // Execute the query
    $exe2 = mysqli_query($con, $q);

    // Check if the query execution was successful
    if ($exe2 === false) {
        // Output the error message for debugging
        echo "Error: " . mysqli_error($con);
    } else {
        // Get the number of rows
        $num = mysqli_num_rows($exe2);
    }

    // Close the connection
    mysqli_close($con);
?>

<html>
<head>
<title>TourNest</title>
   <style>/* Global Styles */

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  line-height: 1.6;
  color: #333;
  font-family:Lucida Sans Unicode;
  background-color: #f9f9f9;
}
header{
    padding:17px;
    background-color: #333;
    color: #ffffff;
}

/* Table Styles */

table {
  width: 100%;
  border-collapse: collapse;
  margin: 20px auto;
}

th, td {
  padding: 10px;
  text-align: left;
  border: 1px solid #ddd;
}

th {
  background-color: #333;
}

.bg-white {
  background-color: #ffffff;
}

.bg-gray-800 {
  background-color: #333;
  color: #ffffff;
}

.py-2 {
  padding-top: 2px;
  padding-bottom: 2px;
}

.px-4 {
  padding-left: 4px;
  padding-right: 4px;
}
.coloumn_name{
    background-color: #4F8A6C;
}
footer{
    text-align:center;
    font-weight:bold;
    color:#fff;
    padding:10px;
    margin-top:481px;
    background-color: #333;
}

/* Additional Styles */

thead tr {
  color: #ffffff;
}

tbody tr:hover {
  background-color: #ddd;
}</style>
</head>
<body>
    <header>
    <div style=" font-size:25px; font-weight:bold;">
      <span style=" color:#fff;">Tour</span><span style="color:#03d8fd">Nest</span>
    </div><h1 style="margin-left:40%; margin-top:-50px">Booking Details</h1>
    </header>
    <table class="bg-white ">
    <thead>
                    <tr>
                        <th class="py-2 px-4">Booking_id</th>
                        <th class="py-2 px-4">username</th>
                        <th class="py-2 px-4">trip_type</th>
                        <th class="py-2 px-4">departure_city</th>
                        <th class="py-2 px-4">arrival_city</th>
                        <th class="py-2 px-4">check_in_date</th>
                        <th class="py-2 px-4">check_ot_date</th>
                        <th class="py-2 px-4">adutls</th>
                        <th class="py-2 px-4">children</th>
                        <th class="py-2 px-4">infants</th>
                        <th class="py-2 px-4">class</th>
                        <th class="py-2 px-4">Package_Amount</th>
                        <th class="py-2 px-4">Room_Charges</th>
                        <th class="py-2 px-4">Discount</th>
                        <th class="py-2 px-4">Grand_Total</th>
                    </tr>
                    <?php
                        for($i=1;$i<=$num;$i++)
                        {
                            $fetch=mysqli_fetch_row($exe2);
                            echo " <tr class='bg-gray-800 text-white'>
                            <th class='py-2 px-4'>$fetch[0]</th>
                            <th class='py-2 px-4'>$fetch[1]</th>
                            <th class='py-2 px-4'>$fetch[2]</th>
                            <th class='py-2 px-4'>$fetch[3]</th>
                            <th class='py-2 px-4'>$fetch[4]</th>
                            <th class='py-2 px-4'>$fetch[5]</th>
                            <th class='py-2 px-4'>$fetch[6]</th>
                            <th class='py-2 px-4'>$fetch[7]</th>
                            <th class='py-2 px-4'>$fetch[8]</th>
                            <th class='py-2 px-4'>$fetch[9]</th>
                            <th class='py-2 px-4'>$fetch[10]</th>
                            <th class='py-2 px-4'>$fetch[11]</th>
                            <th class='py-2 px-4'>$fetch[12]</th>
                            <th class='py-2 px-4'>$fetch[13]</th>
                            <th class='py-2 px-4'>$fetch[14]</th>
                            </tr>";
                        }
                        echo "</table>";
                    ?>
                </thead>
            </table>
        </div>
    </div>
    <footer>
        <p>All Rights Reserved. ©2024 TourNest</p>
    </footer>
</body>
</html>