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
<?php ob_start();
include 'view/header.php'; ?>
<?php

$conn = mysqli_connect("localhost", "root", "", "banhang1");
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = array();
}
$GLOBALS['change_cart'] = false;
$erorr = false; // bằng false thì chưa có erorr
$success = false;
if (isset($_GET['action'])) {
    function update_cart($conn,$add = false)
    {
        foreach ($_POST['soluong'] as $id => $soluong) {
            if ($soluong == 0) { // nếu để số lượng bằng không thì xóa
                unset($_SESSION["cart"][$id]); // xóa session có id hiện tại , id có sẵn
            } else {
                if ($add) {
                    if (isset($_SESSION["cart"][$id])) {
                        $_SESSION["cart"][$id] += $soluong;
                    } else {
                        $_SESSION["cart"][$id] = $soluong;
                    } // nếu add = true thí sẽ cộng thêm vào lần add sản phẩm tiếp theo
                } else {
                    $_SESSION["cart"][$id] = $soluong; // lưu sản phẩm có id=? và sôluong : vd : id=2 có value=3
                }
                // kiem tra so luong san pham ton kho :
                $addproduct = mysqli_query($conn, "SELECT soluong from sanpham where idsp = $id ");
                $addproduct = mysqli_fetch_assoc($addproduct);
                if($_SESSION["cart"][$id]>$addproduct['soluong']){
                    $_SESSION["cart"][$id] = $addproduct['soluong'];
                    $GLOBALS['change_cart'] = true;
                }
            }
        }
    }
    switch ($_GET['action']) {
        case "add":
            update_cart($conn,true); // truyền giá trị vào để khi add thêm sản phẩm thì trang giỏ hàng sẽ cộng thêm
            if($GLOBALS['change_cart'] == false) {
                header("location: cart.php");
                ob_end_flush();
            }
            break;
        case "delete":
            if (isset($_GET['id'])) {
                unset($_SESSION["cart"][$_GET['id']]);  //nếu giá trị của $_GET['id'] là 2, thì lệnh này sẽ xóa phần tử với khóa 2 ra khỏi mảng $_SESSION["cart"] , id được get từ url.
            }
            header("location: cart.php");
            ob_end_flush();
            break;
        case "submit":
            if (isset($_POST['up_click'])) { // ta sẽ lưu lại số lượng ta vừa cập nhập
                update_cart($conn);
            } elseif (isset($_POST['order_click'])) { // xử lý đơn hàng
                if (empty($_POST['name'])) {
                    $erorr = "Bạn chưa nhập tên người nhận !";
                } elseif (empty($_POST['phone'])) {
                    $erorr = "Bạn chưa nhập số điện thoại người nhận!";
                } elseif (empty($_POST['address'])) {
                    $erorr = "Bạn chưa nhập địa chỉ người nhận!";
                } elseif (empty($_POST['soluong'])) { // nếu số lượng rỗng tức là giỏ hàng không có
                    $erorr = "Giỏ hàng rỗng!";
                } elseif ($erorr == false && !empty($_POST['soluong'])) { // nếu không bị lỗi (vì ta khai báo $erorr = false) và có số lượng thì mới bắt đầu làm :
                    $sql = "SELECT * FROM sanpham WHERE idsp IN (" . implode(",", array_keys($_POST["soluong"])) . ")"; // lấy sản phẩm đang có trong giỏ
                    $kq = mysqli_query($conn, $sql);
                    $total = 0;
                    $orderProduct = array();
                    $updateString = "";
                    while ($row = mysqli_fetch_array($kq)) {
                        $orderProduct[] = $row;
                        if ($_POST['soluong'][$row['idsp']] > $row['soluong']) {
                            $_POST['soluong'][$row['idsp']] = $row['soluong'];
                            $GLOBALS['change_cart'] = true;
                        } else {
                        // $_POST["soluong"][$row['id']] : là số lượng của sản phẩm
                        $total += $row['gia'] * $_POST["soluong"][$row['idsp']];
                        $updateString .= " when idsp = ".$row['idsp']." then soluong - ".$_POST['soluong'][$row['idsp']];
                        }
                    }
                    if ($GLOBALS['change_cart'] == false) {
                        $updateQuantity = mysqli_query($conn, "update `sanpham` set soluong = CASE".$updateString." END where idsp in (".implode(",", array_keys($_POST['soluong'])).")");
                        $insert_Order = mysqli_query($conn, "INSERT INTO `orders` (`id`, `name`, `phone`, `address`, `note`, `total`, `ngay_dat`, `cap_nhap`) VALUES (NULL, '" . $_POST['name'] . "', '" . $_POST['phone'] . "', '" . $_POST['address'] . "', '" . $_POST['note'] . "', '" . $total . "', '" . time() . "', '" . time() . "');");
                        $order_Id = $conn->insert_id;
                        $insert_String = "";
                        foreach ($orderProduct as $key => $kq) {
                            $insert_String .= "(NULL, '" . $order_Id . "', '" . $kq['idsp'] . "', '" . $_POST['soluong'][$kq['idsp']] . "', '" . $kq['gia'] . "', '" . time() . "', '" . time() . "')";
                            if ($key != count($orderProduct) - 1) { // nếu key khác (count($orderProduct) - 1) tức là tìm sản phẩm cuối , nếu key là sản phẩm cuối thì không cộng cho dấu phẩy
                                $insert_String .= ",";
                            }
                        }
                        $insert_Order_detail = mysqli_query($conn, "INSERT INTO `order_detail` (`id`, `order_id`, `product_id`, `soluong`, `gia`, `ngay_dat`, `cap_nhap`) VALUES " . $insert_String . ";");
    
                        unset($_SESSION['cart']);
                    }
                }
            }

            break;
    }
}


