<html>
 <head>
  <title>TourNest</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <style>
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    header {
      background-color: #1a202c;
      color: white;
    }
    .container {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
    }
    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 0;
    }
    nav a {
      color: white;
      margin-left: 1rem;
      text-decoration: none;
    }
    nav a:hover {
      color: #9CA3AF;
    }
    main {
      display: flex;
      flex-grow: 1;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background-color: white;
      text-align: center;
      padding: 2rem;
    }
    h1 {
      font-size: 2rem;
      font-weight: bold;
      margin-top: 5%;
    }
    .btn {
      background-color: #03d8fd;
      color: white;
      padding: 0.75rem 1.5rem;
      border-radius: 0.375rem;
      text-decoration: none;
    }
    .btn:hover {
      background-color: #0289bf;
    }
    footer {
      background-color: #1a202c;
      color: white;
      padding: 1rem 0;
      text-align: center;
    }
    .cancel-section {
      margin-top: 140px;
      margin-left: auto;
      text-align: center;
    }
    p {
      color: #718096;
    }
  </style>
 </head>
 <body>
  <!-- Header -->
  <header>
   <div class="container">
    <div class="header-content">
     <div class="logo" style="font-size:25px; font-weight:bold">
      <a href="index.php" style="color: white; text-decoration: none;">
        <span>Tour</span><span style="color: #03d8fd;">Nest</span>
      </a>
     </div>
     <nav>
      <a href="index.php#home">Home</a>
      <a href="index.php#gallery">Destination</a>
      <a href="index.php#pack">Packages</a>
      <a href="index.php#spo">Special Offers</a>
      <a href="index.php#blog">Blog</a>
      <a href="index.php#subs">Subscription</a>
     </nav>
    </div>
   </div>
  </header>
  
  <!-- Main Content -->
  <main>
   <h1>Congratulations!!!<br> Your Booking Confirm</h1>
   
   <div class="cancel-section">
    <div>
      <a class="btn" href="Cancel.php">CANCEL</a>
    </div>
    <p>Cancel your booking</p>
   </div>
  </main>

  <!-- Footer -->
  <footer>
   <div class="container">
    <p>All Rights Reserved. © 2024 TourNest</p>
   </div>
  </footer>
 </body>
</html>
