<html>
<head>
    <title>Hotel Rooms</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="bg-gray-100">
    <header class="bg-gray-900 text-white">
        <div class="container mx-auto flex justify-between items-center py-4">
            <div class="flex items-center">
            <div class="text-white text-2xl font-bold"><a href="index.php">
            <span>Tour</span><span class="text-blue-400" style="color:#03d8fd">Nest</span></a>
        </div>
                <nav class="ml-10 space-x-4" style="margin-left:670px">
                    <a href="index.php#home" class="hover:text-gray-400">Home</a>
                    <a href="index.php#gallery" class="hover:text-gray-400">Destination</a>
                    <a href="index.php#pack" class="hover:text-gray-400">Packages</a>
                    <a href="index.php#spo" class="hover:text-gray-400">Special Offers</a>
                    <a href="index.php#blog" class="hover:text-gray-400">Blog</a>
                    <a href="index.php#sbus" class="hover:text-gray-400">Subscription</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container mx-auto my-8">
        <h1 class="text-center text-3xl font-semibold mb-8">Hotel Details</h1>

        <div class="bg-white shadow-md rounded-lg mb-8 p-4 flex">
            <img src="https://placehold.co/150x100" alt="Deluxe Room Image" class="w-1/3 rounded-lg">
            <div class="w-2/3 pl-4">
                <h2 class="text-xl font-semibold">Deluxe Room</h2>
                <p>Features: 2 Bed &nbsp;&nbsp; 1 Bath</p>
                <p>Facilities: wifi &nbsp;&nbsp; Television &nbsp;&nbsp; A.C</p>
            </div>
            <div class="w-1/3 text-right">
                <button class="text-white px-4 py-2 rounded mt-2" style="background-color:#03d8fd"><a href="france_Deluxe.php">Book Now</a></button>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg mb-8 p-4 flex">
            <img src="https://placehold.co/150x100" alt="Luxury Room Image" class="w-1/3 rounded-lg">
            <div class="w-2/3 pl-4">
                <h2 class="text-xl font-semibold">Luxury Room</h2>
                <p>Features: 3 Bed &nbsp;&nbsp; 2 Bath</p>
                <p>Facilities: wifi &nbsp;&nbsp; Television &nbsp;&nbsp; A.C</p>
            </div>
            <div class="w-1/3 text-right">
                <button class="text-white px-4 py-2 rounded mt-2" style="background-color:#03d8fd"><a href="france_Luxury.php">Book Now</a></button>
            </div>
        </div>

    </main>

    <footer class="bg-gray-900 text-white text-center py-4">
        <p>All Rights Reserved. ©2024 TourNest</p>
    </footer>
</body>
</html>