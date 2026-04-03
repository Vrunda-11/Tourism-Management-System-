<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leafy Delights signin</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap");

        body {
            margin: 0;
            background: linear-gradient(to bottom, #95c9d5 100%, #000000e3);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .signin-container {
            background-color: #111;
            padding: 70px;
            border-radius: 10px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.5);
            width: 350px;
            text-align: center;
        }

        .signin-form h2 {
            color: white;
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            display: block;
            color: white;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .input-group input[type="text"],
        .input-group input[type="email"],
        .input-group input[type="password"] {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #444;
            background-color: #222;
            color: white;
            font-size: 14px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 34px;
            height: 20px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 2px;
            bottom: 2px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #95c9d5;
        }

        input:checked+.slider:before {
            transform: translateX(14px);
        }

        .toggle-label {
            color: white;
            font-size: 14px;
            margin-top: -23px;
            margin-left: 50px;
            vertical-align: middle;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #95c9d5;
            border: none;
            border-radius: 5px;
            color: black;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #699da8;
        }
    </style>
</head>

<body>
    <div class="signin-container">
    <form action="signinDB.php" method="post" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
           <div style="color:white ; margin-top:-50px"> <h1>Sign In</h1>
            <h4 style="margin-top:-20px">You Need to Sign-in First</h4></div>
                <div>
                    Name :<br>
                    <input type="text" placeholder="Enter Name" name="name" style="padding:10px; width: 320px; border-radius:5px">
                </div><br>
                <div>
                    Email :<br>
                    <input type="email" placeholder="Enter Email" name="email" style="padding:10px;width: 320px; border-radius:5px">
                </div><br>	
                <div>
                    Phone No. :
                    <input type="number" placeholder="Enter Phone Number" name="Phone_no" style="padding:10px;width: 320px; border-radius:5px">
                </div><br>
                <div>
                    Password :
                    <input type="password" placeholder="Enter Password" name="pwd" style="padding:10px;width: 320px; border-radius:5px">
                </div>
            </div>
            <div class="text-center mt-8">
                    <button style="background-color:#03d8fd; margin-top:50px; margin-left:-0px" type="submit" name="s">
                    Sign-In</button>
                </div>
        </form>
    </div>
    <!-- <script src="signin_script.js"></script> -->
</body>

</html>