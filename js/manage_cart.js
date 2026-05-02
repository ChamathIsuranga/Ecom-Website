function manage_cart(pid, type) {
    var qty = $("#qty").val(); // assuming there is a hidden qty=1 input
    $.ajax({
        url: 'manage_cart.php',
        type: 'post',
        data: { pid: pid, qty: qty, type: type },
        success: function(result) {
            if (result === 'not_avaliable') {
                alert('Product quantity not available');
            } else {
                $('.htc__qua').html(result); // update cart icon with new number
            }
        }
    });
}

function wishlist_manage(wishlist_id) {
    if (confirm('Are you sure you want to remove this item from wishlist?')) {
        $.ajax({
            url: 'wishlist_manage.php',
            type: 'post',
            data: { wishlist_id: wishlist_id },
            success: function(result) {
                if (result === 'done') {
                    location.reload(); // reload the page after removal
                } else {
                    alert('Something went wrong');
                }
            }
        });
    }
}
