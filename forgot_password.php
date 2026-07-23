<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Neon Admin Panel" />
    <meta name="author" content="Laborator.co" />
    <title>Gym | Change Password</title>
    <link rel="stylesheet" href="./css/style.css"/>
    <link rel="stylesheet" type="text/css" href="./css/entypo.css">
    <style>
        /* ................................................................................................... */
        /* Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
        /* ....................................................................................................... */

        body {
            background-image: url('images/bg_img.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            /* Prevent scrolling */
        }

        .main {
            display: flex;
            flex-direction: column;
        }

        .heading {
            display: flex;
            justify-content: center;
        }

        .heading h1 {
            font-family: "Poppins", sans-serif;
            font-weight: 700;
            font-style: normal;
            color:white;
        }

        .login-form-container {
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 100%;
        }

        .left-panel {
            flex: 1;
            background: rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }

        .logo-container {
            text-align: center;
        }

        .logo {
            max-width: 80%;
            height: auto;
        }

        .right-panel {
            flex: 1;
            background: rgba(0, 0, 0, 0.8);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .welcome-back {
            margin-bottom: 10px;
            color: #333;
            font-size: 1.2em;
            background-color: #fe0024;
            color: #fff;
            padding: 10px 20px;
            border-radius: 25px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .login-text {
            margin-bottom: 20px;
            color: #ffffff;
            font-size: 1em;
        }

        .input-box {
            margin-bottom: 15px;
            width: 100%;
            text-align: left;
        }

        .input-box input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background: #f9f9f9;
            color: #333;
            font-size: 1em;
        }

        .input-box input::placeholder {
            color: #999;
        }

        .button {
            background-color: #fe0024;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            font-size: 1em;
            margin-bottom: 10px;
        }

        .button:hover {
            background-color: #000000;
        }

        .forgot-password {
            margin-top: 10px;
            text-align: center;
            width: 100%;
        }

        .forgot-password a {
            color: #fe0024;
            text-decoration: none;
            font-size: 0.9em;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            font-size: 0.9em;
        }
    </style>
</head>

<body>
    <div class="main">
        <div class="heading">
            <h1>GYM MANAGEMENT SYSTEM</h1>
        </div>
        <div class="login-form-container">
            <div class="left-panel">
                <div class="logo-container">
                    <img src="images/login_logo.jpg" alt="Logo" class="logo">
                </div>
            </div>
            <div class="right-panel">
                <div class="welcome-back">Change Password</div>
                <div class="login-text">Enter your details</div>
                <form action="change_s_pwd.php" method="POST" id="bb">
                    <div class="input-box">
                        <input type="text" name="login_id" placeholder="Your Login ID" required>
                    </div>
                    <div class="input-box">
                        <input type="text" name="login_key" placeholder="Your secret key" required>
                    </div>
                    <div class="input-box">
                        <input type="password" name="pwfield" id="pwfield" placeholder="Your new password" required>
                    </div>
                    <div class="input-box">
                        <input type="password" name="confirmfield" id="confirmfield" placeholder="Confirm Your new password" required>
                    </div>
                    <button type="submit" name="btnLogin" class="button">Change Password</button>
                    <a href="./index.php"><button type="button" class="button">Cancel</button></a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
