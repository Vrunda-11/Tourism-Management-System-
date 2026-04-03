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
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 0;
    }

    header a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      font-size: 20px;
    }

    nav a {
      margin-left: 16px;
      color: white;
      text-decoration: none;
    }

    nav a:hover {
      color: #a0aec0;
    }

    main {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 100px 0;
      background-color: white;
    }

    form div {
      margin-top: 20px;
    }

    label {
      font-size: 25px;
      font-weight: bold;
      color: #1a202c;
    }

    input {
      width: 500px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      margin-top: 10px;
    }

    button {
      background-color: #03d8fd;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #039bd1;
    }

    footer {
      height: 4%;
      margin-top:-20px;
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
      <div><a href="index.php"><span>Tour</span><span style="color:#03d8fd">Nest</span></a></div>
  
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <form action="CancelDB.php" method="POST">
      <div style="margin-top:-250px;">
        <label>City Name :</label>
        <input type="text" placeholder="City Name" name="citynm">
      </div>
      <div style="margin-top:40px;">
        <div>
          <button type="submit" name="s">DELETE</button>
        </div>
      </div>
    </form>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p style="margin-left:40%;margin-top:-12px">All Rights Reserved. © 2024 TourNest</p>
    </div>
  </footer>
</body>
</html>
