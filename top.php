<?php
require('connection.inc.php');
require('functions.inc.php');
require('add_to_cart.inc.php');
$wishlist_count = 0;
$cat_res = mysqli_query($con, "select * from categories where status =1 order by categories.id");
$cat_arr = array();
while ($row = mysqli_fetch_assoc($cat_res)) {
    $cat_arr[] = $row;
}

$obj = new add_to_cart();
$totalProduct = $obj->totalProduct();

if (isset($_SESSION['USER_LOGIN'])) {
    $uid = $_SESSION['USER_ID'];
    if (isset($_GET['wishlist_id'])) {
        $wid = get_safe_value($con, $_GET['wishlist_id']);
        mysqli_query($con, "delete from wishlist where id='$wid' and user_id='$uid'");
    }
    $wishlist_count = mysqli_num_rows(mysqli_query($con, "select product.name,product.image,product.price,product.mrp,wishlist.id from product,wishlist where wishlist.product_id=product.id and wishlist.user_id='$uid'"));
}

$script_name = $_SERVER['SCRIPT_NAME'];
$script_name_arr = explode('/', $script_name);
$mypage = $script_name_arr[count($script_name_arr) - 1];

$meta_title = "My Ecom Website";
$meta_desc = "My Ecom Website";
$meta_keyword = "My Ecom Website";
if ($mypage == 'product.php') {
    $product_id = get_safe_value($con, $_GET['id']);
    $product_meta = mysqli_fetch_assoc(mysqli_query($con, "select * from product where id='$product_id'"));
    $meta_title = $product_meta['meta_title'];
    $meta_desc = $product_meta['meta_desc'];
    $meta_keyword = $product_meta['meta_keyword'];
}
if ($mypage == 'contact.php') {
    $meta_title = 'Contact Us';
}
?>

