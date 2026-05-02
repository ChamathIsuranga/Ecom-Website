<?php
require('top.php');
?>

<style>
.update-btn {
    display: inline-block;
    background-color: #28a745; /* Green background */
    color: white;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 3px;
    margin-top: 5px;
}
.update-btn:hover {
    background-color: #218838; /* Darker green on hover */
}
</style>

<script>
function manage_cart(pid, type) {
    let qty = type === 'update' ? document.getElementById(pid + 'qty').value : 1;
    
    if (type === 'update' && (qty <= 0 || isNaN(qty))) {
        alert('Quantity must be a positive number');
        return;
    }

    fetch('manage_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `pid=${encodeURIComponent(pid)}&type=${encodeURIComponent(type)}&qty=${encodeURIComponent(qty)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Update total cart items (e.g., in a cart badge)
            let cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.innerText = data.total;
            }
            
            if (type === 'remove') {
                // Remove the row from the table
                let row = document.getElementById(pid + 'row');
                if (row) row.remove();
                // Show empty cart message if no items remain
                if (data.total == 0) {
                    let tbody = document.querySelector('tbody');
                    tbody.innerHTML = '<tr><td colspan="6">Your cart is empty. <a href="<?php echo SITE_PATH ?>">Continue Shopping</a></td></tr>';
                }
            } else if (type === 'update') {
                // Update the total price in the row
                let priceElement = document.querySelector(`#${pid}row .product-price .amount`);
                let price = priceElement ? parseFloat(priceElement.innerText) : 0;
                if (isNaN(price) || price <= 0) {
                    console.error('Invalid price for product ID:', pid);
                    alert('Error: Unable to update price due to invalid price value');
                    return;
                }
                let total = qty * price;
                let subtotalElement = document.querySelector(`#${pid}row .product-subtotal`);
                if (subtotalElement) {
                    subtotalElement.innerText = total.toFixed(2); // Format to 2 decimal places
                } else {
                    console.error('Subtotal element not found for product ID:', pid);
                }
            }
            
            // Show success message
            alert('Cart updated successfully!');
        } else {
            alert('Error updating cart: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the cart.');
    });
}
</script>

<div class="ht__bradcaump__area" style="background: rgba(0, 0, 0, 0) url(images/bg/3.jpg) no-repeat scroll center center / cover ;">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="bradcaump__inner">
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="index.php">Home</a>
                            <span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i></span>
                            <span class="breadcrumb-item active">shopping cart</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Bradcaump area -->
<!-- cart-main-area start -->
<div class="cart-main-area ptb--100 bg__white">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <form action="#">               
                    <div class="table-content table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th class="product-thumbnail">products</th>
                                    <th class="product-name">name of products</th>
                                    <th class="product-price">Price</th>
                                    <th class="product-quantity">Quantity</th>
                                    <th class="product-subtotal">Total</th>
                                    <th class="product-remove">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                                    foreach ($_SESSION['cart'] as $key => $val) {
                                        $productArr = get_product($con, '', '', $key);
                                        $pname = $productArr[0]['name'];
                                        $mrp = $productArr[0]['mrp'];
                                        $price = $productArr[0]['price'];
                                        $image = $productArr[0]['image'];
                                        $qty = $val['qty'];
                                ?>
                                <tr id="<?php echo $key ?>row">
                                    <td class="product-thumbnail"><a href="product.php?id=<?php echo $key ?>"><img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$image ?>" /></a></td>
                                    <td class="product-name"><a href="product.php?id=<?php echo $key ?>"><?php echo $pname ?></a>
                                        <ul class="pro__prize">
                                            <li class="old__prize"><?php echo $mrp ?></li>
                                            <li><?php echo $price ?></li>
                                        </ul>
                                    </td>
                                    <td class="product-price"><span class="amount"><?php echo $price ?></span></td>
                                    <td class="product-quantity">
                                        <input type="number" id="<?php echo $key ?>qty" value="<?php echo $qty ?>" />
                                        <br/><button class="update-btn" onclick="manage_cart('<?php echo $key ?>','update')">Update</button>
                                    </td>
                                    <td class="product-subtotal"><?php echo $qty * $price ?></td>
                                    <td class="product-remove"><a href="javascript:void(0)" onclick="manage_cart('<?php echo $key ?>','remove')"><i class="icon-trash icons"></i></a></td>
                                </tr>
                                <?php 
                                    }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="6">Your cart is empty. <a href="<?php echo SITE_PATH ?>">Continue Shopping</a></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="buttons-cart--inner">
                                <div class="buttons-cart">
                                    <a href="<?php echo SITE_PATH ?>">Continue Shopping</a>
                                </div>
                                <div class="buttons-cart checkout--btn">
                                    <a href="<?php echo SITE_PATH ?>checkout.php">checkout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form> 
            </div>
        </div>
    </div>
</div>

<?php require('footer.php') ?>