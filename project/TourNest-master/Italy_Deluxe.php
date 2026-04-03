<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TourNest</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f7fafc;
            margin: 0;
            padding: 0;
        }
        nav {
            background-color: #1a202c;
            color: white;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 18px;
        }
        nav a:hover {
            color: #a0aec0;
        }
        nav .logo {
            font-size: 24px;
            font-weight: bold;
        }
        nav .logo span {
            color: #03d8fd;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            display: flex;
            justify-content: space-between;
        }
        .card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 48%;
        }
        table {
            width: 100%;
            font-size: 18px;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            text-align: right;
        }
        td.text-right {
            text-align: right;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
        }
        button {
            background-color: #4299e1;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #2b6cb0;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo"  style="font-weight:bold">
            <a href="index.php"><span style="color:white;font-size:25px; ">Tour</span><span style="font-size:25px; ">Nest</span></a>
        </div>
        <ul>
            <a href="index.php#home">Home</a>
            <a href="index.php#gallery">Destination</a>
            <a href="index.php#pack">Packages</a>
            <a href="index.php#blog">Blog</a>
            <a href="index.php#sbus">Subscription</a>
        </ul>
    </nav>
    <div class="container">
        <div class="card">
            <h2 class="text-2xl font-semibold mb-4">Payment Summary</h2>
            <table>
                <tbody>
                    <tr>
                        <th>Payment</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td>Package Amount</td>
                        <td class="text-right">$999</td>
                    </tr>
                    <tr>
                        <td>Room Charges</td>
                        <td class="text-right">$29.93</td>
                    </tr>
                    <tr>
                        <td>Discount</td>
                        <td class="text-right">-</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td class="font-semibold">Grand Total :</td>
                        <td class="text-right font-semibold">$1028.93</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="card">
            <h2 class="text-2xl font-semibold mb-4">Booking Payment</h2>
            <form action="ConfirmBooking.php" method="POST">
                <label for="card_no">Card Number:</label>
                <input type="number" id="card_no" name="card_no">
                
                <label for="cardholdernm">Cardholder Name:</label>
                <input type="text" id="cardholdernm" name="cardholdernm">
                
                <label for="expirydt">Expiry Date:</label>
                <input type="date" id="expirydt" name="expirydt">
                
                <label for="CVV">CVV:</label>
                <input type="number" id="CVV" name="CVV">
                
                <label for="paymethod">Select Payment Method:</label>
                <select id="paymethod" name="paymethod">
                    <option>Credit Card</option>
                    <option>Debit Card</option>
                    <option>UPI Card</option>
                </select>

                <button type="submit" name="s">Pay Now</button>
            </form>
        </div>
    </div>
</body>
</html>
