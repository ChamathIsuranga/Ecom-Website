<?php
function get_safe_value($con, $str){
    if($str != ''){
        $str = trim($str);
        return mysqli_real_escape_string($con, $str);
    }
    return '';
}

function productSoldQtyByProductId($con, $pid){
    $pid = (int)$pid;
    $sql = "SELECT SUM(order_detail.qty) AS qty 
            FROM order_detail 
            JOIN `order` ON `order`.id = order_detail.order_id 
            WHERE order_detail.product_id = $pid 
              AND `order`.order_status != 4";
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($res);
    return $row['qty'] ?? 0;
}

function isAdmin(){
    if(!isset($_SESSION['ADMIN_LOGIN'])){
        header("Location: login.php");
        exit;
    }

    if(isset($_SESSION['ADMIN_ROLE']) && $_SESSION['ADMIN_ROLE'] == 1){
        header("Location: product.php");
        exit;
    }
}
?>

