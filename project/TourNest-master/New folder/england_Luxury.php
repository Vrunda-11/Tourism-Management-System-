<html>
<head>
    <title>Payment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <nav class="bg-gray-900 text-white p-4 flex justify-between items-center">
        <div class="flex items-center">
        <div class="text-white text-2xl font-bold"><a href="index.php">
            <span>Tour</span><span class="text-blue-400" style="color:#03d8fd">Nest</span></a>
        </div>
            <ul class="flex space-x-5" style="margin-left:800px">
                    <a href="index.php#home" class="hover:text-gray-400">Home</a>
                    <a href="index.php#gallery" class="hover:text-gray-400">Destination</a>
                    <a href="index.php#pack" class="hover:text-gray-400">Packages</a>
                    <a href="index.php#spo" class="hover:text-gray-400">Special Offers</a>
                    <a href="index.php#blog" class="hover:text-gray-400">Blog</a>
                    <a href="index.php#sbus" class="hover:text-gray-400">Subscription</a>
            </ul>
        </div>
    </nav>
    <div class="container mx-auto mt-10 flex justify-center space-x-10">
        <div class="bg-white p-6 rounded-lg shadow-lg w-1/2">
            <h2 class="text-2xl font-semibold mb-4"></h2>
            <form action="LuxuryDB.php" method="POST">
                <table class="w-full" style="font-size:25px">      
                    <tbody>                       
                        <tr>
                            <th class="text-left">Payment</th>
                            <th class="text-right">Total</th>
                        </tr>
                        <tr>
                        <td class="py-2">Package Amount</td>
                        <td class="py-2 text-right" name="packamt">$1499</td>
                        </tr>
                        <tr>
                        <td class="py-2">Room Charges</td>
                        <td class="py-2 text-right" name="rcharge">$41.93</td>
                        </tr>
                        <tr>
                            <td class="py-2" name="disc">Discount</td>
                            <td class="py-2 text-right">-</td>
                        </tr>
                        
                    </tbody>
                    <tfoot>
                        <tr>
                        <td class="py-2 font-semibold">Grand Total :</td>
                        <td class="py-2 text-right font-semibold" name="tot">$1540.93</td>
                        </tr>
                        <tr><td><div style="margin-top:50px;">
                            <label class="block text-black-600" style="font-size:25px">Email Address</label>
                            <input type="text" placeholder="Email Address" class="w-full p-2 border rounded mt-2" style="width:500px" name="email">
                            </div></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg w-1/2">
                <h2 class="text-2xl font-semibold mb-4">Booking Payment</h2>
                
                    <div class="mb-4">
                        <label class="block text-gray-700">Card Number:</label>
                        <input type="number" class="w-full p-2 border border-gray-300 rounded" name="card_no" >
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Cardholder Name:</label>
                        <input type="text" class="w-full p-2 border border-gray-300 rounded" name="cardholdernm">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Expiry Date:</label>
                        <input type="date" class="w-full p-2 border border-gray-300 rounded" name="expirydt">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">CVV:</label>
                        <input type="number" class="w-full p-2 border border-gray-300 rounded" name="CVV">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Select Payment Method:</label>
                        <select class="w-full p-2 border border-gray-300 rounded" name="paymethod">
                            <option>Credit Card</option>
                            <option>Debit Card</option>
                            <option>UPI Card</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded" name="s">Pay Now</button>
            </form>
        </div>
    </div>
</body>
</html>