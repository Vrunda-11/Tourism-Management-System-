<html>
 <head>
  <title>TourNest</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <style>
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      font-family:Lucida Sans Unicode;
    }
    header {
      background-color: #1a202c;
      color: white;
    }
    .container {
      width: 90%;
      max-width: 1200px;
      margin-top: -20px;
      display: flex;
      justify-content: space-between;
      padding: 16px 0;
    }
    .brand {
      font-size: 24px;
      font-weight: bold;
    }
    .brand span {
      color: #03d8fd;
    }
    main {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 64px 0;
      background-color: #ffffff;
    }
    h1 {
      font-size: 36px;
      font-weight: bold;
      margin-bottom: 16px;
      margin-top: -60px;
    }
    .delete-section {
      margin-top: 140px;
      margin-left: 80%;
      text-align: center;
    }
    .delete-button {
      background-color: #03d8fd;
      color: white;
      padding: 12px 24px;
      border: none;
      border-radius: 4px;
      text-decoration: none;
      font-size: 16px;
    }
    .delete-button:hover {
      background-color: #02b7db;
    }
    p {
      color: #718096;
      margin-top: 8px;
    }
    footer {
      height:4%;
      background-color: #1a202c;
      color: white;
      padding: 16px 0;
      text-align: center;
    }
  </style>
 </head>
 <body>
  <!-- Header -->
  <header>
   <div class="container">
    <div class="brand">
      <a href="index.php">
        <span style="color:white;padding:2px;margin-left:20px;">Tour</span><span>Nest</span>
      </a>
    </div>
   </div>
  </header>
  <!-- Main Content -->
  <main>
   <h1>Package Added Successfully!!!!</h1>
   <div class="delete-section">
    <a href="Cancel.php" class="delete-button">DELETE</a>
    <p>Delete your Package</p>
   </div>
  </main>
  <!-- Footer -->
  <footer>
   <div class="container">
    <p style="margin-left:50%;">All Rights Reserved. © 2024 TourNest</p>
   </div>
  </footer>
 </body>
</html>
