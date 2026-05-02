<?php 
require('top.php');

// Redirect if user not logged in
if(!isset($_SESSION['USER_LOGIN'])){
	?>
	<script>
	window.location.href='index.php';
	</script>
	<?php
	die();
}

$order_id = get_safe_value($con, $_GET['id']);
$uid = $_SESSION['USER_ID'];

// Fetch coupon details
$coupon_details = mysqli_fetch_assoc(mysqli_query($con, "SELECT coupon_value FROM `order` WHERE id='$order_id' AND user_id='$uid'"));
$coupon_value = isset($coupon_details['coupon_value']) ? (float)$coupon_details['coupon_value'] : 0;

?>
<!-- Breadcrumb Area -->
<div class="ht__bradcaump__area" style="background: rgba(0, 0, 0, 0) url(images/bg/4.jpg) no-repeat scroll center center / cover ;">
	<div class="ht__bradcaump__wrap">
		<div class="container">
			<div class="row">
				<div class="col-xs-12">
					<div class="bradcaump__inner">
						<nav class="bradcaump-inner">
							<a class="breadcrumb-item" href="index.php">Home</a>
							<span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i></span>
							<span class="breadcrumb-item active">Thank You</span>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Order Details Area -->
<div class="wishlist-area ptb--100 bg__white">
	<div class="container">
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="wishlist-content">
					<div class="wishlist-table table-responsive">
						<table>
							<thead>
								<tr>
									<th class="product-thumbnail">Product Name</th>
									<th class="product-thumbnail">Product Image</th>
									<th class="product-name">Qty</th>
									<th class="product-price">Price</th>
									<th class="product-price">Total Price</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$res = mysqli_query($con, "SELECT order_detail.*, product.name, product.image 
									FROM order_detail 
									JOIN product ON order_detail.product_id = product.id 
									JOIN `order` ON order_detail.order_id = `order`.id 
									WHERE order_detail.order_id = '$order_id' AND `order`.user_id = '$uid'");
								
								$total_price = 0;
								while($row = mysqli_fetch_assoc($res)){
									$item_total = $row['qty'] * $row['price'];
									$total_price += $item_total;
								?>
								<tr>
									<td class="product-name"><?php echo $row['name']; ?></td>
									<td class="product-name">
    <img src="<?php echo PRODUCT_IMAGE_SITE_PATH . $row['image']; ?>" class="order-product-img">
</td>

									<td class="product-name"><?php echo $row['qty']; ?></td>
									<td class="product-name"><?php echo $row['price']; ?></td>
									<td class="product-name"><?php echo $item_total; ?></td>
								</tr>
								<?php } ?>
								<?php if($coupon_value > 0){ ?>
								<tr>
									<td colspan="3"></td>
									<td class="product-name"><strong>Coupon Value</strong></td>
									<td class="product-name">- <?php echo $coupon_value; ?></td>
								</tr>
								<?php } ?>
								<tr>
									<td colspan="3"></td>
									<td class="product-name"><strong>Total Price</strong></td>
									<td class="product-name"><strong><?php echo $total_price - $coupon_value; ?></strong></td>
								</tr>
							</tbody>
						</table>
					</div>  
				</div>
			</div>
		</div>
	</div>
</div>

<?php require('footer.php'); ?>  
