<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TourNest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        header {
            background-color: #333;
            color: white;
            padding: 10px;
        }
        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            padding: 0 15px;
        }
        header a:hover {
            color: gray;
        }
        header .logo span {
            font-size: 24px;
            font-weight: bold;
        }
        header .logo span.blue {
            color: #03d8fd;
        }
        main {
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: white;
            text-align: center;
            padding: 50px 0;
        }
        form {
            margin-top: -250px;
        }
        form label {
            display: block;
            font-size: 25px;
            color: black;
            margin-bottom: 10px;
        }
        form input {
            width: 500px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        form button {
            background-color: #03d8fd;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        form button:hover {
            background-color: #02b4d2;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <span>Tour</span><span class="blue">Nest</span>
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
        <form action="CancelDB.php" method="POST">
            <div>
                <label for="usernm">Username</label>
                <input type="text" placeholder="Username" name="usernm" id="usernm">
            </div>
            <div>
                <button type="submit" name="s">CANCEL</button>
            </div>
        </form>
    </main>

    <!-- Footer -->
    <footer>
        <p>All Rights Reserved. © 2024 TourNest</p>
    </footer>
</body>
</html>
