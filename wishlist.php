<?php 
require('top.php');
if(!isset($_SESSION['USER_LOGIN'])){
	?>
	<script>
	window.location.href='index.php';
	</script>
	<?php
}
$uid=$_SESSION['USER_ID'];

$res=mysqli_query($con,"SELECT product.name, product.image, product.price, product.mrp, product.id AS pid, wishlist.id AS wid FROM product, wishlist WHERE wishlist.product_id=product.id AND wishlist.user_id='$uid'");
?>

<style>
.remove-icon {
    display: inline-block;
    color: #dc3545; /* Red color for trash icon */
    font-size: 18px;
    padding: 5px;
    cursor: pointer;
}
.remove-icon:hover {
    color: #c82333; /* Darker red on hover */
}
.add-to-cart-btn {
    display: inline-block;
    background-color: #28a745; /* Green background */
    color: white;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
    border-radius: 3px;
    text-align: center;
}
.add-to-cart-btn:hover {
    background-color: #218838; /* Darker green on hover */
}
</style>

<script>
function wishlist_manage(wid, type) {
    console.log('Managing wishlist:', wid, type); // Debug: Log action
    fetch('wishlist_manage.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `wid=${encodeURIComponent(wid)}&type=${encodeURIComponent(type)}`
    })
    .then(response => response.json())
    .then(data => {
        console.log('Wishlist response:', data); // Debug: Log response
        if (data.status === 'success') {
            // Update wishlist count (if displayed)
            let wishlistCount = document.getElementById('wishlist-count');
            if (wishlistCount) {
                wishlistCount.innerText = data.total;
            }
            
            if (type === 'remove') {
                // Remove the row from the table
                let row = document.getElementById(wid + 'row');
                if (row) row.remove();
                // Show empty wishlist message if no items remain
                if (data.total == 0) {
                    let tbody = document.querySelector('tbody');
                    tbody.innerHTML = '<tr><td colspan="4">Your wishlist is empty. <a href="<?php echo SITE_PATH ?>">Continue Shopping</a></td></tr>';
                }
            }
            
            alert('Wishlist updated successfully!');
        } else {
            alert('Error updating wishlist: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the wishlist.');
    });
}

function manage_cart(pid, type) {
    console.log('Adding to cart:', pid, type); // Debug
    let qty = document.getElementById('qty').value;
    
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
        console.log('Cart response:', data);
        if (data.status === 'success') {
            let cartCount = document.getElementById('cart-count');
            if (cartCount) cartCount.innerText = data.total;
            alert('Item added to cart!');
        } else {
            alert('Error adding to cart: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Cart error:', error);
        alert('Error adding to cart: ' + error.message);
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
                            <span class="breadcrumb-item active">Wishlist</span>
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
                                    <th class="product-thumbnail">Products</th>
                                    <th class="product-name">Name of Products</th>
                                    <th class="product-name">Remove</th>
                                    <th class="product-name">Add to Cart</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (mysqli_num_rows($res) > 0) {
                                    while ($row = mysqli_fetch_assoc($res)) {
                                ?>
                                <tr id="<?php echo $row['wid'] ?>row">
                                    <td class="product-thumbnail"><a href="product.php?id=<?php echo $row['pid'] ?>"><img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$row['image'] ?>" /></a></td>
                                    <td class="product-name"><a href="product.php?id=<?php echo $row['pid'] ?>"><?php echo $row['name'] ?></a>
                                        <ul class="pro__prize">
                                            <li class="old__prize"><h5><b><?php echo $row['mrp'] ?></b></h5></li>
                                            <li><s><?php echo $row['price'] ?></s> </li>

                                        </ul>
                                    </td>
                                    <td class="product-remove">
                                        <a href="javascript:void(0)" onclick="wishlist_manage('<?php echo $row['pid'] ?>','remove')" class="remove-icon">
                                            <i class="icon-trash icons"></i>
                                        </a>
                                    </td>
                                    <td class="product-add-to-cart">
                                        <button class="add-to-cart-btn" onclick="manage_cart('<?php echo $row['pid'] ?>','add')">Add to Cart</button>
                                    </td>
                                </tr>
                                <?php 
                                    }
                                } else {
                                ?>
                                <tr>
                                    <td colspan="4">Your wishlist is empty. <a href="<?php echo SITE_PATH ?>">Continue Shopping</a></td>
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
                                    <a href="<?php echo SITE_PATH ?>checkout.php">Checkout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form> 
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="qty" value="1"/>						
<?php require('footer.php')?>