if (!empty($_SESSION["cart"])) { // nếu session này tồn tại thì :
    $products = mysqli_query($conn, "SELECT * FROM sanpham WHERE idsp IN (" . implode(",", array_keys($_SESSION["cart"])) . ")"); // array_keys là lấy key tức là id sản phẩm,array_keys($_SESSION["cart"] : chinh la gio hang voi key la id
}

?>

<body>

    <!-- Offcanvas Overlay -->
    <div class="offcanvas-overlay"></div>

    <!-- ...:::: Start Breadcrumb Section:::... -->
    <div class="breadcrumb-section breadcrumb-bg-color--golden">
        <div class="breadcrumb-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="breadcrumb-title">Cart</h3>
                        <div class="breadcrumb-nav breadcrumb-nav-color--black breadcrumb-nav-hover-color--golden">
                            <nav aria-label="breadcrumb">
                                <ul>
                                    <li><a href="my-account1.php" class="btn btn-md btn-golden"
                                                        ><span>Xem đơn hàng của bạn
                                                        </span></a></li>                      
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- ...:::: End Breadcrumb Section:::... -->

    <!-- ...:::: Start Cart Section:::... -->
    <div class="cart-section">
        <!-- Start Cart Table -->
        <div class="cart-table-wrapper" data-aos="fade-up" data-aos-delay="0">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="table_desc">
                            <div class="table_page table-responsive">
                                <?php if($GLOBALS['change_cart']) { ?>
                                    <h3>Số lượng sản phẩm trong giỏ hàng đã thay đổi, do lượng sản phẩm tồn kho không đủ . Vui lòng <a href="cart.php"> tải lại </a> trang tại đây</h3>
                                <?php }else { ?>
                                <form action="cart.php?action=submit" method="POST">
                                    <table>
                                        <!-- Start Cart Table Head -->
                                        <thead>
                                            <tr>
                                                <th class="product_remove">Delete</th>
                                                <th class="product_thumb">Image</th>
                                                <th class="product_name">Product</th>
                                                <th class="product-price">Price</th>
                                                <th class="product_quantity">Quantity</th>
                                                <th class="product_total">Total</th>
                                            </tr>
                                        </thead> <!-- End Cart Table Head -->
                                        <?php
                                        if (!empty($products)) { // nếu có giá trị thì in ra còn nếu k có sản phẩm thì in ra giao diện html và phần sp để rỗng : để tránh trường hợp khi xóa hết sp thì sẽ bị lỗi
                                        
                                            $total = 0;
                                            while ($row = mysqli_fetch_array($products)) { ?>
                                                <tbody>
                                                    <!-- Start Cart Single Item-->
                                                    <tr>
                                                        <td class="product_remove"><a
                                                                href="cart.php?action=delete&id=<?= $row['idsp'] ?>"><i
                                                                    class="fa fa-trash-o"></i></a>
                                                        </td>
                                                        <td class="product_thumb"><a href="product-details-default.html">
                                                                <img src="uploads/<?= $row['image1'] ?>" />
                                                            </a>
                                                        </td>
                                                        <td class="product_name"><a href="product-details-default.html">
                                                                <?= $row['tensanpham'] ?>
                                                            </a></td>
                                                        <td class="product-price">
                                                            <?= number_format($row['gia'], 0, ",", ".") ?>VDN
                                                        </td>
                                                        <td class="product_quantity"><label>Quantity</label>
                                                            <input min="1" max="100"
                                                                value="<?= $_SESSION["cart"][$row['idsp']] ?>"
                                                                name="soluong[<?= $row['idsp'] ?>]" type="number">
                                                        </td>
                                                        <td class="product_total">
                                                            <?= number_format($row['gia'] * $_SESSION["cart"][$row['idsp']], 0, ",", ".") ?>VND
                                                        </td>
                                                    </tr> <!-- End Cart Single Item-->
                                                </tbody>
                                                <?php
                                                $total += $row['gia'] * $_SESSION["cart"][$row['idsp']];
                                            }
                                            ?>
                                            <thead>
                                                <tr>
                                                    <th class="product_remove"></th>
                                                    <th class="product_thumb"></th>
                                                    <th class="product_name"></th>
                                                    <th class="product-price"></th>
                                                    <th class="product_quantity">Total</th>
                                                    <th class="product_total">
                                                        <?= number_format($total, 0, ",", ".") ?>VND
                                                    </th>
                                                </tr>
                                            </thead> <!-- End Cart Table Head -->
                                            <?php
                                        }
                                        ?>
                                    </table>
                            </div>
                            <div class="cart_submit">
                                <button class="btn btn-md btn-golden" type="submit" name="up_click">update cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- End Cart Table -->

        <!-- Start Coupon Start -->
        <div class="coupon_area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="coupon_code right" data-aos="fade-up" data-aos-delay="400">
                            <?php if (!empty($products)) { ?>
                                <h3>Cart Totals</h3>
                                <div class="coupon_inner">
                                    <div class="cart_subtotal">
                                        <p>Subtotal</p>
                                        <p class="cart_amount">
                                            <?= number_format($total, 0, ",", ".") ?>VND
                                        </p>
                                    </div>

                                    <a href="#">Calculate</a>

                                    <div class="cart_subtotal">
                                        <p>Total</p>
                                        <p class="cart_amount">
                                            <?= number_format($total, 0, ",", ".") ?>VND
                                        </p>
                                    </div>
                                    <div class="checkout_btn">
                                        <a href="checkout.php" class="btn btn-md btn-golden">Proceed to Checkout</a>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="row">
                            <div class="col-lg-6">
                                <h3></h3><br><br>
                                <div class="default-form-box">
                                    <label>Name <span>*</span></label>
                                    <input id="comment-name" type="text" placeholder="Enter your name" name="name"
                                        required
                                        value="<?php echo isset($_SESSION['user']) ? $_SESSION['user']['fullname'] : ''; ?>" readonly>

                                </div>
                            </div>

                            <div class="col-12">
                                <div class="default-form-box">
                                    <label>Street address <span>*</span></label>
                                    <input placeholder="House number and street name" type="text" name="address">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="default-form-box">
                                    <label>Phone<span>*</span></label>
                                    <input type="text" name=phone>
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <div class="order-notes">
                                    <label for="order_note">Order Notes</label>
                                    <textarea id="order_note" name="note"
                                        placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="order_button pt-3">
                            <button class="btn btn-md btn-black-default-hover" type="submit" name="order_click">Proceed
                                to
                                PayPal</button>
                        </div>
                    </div>
                </div>
            </div> <!-- End Coupon Start -->
        </div> <!-- ...:::: End Cart Section:::... -->
        </form>
        <?php } ?>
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