<?php require('top.php')?>
<div class="body__overlay"> </div>



        
        <!-- Start Slider Area -->
        <div class="slider__container slider--one bg__cat--3">
         <?php
                                $topItems[] = getTopValuableItems($con);
                                $topItems1[] = getTopValuableItems1($con);
                                $topItems2[] = getTopValuableItems2($con);
                                $topItems3[] = getTopValuableItems3($con);
                                $topItems4[] = getTopValuableItems4($con);
                                
                                   foreach ($topItems as $item) {
                                    foreach ($topItems1 as $item1) {
                                        foreach ($topItems2 as $item2) {
                                            foreach ($topItems3 as $item3) {
                                                foreach ($topItems4 as $item4) {
                                                    
    
                                    
                             ?>
            <div class="slide__container slider__activation__wrap owl-carousel">
                <!-- Start Single Slide -->
                <div class="single__slide animation__style01 slider__fixed--height">
                   

                    <div class="container">
                        <div class="row align-items__center">
                            
                            
                            <div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">
                                <div class="slide">
                                    <div class="">
                                        <h2>Best </h2>
                                        <h1><?php echo $item['name']?></h1>
                                        <div class="cr__btn">
                                            <a href="product.php?id=<?php echo $item['id'] ?>">Shop Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-5 col-xs-12 col-md-5">
                                <div class="slide__thumb">
                                        <a href="product.php?id=<?php echo $item['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$item['image']?>" alt="product images">
                                        </a>                                </div>
                            </div>
                         
                        </div>
                    </div>

                </div>
                <!-- End Single Slide -->
                <!-- Start Single Slide -->

                <div class="single__slide animation__style01 slider__fixed--height">
                   
                    <div class="container">
                        <div class="row align-items__center">
                            <div class="col-md-6 col-sm-7 col-xs-12 col-lg-6">
                                <div class="slide">
                                  
                                    <div class="slider__inner">

                                        <h2>Best </h2>
                                        <h1><?php echo $item1['name']?></h1>
                                        <div class="cr__btn">
                                            <a href="product.php?id=<?php echo $item1['id'] ?>">Shop Now</a>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            <div class="col-lg-6 col-sm-5 col-xs-12 col-md-5">
                                <div class="slide__thumb">
                                            <a href="product.php?id=<?php echo $item1['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$item1['image']?>" alt="product images">
                                        </a>                                 </div>
                            </div>
                        </div>
                    </div>
               
                </div>

                <div class="single__slide animation__style01 slider__fixed--height">
                   
                    <div class="container">
                        <div class="row align-items__center">
                            <div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">
                                <div class="slide">
                                  
                                    <div class="slider__inner">

                                        <h2>Best </h2>
                                        <h1><?php echo $item2['name']?></h1>
                                        <div class="cr__btn">
                                            <a href="product.php?id=<?php echo $item2['id'] ?>">Shop Now</a>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            <div class="col-lg-6 col-sm-5 col-xs-12 col-md-5">
                                <div class="slide__thumb">
                                            <a href="product.php?id=<?php echo $item2['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$item2['image']?>" alt="product images">
                                        </a>                                
                                 </div>
                            </div>
                        </div>
                    </div>
               
                </div>
                <div class="single__slide animation__style01 slider__fixed--height">
                   
                    <div class="container">
                        <div class="row align-items__center">
                            <div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">
                                <div class="slide">
                                  
                                    <div class="slider__inner">

                                        <h2>Best </h2>
                                        <h1><?php echo $item3['name']?></h1>
                                        <div class="cr__btn">
                                            <a href="product.php?id=<?php echo $item3['id'] ?>">Shop Now</a>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            <div class="col-lg-6 col-sm-5 col-xs-12 col-md-5">
                                <div class="slide__thumb">
                                            <a href="product.php?id=<?php echo $item3['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$item3['image']?>" alt="product images">
                                        </a>                                 </div>
                            </div>
                        </div>
                    </div>
               
                </div>
                                <div class="single__slide animation__style01 slider__fixed--height">
                   
                    <div class="container">
                        <div class="row align-items__center">
                            <div class="col-md-7 col-sm-7 col-xs-12 col-lg-6">
                                <div class="slide">
                                  
                                    <div class="slider__inner">

                                        <h2>Best </h2>
                                        <h1><?php echo $item4['name']?></h1>
                                        <div class="cr__btn">
                                            <a href="product.php?id=<?php echo $item4['id'] ?>">Shop Now</a>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            <div class="col-lg-6 col-sm-5 col-xs-12 col-md-5">
                                <div class="slide__thumb">
                                            <a href="product.php?id=<?php echo $item4['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$item4['image']?>" alt="product images">
                                        </a>                                 </div>
                            </div>
                        </div>
                    </div>
               
                </div>
                

                <!-- End Single Slide -->
            </div>
            <?php } }}}}?>
        </div>
        <!-- Start Slider Area -->
        <!-- Start Category Area -->
        <section class="htc__category__area ptb--100">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="section__title--2 text-center">
                            <h2 class="title__line">New Arrivals</h2>
                        </div>
                    </div>
                </div>
                <div class="htc__product__container">
                    <div class="row">
                        <div class="product__list clearfix mt--30">
							<?php
							$get_product=get_product($con,8);
							foreach($get_product as $list){
							?>
                              
                            <!-- Start Single Category -->
                            <div class="col-md-4 col-lg-3 col-sm-4 col-xs-12">
                                <div class="category">
                                    <div class="ht__cat__thumb">
                                        <a href="product.php?id=<?php echo $list['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$list['image']?>" alt="product images">
                                        </a>
                                    </div>
                                    <div class="fr__hover__info">
										<ul class="product__action">
											<li><a href="javascript:void(0)" onclick="wishlist_manage('<?php echo $list['id']?>','add')"><i class="icon-heart icons"></i></a></li>
											<li><a href="javascript:void(0)" onclick="manage_cart('<?php echo $list['id']?>','add')"><i class="icon-handbag icons"></i></a></li>
										</ul>
									</div>
                                    <div class="fr__product__inner">
                                        <h4><a href="product.php?id=<?php echo $list['id']?>"><?php echo $list['name']?></a></h4>
                                        <ul class="fr__pro__prize">
                                            <li class="New__prize"><h5><b>LKR <?php echo $list['price']?></b></h5></li>
                                            <li class="old__prize"><s>LKR <?php echo $list['mrp']?>  </s>  </li>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Category -->
							<?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Category Area -->
        <!-- Start Product Area -->
        <section class="ftr__product__area ptb--100">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="section__title--2 text-center">
                            <h2 class="title__line">Best Seller</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="product__list clearfix mt--30">
							<?php
							$get_product=get_product($con,20,'','','','','yes');
							foreach($get_product as $list){
							?>
                            <!-- Start Single Category -->
                            <div class="col-md-4 col-lg-3 col-sm-4 col-xs-12">
                                <div class="category">
                                    <div class="ht__cat__thumb">
                                        <a href="product.php?id=<?php echo $list['id']?>">
                                            <img src="<?php echo PRODUCT_IMAGE_SITE_PATH.$list['image']?>" alt="product images" class="product-thumb" >
                                        </a>
                                    </div>
                                    <div class="fr__hover__info">
										<ul class="product__action">
											<li><a href="javascript:void(0)" onclick="wishlist_manage('<?php echo $list['id']?>','add')"><i class="icon-heart icons"></i></a></li>
											<li><a href="javascript:void(0)" onclick="manage_cart('<?php echo $list['id']?>','add')"><i class="icon-handbag icons"></i></a></li>

										</ul>
									</div>
                                    <div class="fr__product__inner">
                                        <h4><a href="product.php?id=<?php echo $list['id']?>"><?php echo $list['name']?></a></h4>
                                        <ul class="fr__pro__prize">
                                            <li class="New__prize"><h5><b>LKR <?php echo $list['price']?></b></h5></li>
                                            <li class="old__prize"><s>LKR <?php echo $list['mrp']?>  </s>  </li>
                                            
                                            
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Category -->
							<?php } ?>
                        </div>
                </div>
            </div>
        </section>
        <!-- End Product Area -->
		<input type="hidden" id="qty" value="1"/>
<?php require('footer.php')?>        