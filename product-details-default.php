<!DOCTYPE html>
<html lang="zxx">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>HONO - Multi Purpose HTML Template</title>

    <!-- ::::::::::::::Favicon icon::::::::::::::-->
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/png">

    <link rel="stylesheet" href="assets/css/vendor/vendor.min.css">
   
    <link rel="stylesheet" href="assets/css/style.min.css">

</head>

<body>
    <?php
    if (isset($_GET['idsp'])) {
        $id = $_GET['idsp'];
    }
    ?>
    <?php
    //error_reporting(0);
    //ini_set('display_errors', 0);
    
    $conn = mysqli_connect("localhost", "root", "", "banhang1");
    $sql = ("SELECT * from sanpham where idsp = $id");
    $kq = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($kq);


    ?>

    <?php include 'view/header.php'; ?>
    <!-- Offcanvas Overlay -->
    <div class="offcanvas-overlay"></div>

    <!-- ...:::: Start Breadcrumb Section:::... -->
    <div class="breadcrumb-section breadcrumb-bg-color--golden">
        <div class="breadcrumb-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="breadcrumb-title">Product Details - Default</h3>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- ...:::: End Breadcrumb Section:::... -->

    <!-- Start Product Details Section -->
    <div class="product-details-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6">
                    <div class="product-details-gallery-area" data-aos="fade-up" data-aos-delay="0">
                        <!-- Start Large Image -->
                        <div class="product-large-image product-large-image-horaizontal swiper-container">
                            <div class="swiper-wrapper">
                                <div class="product-image-large-image swiper-slide zoom-image-hover img-responsive">
                                    <img src="uploads/<?php echo $row['image1'] ?>" alt="">
                                </div>
                                <?php
                                $sql = ("SELECT * from image_library where product_id = $id");
                                $kq = mysqli_query($conn, $sql);
                                ?>
                                <?php while ($row1 = mysqli_fetch_array($kq)) { ?>
                                    <div class="product-image-large-image swiper-slide zoom-image-hover img-responsive">
                                        <img class="img-fluid" src="uploads/<?= $row1['image2'] ?>" alt="">
                                    </div>
                                <?php } ?>

                            </div>
                        </div>
                        <!-- End Large Image -->
                        <!-- Start Thumbnail Image -->
                        <?php
                        $sql = ("SELECT * from image_library where product_id = $id");
                        $kq = mysqli_query($conn, $sql);
                        ?>
                        <div
                            class="product-image-thumb product-image-thumb-horizontal swiper-container pos-relative mt-5">
                            <div class="swiper-wrapper">
                                <?php while ($row1 = mysqli_fetch_array($kq)) { ?>
                                    <div class="product-image-thumb-single swiper-slide">
                                        <img class="img-fluid" src="uploads/<?= $row1['image2'] ?>" alt="">
                                    </div>
                                <?php } ?>
                            </div>

                            <!-- Add Arrows -->
                            <div class="gallery-thumb-arrow swiper-button-next"></div>
                            <div class="gallery-thumb-arrow swiper-button-prev"></div>
                        </div>
                        <!-- End Thumbnail Image -->
                    </div>
                </div>

                <div class="col-xl-7 col-lg-6">
                    <div class="product-details-content-area product-details--golden" data-aos="fade-up"
                        data-aos-delay="200">
                        <!-- Start  Product Details Text Area-->
                        <div class="product-details-text">
                            <h4 class="title">
                                <?= $row['tensanpham'] ?>
                            </h4>
                            <div class="d-flex align-items-center">
                                <ul class="review-star">
                                    <li class="fill"><i class="ion-android-star"></i></li>
                                    <li class="fill"><i class="ion-android-star"></i></li>
                                    <li class="fill"><i class="ion-android-star"></i></li>
                                    <li class="fill"><i class="ion-android-star"></i></li>
                                    <li class="empty"><i class="ion-android-star"></i></li>
                                </ul>
                                <a href="#" class="customer-review ml-2">(customer review )</a>
                            </div>
                            <div class="price">
                                <?= number_format($row['gia'], 0, ",", ".") ?> VND
                            </div>
                            <p>
                                <?= $row['content'] ?>
                            </p>
                        </div> <!-- End  Product Details Text Area-->
                        <!-- Start Product Variable Area -->
                        <div class="product-details-variable">
                            <h4 class="title">Available Options</h4>
                            <!-- Product Variable Single Item -->
                            <div class="variable-single-item">
                                <div class="product-stock"> <span class="product-stock-in"><i
                                            class="ion-checkmark-circled"></i></span>Số Lượng : <?= $row['soluong'] ?> </div>
                            </div>
                            <!-- Product Variable Single Item -->
                            <div class="d-flex align-items-center ">
                                <div class="variable-single-item ">
                                </div>
                                <?php if ($isAdmin != 1): ?>
                                <div class="product-add-to-cart-btn">
                                    <a href="#" class="btn btn-block btn-lg btn-black-default-hover"
                                        data-bs-toggle="modal" data-bs-target="#modalAddcart">+ Add To Cart</a>
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- Start  Product Details Catagories Area-->
                            <div class="product-details-catagory mb-2">
                                <span class="title">CATEGORIES:</span>
                                <ul>
                                    <li><a href="shop-grid-sidebar-left.php">Phụ tùng cao cấp</a></li>
                                    <li><a href="shop-grid-sidebar-left.php">Ghế đa chức năng</a></li>
                                    <li><a href="shop-grid-sidebar-left.php">Bền bỉ</a></li>
                                </ul>
                            </div> <!-- End  Product Details Catagories Area-->
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- End Product Details Section -->

        <!-- Start Product Content Tab Section -->
        <div class="product-details-content-tab-section section-top-gap-100">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="product-details-content-tab-wrapper" data-aos="fade-up" data-aos-delay="0">

                            <!-- Start Product Details Tab Button -->
                            <ul class="nav tablist product-details-content-tab-btn d-flex justify-content-center">
                                <li><a class="nav-link active" data-bs-toggle="tab" href="#description">
                                        Description
                                    </a></li>

                                <li><a class="nav-link" data-bs-toggle="tab" href="#review">
                                        Reviews
                                    </a></li>
                            </ul> <!-- End Product Details Tab Button -->

                            <!-- Start Product Details Tab Content -->
                            <div class="product-details-content-tab">
                                <div class="tab-content">
                                    <!-- Start Product Details Tab Content Singel -->
                                    <div class="tab-pane active show" id="description">
                                        <div class="single-tab-content-item">
                                            <p>
                                                <?= $row['content'] ?>
                                            </p>
                                        </div>
                                    </div> <!-- End Product Details Tab Content Singel -->

                                    <?php

                                    $sql = "SELECT * FROM binhluan WHERE idsp = $id ORDER BY id DESC";
                                    $kq1 = mysqli_query($conn, $sql);
                                    ?>
                                    <!-- Start Product Details Tab Content Singel -->
                                    <div class="tab-pane" id="review">
                                        <div class="single-tab-content-item">
                                            <!-- Start - Review Comment -->
                                            <?php while ($row = mysqli_fetch_array($kq1)) { ?>
                                                <ul class="comment">
                                                    <!-- Start - Review Comment list-->
                                                    <li class="comment-list">
                                                        <div class="comment-wrapper">
                                                            <div class="comment-img">
                                                                <img src="assets/images/user/image-3.png" alt="">
                                                            </div>
                                                            <div class="comment-content">
                                                                <div class="comment-content-top">
                                                                    <div class="comment-content-left">
                                                                        <h6 class="comment-name">
                                                                            <?= $row['name'] ?>
                                                                        </h6>
                                                                        <ul class="review-star">
                                                                            <li class="fill"><i
                                                                                    class="ion-android-star"></i>
                                                                            </li>
                                                                            <li class="fill"><i
                                                                                    class="ion-android-star"></i>
                                                                            </li>
                                                                            <li class="fill"><i
                                                                                    class="ion-android-star"></i>
                                                                            </li>
                                                                            <li class="fill"><i
                                                                                    class="ion-android-star"></i>
                                                                            </li>
                                                                            <li class="empty"><i
                                                                                    class="ion-android-star"></i>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                    <div class="comment-content-right">
                                                                        <a href="#"><i class="fa fa-reply"></i>Reply</a>
                                                                    </div>
                                                                </div>

                                                                <div class="para-content">
                                                                    <p>
                                                                        <?= $row['noidung'] ?>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </li> <!-- End - Review Comment list-->
                                                </ul> <!-- End - Review Comment -->
                                            <?php } ?>
                                            <div class="review-form">
                                                <div class="review-form-text-top">
                                                    <h5>ADD A REVIEW</h5>
                                                </div>
                                                <?php if (isset($_SESSION['user']) && ($isAdmin != 1)) { ?>
                                                <form action="them_binhluan.php?id=<?= $id ?>" method="post">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="default-form-box">
                                                                <label for="comment-name">Your name
                                                                    <span>*</span></label>
                                                                <input id="comment-name" type="text"
                                                                    placeholder="Enter your name" name="name" required
                                                                    value="<?php echo isset($_SESSION['user']) ? $_SESSION['user']['fullname'] : ''; ?>" readonly>
                                                            </div>

                                                        </div>
                                                        <div class="col-12">
                                                            <div class="default-form-box">
                                                                <label for="comment-review-text">Your review
                                                                    <span>*</span></label>
                                                                <textarea id="comment-review-text"
                                                                    placeholder="Write a review" name="noidung"
                                                                    required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <button class="btn btn-md btn-black-default-hover"
                                                                type="submit" name="guibinhluan">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div> <!-- End Product Details Tab Content Singel -->

                                </div>
                            </div> <!-- End Product Details Tab Content -->

                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- End Product Content Tab Section -->

        <!-- Start Product Default Slider Section -->
        <div class="product-default-slider-section section-top-gap-100 section-fluid">
            <!-- Start Section Content Text Area -->
            <div class="section-title-wrapper" data-aos="fade-up" data-aos-delay="0">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="section-content-gap">
                                <div class="secton-content">
                                    <h3 class="section-title">RELATED PRODUCTS</h3>
                                    <p>Browse the collection of our related products.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Start Section Content Text Area -->
            <div class="product-wrapper" data-aos="fade-up" data-aos-delay="0">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="product-slider-default-1row default-slider-nav-arrow">
                                <!-- Slider main container -->
                                <div class="swiper-container product-default-slider-4grid-1row">
                                    <!-- Additional required wrapper -->
                                    <div class="swiper-wrapper">
                                        <!-- End Product Default Single Item -->
                                        <!-- Start Product Default Single Item -->
                                        <?php
                                        $conn = mysqli_connect("localhost", "root", "", "banhang1");
                                        $sql1 = "SELECT * FROM sanpham ORDER BY idsp DESC LIMIT 10";
                                        $kq1 = mysqli_query($conn, $sql1);
                                        ?>
                                        <?php while ($row = mysqli_fetch_array($kq1)) { ?>
                                            <div class="product-default-single-item product-color--golden swiper-slide">
                                                <div class="image-box">
                                                    <a href="product-details-default.php?idsp=<?= $row['idsp'] ?>"
                                                        class="image-link">
                                                        <img src="uploads/<?php echo $row['image1']; ?>" alt="">
                                                        <img src="uploads/<?php echo $row['image1']; ?>" alt="">
                                                    </a>
                                                    <div class="action-link">
                                                        <div class="action-link-left">
                                                            <a href="product-details-default.php?idsp=<?= $row['idsp'] ?>">Add
                                                                to Cart</a>
                                                        </div>
                                                        <div class="action-link-right">
                                                            <a href="product-details-default.php?idsp=<?= $row['idsp'] ?>"><i
                                                                    class="icon-magnifier"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <div class="content-left">
                                                        <h6 class="title"><a
                                                                href="product-details-default.php?idsp=<?= $row['idsp'] ?>">
                                                                <?= $row['tensanpham'] ?>
                                                            </a></h6>
                                                        <ul class="review-star">
                                                            <li class="fill"><i class="ion-android-star"></i></li>
                                                            <li class="fill"><i class="ion-android-star"></i></li>
                                                            <li class="fill"><i class="ion-android-star"></i></li>
                                                            <li class="fill"><i class="ion-android-star"></i></li>
                                                            <li class="empty"><i class="ion-android-star"></i></li>
                                                        </ul>
                                                    </div>
                                                    <div class="content-right">
                                                        <span class="price">
                                                            <?= number_format($row['gia'], 0, ",", ".") ?> VND
                                                        </span>
                                                    </div>

                                                </div>
                                            </div>
                                        <?php } ?>
                                        <!-- End Product Default Single Item -->
                                    </div>
                                </div>
                                <!-- If we need navigation buttons -->
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Product Default Slider Section -->

        <?php include 'view/footer.php'; ?>

        <!-- material-scrolltop button -->
        <button class="material-scrolltop" type="button"></button>

        <?php
        $conn = mysqli_connect("localhost", "root", "", "banhang1");
        $sql = ("SELECT * from sanpham where idsp = $id");
        $kq = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($kq);
        ?>

        <!-- Start Modal Add cart -->
        <div class="modal fade" id="modalAddcart" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col text-right">
                                    <button type="button" class="close modal-close" data-bs-dismiss="modal"
                                        aria-label="Close">
                                        <span aria-hidden="true"> <i class="fa fa-times"></i></span>
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="modal-add-cart-product-img">
                                                <img class="img-fluid" src="uploads/<?php echo $row['image1'] ?>"
                                                    alt="">
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="modal-add-cart-info"><i class="fa fa-check-square"></i>Added to
                                                cart
                                                successfully!</div>
                                            <?php if($row['soluong']>0) { ?>
                                            <form id=""
                                                action="<?= empty($_SESSION['user']) ? 'login.php' : 'cart.php?action=add' ?>"
                                                method="POST">
                                                <div class="modal-add-cart-product-cart-buttons">
                                                    <input min="1" max="100" size="" value="1" type="number"
                                                        name="soluong[<?= $row['idsp'] ?>]" />
                                                    <?php if (empty($_SESSION['user'])): ?>
                                                        <!-- Nếu chưa đăng nhập, hiển thị nút để chuyển hướng đến trang đăng nhập -->
                                                        <a href="login.php"><button class=""
                                                                type="button">Checkout</button></a>
                                                    <?php else: ?>
                                                        <!-- Nếu đã đăng nhập, hiển thị nút để thêm vào giỏ hàng -->
                                                        <button class="" type="submit">Checkout</button>
                                                    <?php endif; ?>
                                                </div>
                                            </form>
                                            <?php } else { ?>
                                                <span>Xin lỗi mặt hàng này đã hết !</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 modal-border">
                                    <ul class="modal-add-cart-product-shipping-info">
                                        <li> <strong><i class="icon-shopping-cart"></i>
                                                <?= $row['tensanpham'] ?>
                                            </strong></li>
                                        <li> <strong>PRICE: </strong> <span>
                                                <?= number_format($row['gia'], 0, ",", ".") ?> VND
                                            </span></li>
                                        <li class="modal-continue-button"><a href="#" data-bs-dismiss="modal">CONTINUE
                                                SHOPPING</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- End Modal Add cart -->


        <!-- Use the minified version files listed below for better performance and remove the files listed above -->
        <script src="assets/js/vendor/vendor.min.js"></script>
        <script src="assets/js/plugins/plugins.min.js"></script>

        <!-- Main JS -->
        <script src="assets/js/main.js"></script>
</body>


</html>