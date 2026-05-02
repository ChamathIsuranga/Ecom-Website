<?php

require('connection.inc.php');
require('functions.inc.php');

$email = get_safe_value($con, $_POST['email']);
$mobile = get_safe_value($con, $_POST['mobile']);

$res = mysqli_query($con, "SELECT * FROM users WHERE email='$email' AND mobile='$mobile'");
if(mysqli_num_rows($res) == 0){
    echo "Invalid email or mobile number.";
    exit;
}

$row = mysqli_fetch_assoc($res);

// Store user id in session for resetting password
$_SESSION['reset_user_id'] = $row['id'];

// Respond with success so frontend can redirect
echo "success";
?>
