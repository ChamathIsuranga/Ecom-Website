<?php
require('config.php'); // Include database connection
$merchant_secret = "MzkwNzQxMjM5MDI0MDMyNjQ5MDgyMDgwMzg2MTIxNDg4NzkxMTA3";
$merchant_id = $_POST['merchant_id'];
$order_id = $_POST['order_id'];
$payhere_amount = $_POST['payhere_amount'];
$payhere_currency = $_POST['payhere_currency'];
$status_code = $_POST['status_code'];
$md5sig = $_POST['md5sig'];
$payment_id = $_POST['payment_id'] ?? '';

$local_hash = strtoupper(
    md5(
        $merchant_id .
        $order_id .
        number_format($payhere_amount, 2, '.', '') .
        $payhere_currency .
        $status_code .
        strtoupper(md5($merchant_secret))
    )
);

$payment_status = $status_code == '2' ? 'success' : ($status_code == '0' ? 'pending' : 'failed');
if ($local_hash === $md5sig) {
    mysqli_query($con, "UPDATE `order` SET payment_status='$payment_status', mihpayid='$payment_id' WHERE txnid='$order_id'");
}
?>