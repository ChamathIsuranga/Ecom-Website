<?php

require('connection.inc.php');
require('functions.inc.php');

if (!isset($_SESSION['reset_user_id'])) {
    header('Location: forgot_password.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = get_safe_value($con, $_POST['new_password']);
    $confirm_password = get_safe_value($con, $_POST['confirm_password']);

    if ($new_password == '' || $new_password !== $confirm_password) {
        $error = "Passwords do not match or are empty.";
    } else {
        
        $plain_password = $new_password;
        $user_id = $_SESSION['reset_user_id'];
        mysqli_query($con, "UPDATE users SET password='$plain_password' WHERE id='$user_id'");

        unset($_SESSION['reset_user_id']);
        $success = "Password reset successful. You can now <a href='login.php'>login</a>.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <style>
        body {
            background-color: #f4f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .reset-box {
            background-color: white;
            padding: 35px 30px;
            width: 360px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .reset-box h2 {
            margin-bottom: 25px;
            font-size: 22px;
            text-align: center;
            color: #333;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #218838;
        }

        .message {
            margin-top: 15px;
            text-align: center;
            font-weight: bold;
        }

        .message.error {
            color: red;
        }

        .message.success {
            color: green;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="reset-box">
    <h2>Reset Your Password</h2>

    <?php if (!empty($error)) { echo "<div class='message error'>$error</div>"; } ?>
    <?php if (!empty($success)) { echo "<div class='message success'>$success</div>"; } ?>

    <?php if (empty($success)) { ?>
    <form method="post">
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Reset Password</button>
    </form>
    <?php } ?>
</div>

</body>
</html>
