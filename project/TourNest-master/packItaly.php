<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TourNest</title>
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-image: url('assets2/bookings/italy.jpg');
            background-size: cover;
            background-position: center;
            background-color: #f4f4f4;
        }

        header {
            background-color: transparent;
            padding: 20px;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo a {
            text-decoration: none;
            color: #fff;
            font-size: 24px;
            font-family: 'Poppins', sans-serif;
            text-transform: capitalize;
            font-weight: 600;
        }

        .logo a span {
            color: #28d6f5;
        }

        ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        ul li {
            display: inline;
        }

        ul li a {
            text-decoration: none;
            color: #fff;
            font-size: 18px;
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
            background-color: #009bcf;
        }

        .border-t {
            border-top: 1px solid #fff;
            margin-top: 10px;
        }

        main {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }

        h1 {
            color: white;
            font-size: 36px;
            text-align: center;
            font-weight: 600;
        }

        form {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: white;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="date"] {
            width: 70%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        .flex {
            display: flex;
            gap: 20px;
        }

        .flex input[type="radio"] {
            margin-right: 10px;
        }

        .flex label {
            color: white;
        }

        .flex-row {
            display: flex;
            gap: 20px;
        }

        .flex-row div {
            flex: 1;
        }

        .text-center {
            text-align: center;
        }

        .space-x-4 {
            display: flex;
            justify-content: center;
            gap: 40px;
        }

        .submit-button {
            background-color: #03d8fd;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .submit-button:hover {
            background-color: #009bcf;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.php"><span style="color:white">Tour</span><span>Nest</span></a>
            </div>
            <ul>
                <li><a href="index.php#home">Home</a></li>
                <li><a href="index.php#gallery">Destination</a></li>
                <li><a href="index.php#pack">Packages</a></li>
                <li><a href="index.php#blog">Blog</a></li>
                <li><a href="index.php#sbus">Subscription</a></li>
            </ul>
            <button><a href="index.php#hotel" style="text-decoration: none; color: white;">Book Now</a></button>
        </nav>
        <div class="border-t"></div>
    </header>

    <main>
        <h1>Booking Details</h1>
        <form action="Italy_flight_details.php" method="POST">
            <div class="form-group">
                <label>Trip Type</label>
                <div class="flex">
                    <label><input type="radio" name="trip_type" value="rtrip"> ROUND-TRIP</label>
                    <label><input type="radio" name="trip_type" value="oneway"> ONE-WAY</label>
                    <label><input type="radio" name="trip_type" value="multicity"> MULTI-CITY</label>
                </div>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username">
            </div>

            <div class="form-group flex-row">
                <div>
                    <label>Departure City</label>
                    <input type="text" name="dcity" placeholder="From city, airport, anywhere">
                </div>
                <div>
                    <label>Arrival City</label>
                    <input type="text" name="acity" placeholder="To city, airport, anywhere">
                </div>
            </div>

            <div class="form-group flex-row">
                <div>
                    <label>Check-in Date</label>
                    <input type="date" name="chkindt">
                </div>
                <div>
                    <label>Check-out Date</label>
                    <input type="date" name="chkodt">
                </div>
            </div>

            <div class="form-group flex-row">
                <div>
                    <label>Adults</label>
                    <input type="text" name="adult" placeholder="Adults (12+)">
                </div>
                <div>
                    <label>Children</label>
                    <input type="text" name="child" placeholder="Children (2-12)">
                </div>
                <div>
                    <label>Infants</label>
                    <input type="text" name="infants" placeholder="Infants (0-2)">
                </div>
            </div>

            <div class="form-group">
                <label>Class</label>
                <div class="flex">
                    <label><input type="radio" name="class" value="eclass"> ECONOMY CLASS</label>
                    <label><input type="radio" name="class" value="bclass"> BUSINESS CLASS</label>
                </div>
            </div>

            <div class="text-center">
                <button type="submit" name="s" class="submit-button">Choose Hotel Room</button>
            </div>
        </form>
    </main>
</body>
</html>
