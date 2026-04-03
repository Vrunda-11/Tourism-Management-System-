<html>
<head>
    <title>TourNest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            background-color: #f7fafc;
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #1a202c;
            color: white;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        nav {
            margin-left: 670px;
        }

        nav a {
            margin-right: 0rem ;
            padding:5px;
            color: white;
            text-decoration: none;
        }

        nav a:hover {
            color: #a0aec0;
        }

        h1 {
            font-size: 2rem;
            font-weight: 600;
        }

        .hotel-details {
            background-color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            padding: 1rem;
            display: flex;
        }

        .hotel-details img {
            width: 33.333%;
            border-radius: 0.5rem;
        }

        .hotel-details .info {
            width: 66.666%;
            padding-left: 1rem;
        }

        .hotel-details .info h2 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .hotel-details .info p {
            margin: 0.5rem 0;
        }

        .hotel-details .book-now {
            width: 33.333%;
            text-align: right;
        }

        .book-now button {
            background-color: #03d8fd;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.25rem;
            margin-top: 1rem;
            cursor: pointer;
        }

        .book-now button a {
            color: white;
            text-decoration: none;
        }

        footer {
            background-color: #1a202c;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: 140px;
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <div class="logo">
                <a href="index.php" style="text-decoration: none; color: white; font-size: 25px; font-weight: bold;">
                    <span>Tour</span><span style="color:#03d8fd">Nest</span>
                </a>
            </div>
            <nav>
                <a href="index.php#home">Home</a>
                <a href="index.php#gallery">Destination</a>
                <a href="index.php#pack">Packages</a>
                <a href="index.php#blog">Blog</a>
                <a href="index.php#sbus">Subscription</a>
            </nav>
        </div>
    </header>
    <h1 style="margin-left:40%">Hotel Details</h1>
    <main class="container">
        

        <div class="hotel-details">
            <img src="./assets2/bookings/room.jpg" alt="Deluxe Room Image">
            <div class="info">
                <h2>Deluxe Room</h2>
                <p>Features: 2 Bed &nbsp;&nbsp; 1 Bath</p>
                <p>Facilities: wifi &nbsp;&nbsp; Television &nbsp;&nbsp; A.C</p>
            </div>
            <div class="book-now">
                <button><a href="Italy_Deluxe.php">Book Now</a></button>
            </div>
        </div>
    </main>

    <footer>
        <p>All Rights Reserved. ©2024 TourNest</p>
    </footer>
</body>
</html>
