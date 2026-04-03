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
      padding: 16px 0;
    }

    .container {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo a {
      font-size: 24px;
      font-weight: bold;
      text-decoration: none;
      color: white;
    }

    .logo span {
      color: #03d8fd;
    }

    nav {
      display: flex;
      gap: 16px;
    }

    nav a {
      color: white;
      text-decoration: none;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #718096;
    }

    main {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background-color: white;
      text-align: center;
      padding: 64px 0;
    }

    main h1 {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 16px;
    }

    footer {
      background-color: #1a202c;
      color: white;
      text-align: center;
      padding: 16px 0;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="container">
      <div class="logo">
        <a href="index.php">
          <span style="color:white">Tour</span><span>Nest</span>
        </a>
      </div>
      <nav>
        <a href="index.php#home">Home</a>
        <a href="index.php#gallery">Destination</a>
        <a href="index.php#pack">Packages</a>
        <a href="index.php#blog">Blog</a>
        <a href="index.php#subs">Subscription</a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <h1>Your Booking has been Canceled!!!</h1>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p style="margin-left:40%">All Rights Reserved. © 2024 TourNest</p>
    </div>
  </footer>
</body>
</html>
