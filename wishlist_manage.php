<?php
require('connection.inc.php');
require('functions.inc.php');
require('add_to_cart.inc.php');

header('Content-Type: application/json'); // Set JSON content type

if (!isset($_POST['type'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$type = get_safe_value($con, $_POST['type']);
$uid = isset($_SESSION['USER_ID']) ? $_SESSION['USER_ID'] : null;

if (!$uid) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in to manage your wishlist']);
    $_SESSION['WISHLIST_ID'] = isset($_POST['pid']) ? get_safe_value($con, $_POST['pid']) : '';
    exit;
}

if ($type == 'add' && isset($_POST['pid'])) {
    $pid = get_safe_value($con, $_POST['pid']);
    $check_query = mysqli_query($con, "SELECT * FROM wishlist WHERE user_id='$uid' AND product_id='$pid'");
    if (mysqli_num_rows($check_query) > 0) {
        $total = mysqli_num_rows(mysqli_query($con, "SELECT * FROM wishlist WHERE user_id='$uid'"));
        echo json_encode(['status' => 'success', 'message' => 'Already in wishlist', 'total' => $total]);
    } else {
        wishlist_add($con, $uid, $pid);
        $total = mysqli_num_rows(mysqli_query($con, "SELECT * FROM wishlist WHERE user_id='$uid'"));
        echo json_encode(['status' => 'success', 'message' => 'Added to wishlist', 'total' => $total]);
    }
} elseif ($type == 'remove' && isset($_POST['wid'])) {
    $wid = get_safe_value($con, $_POST['wid']);
    $stmt = mysqli_prepare($con, "DELETE FROM wishlist WHERE id=? AND user_id=?");
    mysqli_stmt_bind_param($stmt, 'ss', $wid, $uid);
    mysqli_stmt_execute($stmt);
    
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $total = mysqli_num_rows(mysqli_query($con, "SELECT * FROM wishlist WHERE user_id='$uid'"));
        echo json_encode(['status' => 'success', 'total' => $total]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to remove item or item not found']);
    }
    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid operation']);
}

exit;
?>