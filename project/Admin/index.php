<!DOCTYPE html>
<html>
<head>
<title>TourNest</title>
<style>
body {
  font-family:Lucida Sans Unicode;
  background-color: #f4f4f4;
  padding: 0;
  margin: 0;
}

.header {
  background-color: #333;
  color: white;
  padding: 10px 0;
  text-align: center;
}

.header h1 {
  margin: 0;
}

.container {
  display: flex;
  padding: 20px;
  gap: 20px;
}

.sidebar {
  background-color: #333;
  color: white;
  width: 200px;
  padding: 20px;
}

.sidebar h3 {
  margin-top: 0;
  color: #fff;
}

.sidebar ul {
  list-style: none;
  padding: 0;
  margin-top: 20px;
}

.sidebar li {
  padding: 10px 0;
  border-bottom: 1px solid #555;
}

.main {
  flex: 1;
  background-color: white;
  padding: 20px;
}

.card {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  padding: 20px;
  text-align: center;
  height: 150px;
}

.card i {
  font-size: 30px;
}

.card h3 {
  margin-top: 10px;
}

.card span {
  font-size: 20px;
  font-weight: bold;
}

footer{
    text-align:center;
    font-weight:bold;
    color:#fff;
    padding:2px;
    margin-top:175px;
    background-color: #333;
}
</style>
</head>
<body>

<div class="header">
    <div style=" font-size:25px; font-weight:bold;">
      <span style=" color:#fff;">Tour</span><span style="color:#03d8fd">Nest</span>
    </div>
</div>

<div class="container">
  <div class="sidebar">
    <h3>ADMIN PANEL</h3>
    <ul>
      <li><button><a href="index.php">Dashboard</a></button></li>
      <li><button><a href="Booking_details.php">Booking Details</a></button></li>
      <li><button><a href="packages_details.php">Packages Details</a></button></li>
      <li><button><a href="Packages.php">Add Package</a></button></li>
    </ul>
  </div>
  <div class="main">
    <div class="card" style="background-color: #f8f9fa;">
      <i class="fas fa-calendar-alt"></i>
      <h3><a href="Booking_details.php">Booking</a></h3>
    </div>
    <div class="card" style="background-color: #d4edda;">
      <i class="fas fa-building"></i>
      <h3><a href="packages_details.php">Packages</a></h3>
    </div>
  </div>
</div>
<footer>
        <p>All Rights Reserved. ©2024 TourNest</p>
    </footer>
</body>
</html>