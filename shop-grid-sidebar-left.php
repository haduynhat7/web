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
    <link rel="stylesheet" href="assets/css/plugins/plugins.min.css">
    <link rel="stylesheet" href="assets/css/style.min.css">

</head>

<body>
    <?php include 'view/header.php'; ?>
    <?php
    $param = "";
    $sortParam = "";
    $orderConditon = "";
    $search = isset($_GET['name']) ? $_GET['name'] : "";

    if ($search) {
        $where = "WHERE `tensanpham` LIKE '%" . $search . "%'";
        $sortParam = "name=" . $search . "&";
    }
    //Sắp xếp
    // field : là trường; sort : sắp xếp; vd : field=gia&sort=asc => tính theo trường giá và tăng dần
    $orderField = isset($_GET['field']) ? $_GET['field'] : "";
    $orderSort = isset($_GET['sort']) ? $_GET['sort'] : "";
    if (
        !empty($orderField)
        && !empty($orderSort)
    ) {
        $orderConditon = "ORDER BY `sanpham`.`" . $orderField . "` " . $orderSort;
        $param .= "field=" . $orderField . "&sort=" . $orderSort . "&";
    }
    ?>

    <!-- Offcanvas Overlay -->
    <div class="offcanvas-overlay"></div>

    <!-- ...:::: Start Breadcrumb Section:::... -->
    <div class="breadcrumb-section breadcrumb-bg-color--golden">
        <div class="breadcrumb-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="breadcrumb-title">Shop - NT</h3>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- ...:::: End Breadcrumb Section:::... -->

    <!-- ...:::: Start Shop Section:::... -->
    <div class="shop-section">
        <div class="container">
            <div class="row flex-column-reverse flex-lg-row">
                <div class="col-lg-3">
                    <!-- Start Sidebar Area -->
                    <div class="siderbar-section" data-aos="fade-up" data-aos-delay="0">
                        <?php
                        $conn = mysqli_connect("localhost", "root", "", "banhang1");
                        $sql = "select * from danhmuc";
                        $kq = mysqli_query($conn, $sql);
                        ?>

                        <?php include 'category.php' ?>

                        <!-- Start Single Sidebar Widget -->
                        <div class="sidebar-single-widget">
                            <div class="sidebar-content">

                            </div>
                        </div> <!-- End Single Sidebar Widget -->

                    </div> <!-- End Sidebar Area -->
                </div>
                <div class="col-lg-9">
                    <!-- Start Shop Product Sorting Section -->
                    <div class="shop-sort-section">
                        <div class="container">
                            <div class="row">
                                <!-- Start Sort Wrapper Box -->
                                <div class="sort-box d-flex justify-content-between align-items-md-center align-items-start flex-md-row flex-column"
                                    data-aos="fade-up" data-aos-delay="0">
                                    <!-- Start Sort tab Button -->
                                    <div class="sort-tablist d-flex align-items-center">
                                        <ul class="tablist nav sort-tab-btn">
                                            <li><a class="nav-link active" data-bs-toggle="tab"
                                                    href="#layout-3-grid"><img src="assets/images/icons/bkg_grid.png"
                                                        alt=""></a></li>
                                        </ul>

                                        <!-- Start Page Amount -->
                                        <div class="page-amount ml-2">
                                            <span>Showing 1–9 of 21 results</span>
                                        </div> <!-- End Page Amount -->
                                    </div> <!-- End Sort tab Button -->

                                    <!-- Start Sort Select Option -->
                                    <div class="sort-select-list d-flex align-items-center">
                                        <label class="mr-2">Sort By:</label>
                                        <form action="#">
                                            <fieldset>
                                                <select name="speed" id="speed"
                                                    onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                                    <option <?php if (isset($_GET['sort']) && $_GET['sort'] == "desc") { ?>
                                                            selected <?php } ?>value="?<?= $sortParam ?>field=gia&sort=desc">
                                                        Sort by price: high to low</option>
                                                    <option <?php if (isset($_GET['sort']) && $_GET['sort'] == "asc") { ?>
                                                            selected <?php } ?> value="?<?= $sortParam ?>field=gia&sort=asc">
                                                        Sort by price: low to high</option>
                                                    <option <?php if (isset($_GET['sort']) && $_GET['sort'] == "name_asc") { ?> selected <?php } ?>
                                                        value="?<?= $sortParam ?>field=tensanpham&sort=asc">Product Name:
                                                        A-Z</option>
                                                    <option <?php if (isset($_GET['sort']) && $_GET['sort'] == "name_desc") { ?> selected <?php } ?>
                                                        value="?<?= $sortParam ?>field=tensanpham&sort=desc">Product Name:
                                                        Z-A</option>
                                                </select>
                                            </fieldset>
                                        </form>
                                    </div> <!-- End Sort Select Option -->



                                </div> <!-- Start Sort Wrapper Box -->
                            </div>
                        </div>
                    </div> <!-- End Section Content -->

                    <!-- Start Tab Wrapper -->
                    <div class="sort-product-tab-wrapper">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="tab-content tab-animate-zoom">
                                        <!-- Start Grid View Product -->
                                        <div class="tab-pane active show sort-layout-single" id="layout-3-grid">
                                            <div class="row">
                                                <?php
                                                $conn = mysqli_connect("localhost", "root", "", "banhang1");
                                                $p = 1;

                                                if (isset($_GET['p'])) {
                                                    $p = $_GET['p'];
                                                }

                                                $tongtrang = 3;
                                                $moitrang = 3;
                                                $start = ($p - 1) * $moitrang; // xác định sản phẩm đầu tiên trong csdl ; vì câu lệnh limit lấy từ 0
                                                $param = "";

                                                if (isset($_GET['idds'])) {
                                                    $id = $_GET['idds'];
                                                    $sql = "SELECT * FROM sanpham WHERE iddanhmuc = $id " . $orderConditon . " LIMIT $start, $moitrang ";
                                                    $kq = mysqli_query($conn, $sql);
                                                } else {
                                                    if ($search) {
                                                        $sql = "SELECT * FROM sanpham WHERE `tensanpham` LIKE '%" . $search . "%' " . $orderConditon . " LIMIT $start, $moitrang ";
                                                        $kq = mysqli_query($conn, $sql);
                                                    } else {
                                                        $sql = "SELECT * FROM sanpham " . $orderConditon . " LIMIT $start, $moitrang ";
                                                        $kq = mysqli_query($conn, $sql);
                                                    }
                                                }
                                                ?>

                                                <?php while ($row = mysqli_fetch_array($kq)) { ?>
                                                    <div class="col-xl-4 col-sm-6 col-12">
                                                        <!-- Start Product Default Single Item -->
                                                        <div class="product-default-single-item product-color--golden"
                                                            data-aos="fade-up" data-aos-delay="0">
                                                            <div class="image-box">
                                                                <a href="product-details-default.php?idsp=<?= $row['idsp'] ?>"
                                                                    class="image-link">
                                                                    <img src="uploads/<?php echo $row['image1']; ?>" alt="">
                                                                    <img src="uploads/<?php echo $row['image1']; ?>" alt="">
                                                                </a>
                                                                <div class="tag">
                                                                    <span>sale</span>
                                                                </div>
                                                                <div class="action-link">
                                                                    <div class="action-link-left">
                                                                        <a href="product-details-default.php?idsp=<?= $row['idsp'] ?>"
                                                                            data-bs-toggle="modal" data-bs-target="">Add to
                                                                            Cart</a>
                                                                    </div>
                                                                    <div class="action-link-right">
                                                                        <a href="product-details-default.php?idsp=<?= $row['idsp']?>"><i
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
                                                                        <li class="fill"><i class="ion-android-star"></i>
                                                                        </li>
                                                                        <li class="fill"><i class="ion-android-star"></i>
                                                                        </li>
                                                                        <li class="fill"><i class="ion-android-star"></i>
                                                                        </li>
                                                                        <li class="fill"><i class="ion-android-star"></i>
                                                                        </li>
                                                                        <li class="empty"><i class="ion-android-star"></i>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="content-right">
                                                                    <span class="price">
                                                                        <?= number_format($row['gia'], 0, ",", ".") ?> VND
                                                                    </span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <!-- End Product Default Single Item -->
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div> <!-- End Grid View Product -->

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- End Tab Wrapper -->

                    <!-- Start Pagination -->
                    <div class="page-pagination text-center" data-aos="fade-up" data-aos-delay="0">
                        <ul>
                            <?php
                            if ($search) {
                                $param = "name=" . $search;
                            }
                            ?>
                            <?php
                            if ($p > 1 && $tongtrang > 1) {
                                $trang_truoc = $p - 1;
                                ?>
                                <li><a
                                        href="shop-grid-sidebar-left.php?<?= $param ?>&p=<?php echo $trang_truoc; ?><?php echo isset($id) ? '&idds=' . $id : ''; ?>">Prev</a>
                                </li>
                                <?php
                            } ?>
                            <li><a
                                    href="shop-grid-sidebar-left.php?<?= $param ?>&p=1<?php echo isset($id) ? '&idds=' . $id : ''; ?>">1</a>
                            </li>
                            <li><a
                                    href="shop-grid-sidebar-left.php?<?= $param ?>&p=2<?php echo isset($id) ? '&idds=' . $id : ''; ?>">2</a>
                            </li>
                            <li><a
                                    href="shop-grid-sidebar-left.php?<?= $param ?>&p=3<?php echo isset($id) ? '&idds=' . $id : ''; ?>">3</a>
                            </li>
                            <?php
                            if ($p < $tongtrang && $tongtrang > 1) {
                                $trang_sau = $p + 1;
                                ?>
                                <li><a
                                        href="shop-grid-sidebar-left.php?<?= $param ?>&p=<?php echo $trang_sau; ?><?php echo isset($id) ? '&idds=' . $id : ''; ?>"><i
                                            class="ion-ios-skipforward"></i></a></li>
                            <?php } ?>
                        </ul>
                    </div> <!-- End Pagination -->
                </div>
            </div>
        </div>
    </div> <!-- ...:::: End Shop Section:::... -->

    <?php include 'view/footer.php'; ?>
    <!-- material-scrolltop button -->
    <button class="material-scrolltop" type="button"></button>



    <!-- Use the minified version files listed below for better performance and remove the files listed above -->
    <script src="assets/js/vendor/vendor.min.js"></script>
    <script src="assets/js/plugins/plugins.min.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>
</body>



</html>