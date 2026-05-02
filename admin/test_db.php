<?php
session_start();

$con = mysqli_connect("localhost", "root", "", "ecom");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Database connected successfully!";
}

define('SERVER_PATH', $_SERVER['DOCUMENT_ROOT'].'/php/ecom/');
define('SITE_PATH', 'http://127.0.0.1/php/ecom/');

define('PRODUCT_IMAGE_SERVER_PATH', SERVER_PATH.'media/product/');
define('PRODUCT_IMAGE_SITE_PATH', SITE_PATH.'media/product/');
?>
