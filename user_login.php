<?php
include './include/db_conn.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("location: user_portal.php");
    exit();
}

$error_msg = "";

if (isset($_POST['btnLoginUser'])) {
    $login_input = trim($_POST['login_input']);
    $login_input = mysqli_real_escape_string($con, $login_input);
    
    if (empty($login_input)) {
        $error_msg = "Please enter your User ID or Email Address";
    } else {
        // Query user in the database
        $sql = "SELECT * FROM users WHERE userid='$login_input' OR email='$login_input'";
        $result = mysqli_query($con, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['user_id'] = $row['userid'];
            $_SESSION['user_name'] = $row['username'];
            $_SESSION['user_email'] = $row['email'];
            header("location: user_portal.php");
            exit();
        } else {
            $error_msg = "Invalid User ID or Email. Please check and try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Member Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #090e11 0%, #060a0c 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative Background Elements */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(150px);
            z-index: 0;
            opacity: 0.12;
        }

        body::before {
            background: #25c2b4;
            top: 20%;
            left: 10%;
        }

        body::after {
            background: #007bff;
            bottom: 20%;
            right: 10%;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            z-index: 10;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header .logo {
            font-weight: 700;
            font-size: 1.8rem;
            color: #fff;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .header .logo span {
            color: #25c2b4;
        }

        .header p {
            color: #a0aec0;
            font-size: 0.9rem;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            color: #cbd5e0;
            font-size: 0.85rem;
            margin-bottom: 8px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: #fff;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #25c2b4;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(37, 194, 180, 0.15);
        }

        .form-group input::placeholder {
            color: #718096;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #25c2b4 0%, #1ea397 100%);
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 194, 180, 0.3);
            margin-top: 10px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 194, 180, 0.4);
        }

        .error-message {
            color: #ff4757;
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.2);
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .back-link {
            text-align: center;
            margin-top: 25px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .back-link a {
            color: #a0aec0;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s;
        }

        .back-link a:hover {
            color: #25c2b4;
        }

        .demo-credentials {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px dashed rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            text-align: left;
            font-size: 0.8rem;
            color: #cbd5e0;
        }

        .demo-credentials strong {
            color: #25c2b4;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="header">
            <div class="logo">FITNESS<span>CLUB</span></div>
            <p>Member Portal Access</p>
        </div>
        
        <?php if (!empty($error_msg)): ?>
            <div class="error-message">
                <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="user_login.php" method="POST">
            <div class="form-group">
                <label for="login_input">User ID or Email</label>
                <input type="text" name="login_input" id="login_input" placeholder="Enter your ID or Email" required>
            </div>
            
            <button type="submit" name="btnLoginUser" class="login-btn">Enter Portal</button>
        </form>

        <div class="demo-credentials">
            <strong>Demo Member Credentials</strong>:
            <br>Email: <code>bruno@gmail.com</code> or 
            <br>User ID: <code>1618560538</code>
        </div>

        <div class="back-link">
            <a href="index.php">← Back to Homepage</a>
            <a href="admin_login.php" style="font-size: 0.8rem;">Are you an Admin? Login here</a>
        </div>
    </div>
</body>
</html>