<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo $meta_title ?></title>
    <meta name="description" content="<?php echo $meta_desc ?>">
    <meta name="keywords" content="<?php echo $meta_keyword ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/core.css">
    <link rel="stylesheet" href="css/shortcode/shortcodes.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="js/vendor/modernizr-3.5.0.min.js"></script>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* Header Styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: linear-gradient(90deg, #ffffff 50%, #ffffff 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header a{
            
            color: #000000;
            
            
                    }

        /* Left Section */
        .header__left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            max-height: 40px;
        }

        .menu-icon {
            background: none;
            border: none;
            font-size: 24px;
            color: #000000;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .menu-icon:hover {
            color: #ddd;
        }

        .nav-link {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #ddd;
        }

        /* Right Section */
        .header__right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Search Bar */
        .header__right form {
            display: flex;
            align-items: center;
            border: 1px solid #fff;
            border-radius: 25px;
            overflow: hidden;
            background: #fff;
            transition: box-shadow 0.3s ease;
        }

        .header__right form:hover {
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .header__right input[type="text"] {
            padding: 10px 15px;
            border: none ;
            outline: none;
            font-size: 14px;
            width: 300px;
            background:rgb(255, 255, 255);
            color: #000000;
        }

        .header__right input[type="text"]::placeholder {
            color: #000000;
        }

        .header__right button.icon-magnifier {
            padding: 14px 15px;
            border: none;
            background: #E1C7F2;
            color: #ffffff;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0 25px 25px 0;
            transition: background 0.3s ease;
        }

        .header__right button.icon-magnifier:hover {
            background: #1e3a8a;
        }

        /* User Actions */
        .header__account a {
            color: #000000;
            font-size: 16px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .header__account a:hover {
            color: #ddd;
        }

        .htc__shopping__cart a {
            position: relative;
            color: #fff;
            font-size: 20px;
            text-decoration: none;
            margin-left: 15px;
            transition: color 0.3s ease;
        }

        .htc__shopping__cart a:hover {
            color: #ddd;
        }

        .htc__shopping__cart a span {
            background: #ef4444;
            border-radius: 50%;
            color: #fff;
            font-size: 10px;
            height: 18px;
            line-height: 18px;
            position: absolute;
            right: -8px;
            top: -8px;
            text-align: center;
            width: 18px;
        }

        /* Side Navigation */
        .sidenav {
            height: 100%;
            width: 0;
            position: fixed;
            z-index: 1001;
            top: 0;
            left: 0;
            background:rgb(255, 255, 255);
            overflow-x: hidden;
            padding-top: 60px;
            transition: 0.5s;
        }

        .sidenav a {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 16px;
            color: #000000;
            display: block;
            transition: background 0.3s ease;
        }

        .sidenav a:hover {
            background: #3b82f6;
        }

        .sidenav .closebtn {
            position: absolute;
            top: 10px;
            right: 25px;
            font-size: 36px;
            color: #fff;
        }

        @media screen and (max-height: 450px) {
            .sidenav { padding-top: 15px; }
            .sidenav a { font-size: 14px; }
        }
    </style>
    <script>
        function openNav() {
            document.getElementById("mySidenav").style.width = "250px";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
        }

        document.querySelector('.search-form')?.addEventListener('submit', function(event) {
            event.preventDefault();
            const query = document.querySelector('.search-input').value;
            alert(`Searching for "${query}"`);
        });
    </script>
</head>
<body>
    <div class="wrapper">
        <header id="htc__header" class="htc__header__area header--one">
            <div id="sticky-header-with-topbar" class="mainmenu__wrap sticky__header">
                <div class="container">
                    <div class="row">
                        <div class="menumenu__container clearfix">
                            <div class="header">
                                <!-- Left Section -->
                                <div class="header__left">
                                    <button class="menu-icon" onclick="openNav()">
                                        <i class="fas fa-bars"></i> Categories
                                    </button>
                                    <a href="index.php" class="nav-link">Home</a>
                                </div>

                                <!-- Right Section -->
                                <div class="header__right">
                                    <form action="search.php" method="get" class="search-form">
                                        <input placeholder="Search here..." type="text" name="str" class="search-input">
                                        <button type="submit" class="icon-magnifier"></i></button>
                                    </form>
                                    <div class="header__account">
                                        <?php if(isset($_SESSION['USER_LOGIN'])){
                                            ?>
                                            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                                               <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                                <span class="navbar-toggler-icon"></span>
                                              </button>

                                              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                                <ul class="navbar-nav mr-auto">
                                                  <li class="nav-item dropdown">
                                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                      Hi <?php echo $_SESSION['USER_NAME']?>
                                                    </a>
                                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                                      <a class="dropdown-item" href="my_order.php">Order</a>
                                                      <a class="dropdown-item" href="profile.php">Profile</a>
                                                      <div class="dropdown-divider"></div>
                                                      <a class="dropdown-item" href="logout.php">Logout</a>
                                                    </div>
                                                  </li>
                                                  
                                                </ul>
                                              </div>
                                            </nav>
                                            <?php
                                        }else{
                                            echo '<a href="login.php" class="mr15">Login/Register</a>';
                                        }
                                        ?>
                                    
                                        
                                        
                                    </div>
                                    <div class="htc__shopping__cart">
                                        <?php if (isset($_SESSION['USER_ID'])) { ?>
                                            <a href="wishlist.php"><i class="fas fa-heart"></i></a>
                                            <a href="wishlist.php"><span><?php echo $wishlist_count ?></span></a>
                                        <?php } ?>
                                        <a href="cart.php"><i class="fas fa-shopping-bag"></i></a>
                                        <a href="cart.php"><span><?php echo $totalProduct ?></span></a>
                                    </div>
                                </div>
                            </div>

                            <!-- Side Navigation -->
                            <div id="mySidenav" class="sidenav">
                                <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                                <?php foreach ($cat_arr as $list) { ?>
                                    <a href="categories.php?id=<?php echo $list['id'] ?>"><?php echo $list['categories'] ?></a>
                                    <?php
                                    $cat_id = $list['id'];
                                    $sub_cat_res = mysqli_query($con, "select * from sub_categories where status='1' and categories_id='$cat_id'");
                                    if (mysqli_num_rows($sub_cat_res) > 0) {
                                        while ($sub_cat_rows = mysqli_fetch_assoc($sub_cat_res)) {
                                            echo '<a href="categories.php?id=' . $list['id'] . '&sub_categories=' . $sub_cat_rows['id'] . '" style="padding-left: 30px;">' . $sub_cat_rows['sub_categories'] . '</a>';
                                        }
                                    }
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    </div>
</body>
</html>