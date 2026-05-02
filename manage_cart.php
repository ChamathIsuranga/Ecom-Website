<?php
require('connection.inc.php');
require('functions.inc.php');
require('add_to_cart.inc.php');

header('Content-Type: application/json'); // Set JSON content type

if (!isset($_POST['pid']) || !isset($_POST['type'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$pid = get_safe_value($con, $_POST['pid']);
$type = get_safe_value($con, $_POST['type']);
$qty = isset($_POST['qty']) ? get_safe_value($con, $_POST['qty']) : 1;

$obj = new add_to_cart();

// Check available quantity for add or update operations
if ($type == 'add' || $type == 'update') {
    $productSoldQtyByProductId = productSoldQtyByProductId($con, $pid);
    $productQty = productQty($con, $pid);
    $pending_qty = $productQty - $productSoldQtyByProductId;

    if ($qty > $pending_qty) {
        echo json_encode(['status' => 'error', 'message' => 'Requested quantity exceeds available stock']);
        exit;
    }
}

// Perform cart operations
if ($type == 'add') {
    $obj->addProduct($pid, $qty);
} elseif ($type == 'remove') {
    $obj->removeProduct($pid);
} elseif ($type == 'update') {
    $obj->updateProduct($pid, $qty);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid operation']);
    exit;
}

// Return success response with total product count
echo json_encode(['status' => 'success', 'total' => $obj->totalProduct()]);
exit;
?>