<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="2;url=login.php">
    <title>Logging Out...</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: white;
            text-align: center;
        }
        .message-box {
            background: rgba(255, 255, 255, 0.15);
            padding: 40px 50px;
            border-radius: 16px;
            backdrop-filter: blur(6px);
        }
        h2 {
            margin-bottom: 10px;
        }
        p {
            font-size: 15px;
            color: #eee;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h2>Logging you out...</h2>
        <p>You will be redirected to the login page shortly.</p>
    </div>
</body>
</html>
