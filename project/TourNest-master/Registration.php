<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TourNest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        /* Custom CSS */
        body {
            background-color: #f7fafc;
            font-family: 'Nunito', sans-serif;
        }

        .bgimg img {
            opacity: 0.85;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: auto;
        }

        .content {
            margin-left: 50px;
            font-size: 50px;
            margin-top: 150px;
            position: absolute;
            padding: 30px;
            border-radius: 5px;
            text-align: center;
            max-width: 400px;
            font-family: 'Poppins', sans-serif;
            
        }

        main {
            margin-Top:100px;
            position: absolute;
            margin-left: 800px;
            width: 40%;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }

        h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        form {
            margin-top: 20px;
        }

        form input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form button {
            background-color: #03d8fd;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        form button:hover {
            background-color: #028fb8;
        }
    </style>
</head>
<body>
    <div class="bgimg"><img src="assets2/Login/background.jpg"></div>

    <div class="content">
        <h1 style="font-size: 60px;">Join TourNest</h1>
        <p style="font-size: 25px;">We Wander for Distraction,<br>But We Travel for Fulfilment.<br><br>
        Join TourNest for the Great experience.</p>
    </div>

    <!-- Main Content -->
    <main>
        <h1>Log-In</h1>
        <form action="RegistrationDB.php" method="post">
            <div>
                <label for="name">Name:</label><br>
                <input type="text" id="name" name="name"><br>
            </div>
            <div>
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email"><br>
            </div>
            <div>
                <label for="Phone_no">Phone No.:</label><br>
                <input type="number" id="Phone_no" name="Phone_no"><br>
            </div>
            <div>
                <label for="pwd">Password:</label><br>
                <input type="password" id="pwd" name="pwd"><br>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <button type="submit" name="s">Sign-In</button>
            </div>
        </form>
    </main>
</body>
</html>
