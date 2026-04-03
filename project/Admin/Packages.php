<html>
<head>
<title>TourNest</title>
    <script src="https://cdn.tailwindcss.com"></script>
   
    <style>
      body{font-family:Lucida Sans Unicode;}
        form {
  max-width: 600px;
  margin: 40px auto;
  padding: 20px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
.logo{text-decoration: none;}
label {
  font-weight:bold;
  display: block;
  margin-left:53px;
  margin-bottom: 10px;
}

input[type="text"], input[type="number"] {
  width: 460px;
  height: 30px;
  border-radius: 5px;
  margin-bottom: 20px;
  margin-left:50px;
  padding: 20px;
  border: 1px solid #ccc;
}

input[type="submit"] {
  background-color: #03d8fd;
  color: #fff;
  margin-left:50px;
  width:460px;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

input[type="submit"]:hover {
  background-color: #03d8fd;
}
footer{
    text-align:center;
    font-weight:bold;
    color:#fff;
    padding:10;
    margin-top:-20px;
    background-color: #333;
}

    </style>
</head>
<body style="background-color:#DEE5D4;"><header style="background-color:#45474B; padding:10px;">
        <div class="logo" style=" font-size:25px; font-weight:bold;"><a href="index.php">
            <span style=" color:#fff;">Tour</span><span class="text-blue-400" style="color:#03d8fd">Nest</span></a>
        </div>
</header>
<form action="PackagesDB.php" method="POST" style="background-color:#EEEDEB;">
  <h1 style="margin-left:50px; font-size:30px; font-weight:bold">ADD PACKAGES</h1>
  <label for="city_name">City Name:</label>
  <input type="text" id="city_name" placeholder="city_name" name="city_name"><br><br>
  
  <label for="price">Price:</label>
  <input type="text" id="price" placeholder="price"  name="price"><br><br>
  
  <label for="facility">Facility:</label>
  <input type="text" id="facility"  placeholder="facility" name="facility"><br><br>
  
  <input type="submit" value="Add Packages" name="s">
</form>
<footer>
        <p>All Rights Reserved. ©2024 TourNest</p>
    </footer>
</body>
</html>




