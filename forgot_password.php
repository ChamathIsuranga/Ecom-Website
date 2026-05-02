<?php
session_start();
if(isset($_SESSION['reset_user_id'])){
    header('Location: reset_password.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        #forgot_form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 12px 20px;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        #message {
            margin-top: 10px;
            display: block;
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<form id="forgot_form">
    <h2>Forgot Password</h2>
    <input type="text" name="email" id="email" placeholder="Your Email*" required><br>
    <input type="text" name="mobile" id="mobile" placeholder="Your Mobile*" required><br>
    <button type="button" onclick="forgotPassword()">Submit</button>
    <span id="message"></span>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function forgotPassword(){
    $('#message').text('');
    var email = $('#email').val().trim();
    var mobile = $('#mobile').val().trim();

    if(email == '' || mobile == ''){
        $('#message').text('Please enter email and mobile.');
        return;
    }

    $.post('forgot_password_submit.php', {email: email, mobile: mobile}, function(data){
        if(data.trim() == 'success'){
            window.location.href = 'reset_password.php';
        } else {
            $('#message').text(data);
        }
    });
}
</script>

</body>
</html>
