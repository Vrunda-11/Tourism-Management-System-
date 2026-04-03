<html>
<head>
    <title>TourNest</title>
    <style>
        body {
            background-color: #f7fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family:Lucida Sans Unicode;
        }
        .container {
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 32px;
            width: 400px;
        }
        .header {
            background-color: #2d3748;
            color: white;
            text-align: center;
            padding: 12px 0;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
        .header h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }
        form {
            margin-top: 16px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            font-size: 1rem;
            outline: none;
            box-sizing: border-box;
        }
        .form-group input:focus {
            border-color: #3182ce;
            box-shadow: 0 0 0 2px rgba(49, 130, 206, 0.5);
        }
        .button-container {
            text-align: center;
        }
        .button-container button {
            background-color: #3182ce;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        .button-container button:hover {
            background-color: #2f855a;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>ADMIN LOGIN PANEL</h2>
        </div>
        <form action="Admin_LoginDB.php" method="POST">
            <div class="form-group">
                <input type="text" name="name" placeholder="UserName" />
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" />
            </div>
            <div class="button-container">
                <button type="submit" name="s">LOGIN</button>
            </div>
        </form>
    </div>
</body>
</html>
