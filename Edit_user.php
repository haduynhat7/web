<!DOCTYPE html>
<html lang="zxx">


<meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>HONO - Multi Purpose HTML Template</title>

    <!-- ::::::::::::::Favicon icon::::::::::::::-->
    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/png">


    <!-- Use the minified version files listed below for better performance and remove the files listed above -->
    <link rel="stylesheet" href="assets/css/vendor/vendor.min.css">

    <link rel="stylesheet" href="assets/css/style.min.css">
    <style>

    </style>

</head>

<body>
    <?php ob_start();
    include 'view/header.php'; ?>
    <!-- Offcanvas Overlay -->
    <div class="offcanvas-overlay"></div>

    <!-- ...:::: Start Breadcrumb Section:::... -->
    <div class="breadcrumb-section breadcrumb-bg-color--golden">
        <div class="breadcrumb-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="breadcrumb-title">My Account</h3>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- ...:::: End Breadcrumb Section:::... -->

    <!-- ...:::: Start Account Dashboard Section:::... -->
    <div class="account-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <!-- Nav tabs -->
                    <div class="dashboard_tab_button" data-aos="fade-up" data-aos-delay="0">
                        <ul role="tablist" class="nav flex-column dashboard-list">
                            <li><a href="#account-details" data-bs-toggle="tab"
                                    class="nav-link btn btn-block btn-md btn-black-default-hover">Insert product</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-12 col-md-9 col-lg-9">
                    <!-- Tab panes -->
                    <?php
                    // Kết nối đến cơ sở dữ liệu
                    $conn = mysqli_connect("localhost", "root", "", "banhang1");

                    // Kiểm tra xem biểu mẫu đã được gửi hay chưa
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // Kiểm tra action và ID sản phẩm
                        if (isset($_POST['sua'])) {
                            // Lấy dữ liệu từ biểu mẫu
                            $name = $_POST['name'];
                            $fullname = $_POST['fullname'];
                            $chuc_vu = $_POST['chuc'];
                            $Owner = $_POST['quyen'];

  
                            // Thực hiện cập nhật dữ liệu sản phẩm
                            $kq = mysqli_query($conn, "UPDATE `user` SET `username` = '$name', `fullname` = '$fullname', `chuc_vu` = '$chuc_vu',`isAdmin` = '$Owner' WHERE `user`.`id` = " . $_GET['iduser']);

                            // Kiểm tra kết quả và điều hướng trang
                            if ($kq) {
                                header('location: my-account.php');
                                ob_end_flush();
                            } else {
                                echo "lỗi";
                            }
                        }
                    }
                    ?>

                    <div class="tab-content dashboard_content" data-aos="fade-up" data-aos-delay="200">
                        <?php
                        if (!empty($_GET['iduser'])) {
                            $result = mysqli_query($conn, "SELECT * FROM `user` WHERE `id` = " . $_GET['iduser']);
                            $product = $result->fetch_assoc();
                        }
                        ?>
                        <div class="" id="account-details">
                            <h4>Insert product </h4>
                            <div class="login">
                                <div class="login_form_container">
                                    <div class="account_login_form">
                                        <form method="POST" action="" enctype="multipart/form-data">
                                            <div class="default-form-box mb-20">
                                                <label>Username :</label>
                                                <input type="text" name="name"
                                                    value="<?= (!empty($product) ? $product['username'] : "") ?>">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Fullname :</label>
                                                <input type="text" name="fullname"
                                                    value="<?= (!empty($product) ? $product['fullname'] : "") ?>">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Permission :</label>
                                                <input type="text" name="chuc"
                                                    value="<?= (!empty($product) ? $product['chuc_vu'] : "") ?>">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Owner :</label>
                                                <input type="text" name="quyen"
                                                    value="<?= (!empty($product) ? $product['isAdmin'] : "") ?>">
                                            </div>
                                            <div class="save_button mt-3">
                                                <button class="btn btn-md btn-black-default-hover" type="submit"
                                                    name="sua">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- ...:::: End Account Dashboard Section:::... -->

    <?php include 'view/footer.php' ?>

    <!-- material-scrolltop button -->
    <button class="material-scrolltop" type="button"></button>



    <!-- Use the minified version files listed below for better performance and remove the files listed above -->
    <script src="assets/js/vendor/vendor.min.js"></script>
    <script src="assets/js/plugins/plugins.min.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>
</body>

</html>