<html>
<head>
    <title>Star Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="packThai.css">
    <style>
        .logo a, .logo a:hover, .logo a:focus{
    color: #fff;
    font-size:24px;
    font-family: 'Poppins', sans-serif;
    text-transform: capitalize;
    font-weight: 600;
    margin: 14px 0px 0;
    padding: 10px 0 0 0;
}
.logo a span{
    color: #28d6f5;
    text-transform: capitalize;
}

        body {
            font-family: 'Open Sans', sans-serif;
            background-image: url('assets2/bookings/England.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-100"><header>
    <nav class="flex items-center justify-between p-4 bg-transparent">
        <div class="text-white text-2xl font-bold"><a href="index.php">
            <span>Tour</span><span class="text-blue-400" style="color:#03d8fd">Nest</span></a>
        </div>
        <ul class="flex space-x-8 text-white text-lg">
            <li><a href="index.php#home">Home</a></li>
            <li><a href="index.php#gallery">Destination</a></li>
            <li><a href="index.php#pack">Packages</a></li>
            <li><a href="index.php#spo">Special Offers</a></li>
            <li><a href="index.php#blog">Blog</a></li>
            <li><a href="index.php#sbus">Subscription</a></li>
        </ul>
        <button class="bg-blue-400 text-white px-4 py-2 rounded hover:bg-blue-500" style="background-color:#03d8fd"><a href="index.php#hotel">Book Now</a></button>
    </nav>
    <div class="border-t border-white mt-2"></div>
    </header>
    <main class="container mx-auto mt-10">
        <div class="text-center text-gray-800">
        <h1 class="text-3xl font-semibold" style="color:white">Boooking Details</h1>
        <form action="england_flight_details.php" method="POST">
                <div class="flex justify-center mt-4 space-x-4" style="color:white">
                    <label class="flex items-center" >
                    <input type="radio" name="trip_type" value="rtrip" class="mr-2">
                        <span>ROUND-TRIP</span>
                    </label>
                    <label class="flex items-center">
                    <input type="radio" name="trip_type" value="oneway" class="mr-2">
                        <span>ONE-WAY</span>
                    </label>
                    <label class="flex items-center">
                    <input type="radio" name="trip_type" value="multicity" class="mr-2"> Multi-City 
                        <span>MULTI-CITY</span>
                    </label>
                </div>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg mt-8 mx-auto max-w-4xl" style="background:#fdfdfd1a;">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-black-600" style="color:white">Departure City</label>
                        <input type="text" placeholder="from city, airport, anywhere" class="w-full p-2 border rounded mt-2" name="dcity">
                    </div>
                    <div>
                        <label class="block text-black-600" style="color:white">Arrival City</label>
                        <input type="text" placeholder="to city, airport, anywhere" class="w-full p-2 border rounded mt-2" name="acity">
                    </div>
                    <div>
                        <label class="block text-black-600" style="color:white">Check-in date</label>
                        <input type="date" placeholder="12 of september" class="w-full p-2 border rounded mt-2" name="chkindt">
                    </div>
                    <div>
                        <label class="block text-black-600" style="color:white">Check-out date</label>
                        <input type="date" placeholder="15 of september" class="w-full p-2 border rounded mt-2" name="chkodt">
                    </div>
                    <div class="col-span-2">
                        <div class="flex space-x-4 mt-2">
                        <div class="input1">
                        <label class="block text-black-600" style="color:white">Adults</label>
                            <input type="text"  placeholder="Adults (12+)" class="w-full p-2 border rounded mt-2" name="adult">
                        </div><span style="margin-left:50px">
                        <label class="block text-black-600" style="color:white">Children</label>
                        <div class="input2">
                            <input type="text" placeholder="Children (2-12)" class="w-full p-2 border rounded mt-2" name="child">
                        </div></span><span style="margin-left:50px">
                        <label class="block text-black-600" style="color:white">Infants</label>
                        <div class="input3">
                            <input type="text" placeholder="infants (0-2)" class="w-full p-2 border rounded mt-2" name="infants">
                        </div></span>
                    </div>
                </div>
                <div class="flex justify-center mt-6 space-x-4">
                    <label class="flex items-center text-black-600" style="color:white">
                        <input type="radio" name="class" class="mr-2" name="class" value="eclass">
                        <span>ECONOMY CLASS</span>
                    </label>
                    <label class="flex items-center text-black-600" style="color:white" >
                        <input type="radio" name="class" class="mr-2" name="class" value="bclass">
                        <span>BUSINESS CLASS</span>
                    </label>
                </div>
                <div class="text-center mt-8">
                    <button class="bg-blue-600 text-white px-6 py-3 rounded" style="background-color:#03d8fd" type="submit" name="s">
                    Choose Hotel Room</button>
                </div>
            </div>
        </form>
    </main>
</body>
</html>

