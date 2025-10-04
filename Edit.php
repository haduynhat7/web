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
                        <h3 class="breadcrumb-title">Edit</h3>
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
                            $name = $_POST['tensp'];
                            $gia = $_POST['gia'];
                            $soluong = $_POST['soluong'];
                            $iddm = $_POST['iddanhmuc'];
                            $content = $_POST['content'];

                            // Xử lý ảnh đại diện
                            if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
                                $file = $_FILES['image'];
                                $filename = $file['name'];
                                move_uploaded_file($file['tmp_name'], 'uploads/' . $filename);
                            } else {
                                // Nếu không có ảnh mới được chọn, sử dụng ảnh cũ
                                $filename = (!empty($_FILES['image']['name'])) ? $_FILES['image']['name'] : $_POST['current_image'];
                            }

                            // Xử lý thư viện ảnh
                            if (isset($_FILES['image_library'])) {
                                $files = $_FILES['image_library'];
                                $filenames = $files['name'];
                                foreach ($filenames as $key => $value) {
                                    move_uploaded_file($files['tmp_name'][$key], 'uploads/' . $value);
                                }
                            }

                            // Thực hiện cập nhật dữ liệu sản phẩm
                            $kq = mysqli_query($conn, "UPDATE `sanpham` SET `tensanpham` = '$name', `gia` = " . str_replace('.', '', $gia) . ", `soluong` = '$soluong', `iddanhmuc`='$iddm', `image1`='$filename', `content` = '$content' WHERE `sanpham`.`idsp` = " . $_GET['idct']);

                            // Kiểm tra kết quả và điều hướng trang
                            if ($kq) {
                                    // Cập nhật thư viện ảnh
                                    $id_sp = $_GET['idct'];
                                    
                        
                                    // Thêm ảnh mới vào thư viện
                                    foreach ($filenames as $key => $value) {
                                        mysqli_query($conn, "INSERT INTO `image_library` (`product_id`, `image2`) VALUES ('$id_sp', '$value')");
                                    }
                                header('location: compare.php');
                                ob_end_flush();
                            } else {
                                echo "lỗi";
                            }
                        }
                    }
                    ?>

                    <div class="tab-content dashboard_content" data-aos="fade-up" data-aos-delay="200">
                        <?php
                        if (!empty($_GET['idct'])) {
                            $result = mysqli_query($conn, "SELECT * FROM `sanpham` WHERE `idsp` = " . $_GET['idct']);
                            $product = $result->fetch_assoc();
                            $gallery = mysqli_query($conn, "SELECT * FROM `image_library` WHERE `product_id` = " . $_GET['idct']);
                            if (!empty($gallery) && !empty($gallery->num_rows)) {
                                while ($row = mysqli_fetch_array($gallery)) {
                                    $product['gallery'][] = array(
                                        'id' => $row['id'],
                                        'image2' => $row['image2']
                                    );
                                }
                            }
                        }
                        ?>
                        <div class="" id="account-details">
                            <h4>Insert product </h4>
                            <div class="login">
                                <div class="login_form_container">
                                    <div class="account_login_form">
                                        <form method="POST" action="" enctype="multipart/form-data">
                                            <div class="default-form-box mb-20">
                                                <label>Tên sản phẩm :</label>
                                                <input type="text" name="tensp"
                                                    value="<?= (!empty($product) ? $product['tensanpham'] : "") ?>">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Số lượng :</label>
                                                <input type="text" name="soluong"
                                                    value="<?= (!empty($product) ? $product['soluong'] : "") ?>">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Giá :</label>
                                                <input type="text" name="gia"
                                                    value="<?= (!empty($product) ? number_format($product['gia'], 0, ",", ".") : "") ?>">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Ảnh đại diện :</label>
                                                <?php if (!empty($product['image1'])) { ?>
                                                    <img src="uploads/<?= $product['image1'] ?>" /><br />
                                                    <input type="hidden" name="current_image" value="<?= $product['image1'] ?>" />
                                                <?php } ?>
                                                <input type="file" name="image">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Thư viện ảnh:</label>
                                                <?php if (!empty($product['gallery'])) { ?>
                                                    <ul>
                                                        <?php foreach ($product['gallery'] as $image) { ?>
                                                            <li>
                                                                <img src="uploads/<?= $image['image2'] ?>" />
                                                                <a href="gallery_delete.php?id=<?= $image['id'] ?>">Xóa</a>
                                                            </li>
                                                        <?php } ?>
                                                    </ul>
                                                <?php } ?>
                                                <?php if (isset($_GET['task']) && !empty($product['gallery'])) { ?>
                                                    <?php foreach ($product['gallery'] as $image) { ?>
                                                        <input type="hidden" name="gallery_image[]"
                                                            value="<?= $image['image2'] ?>" />
                                                    <?php } ?>
                                                <?php } ?>
                                                <input type="file" name="image_library[]" multiple="multiple">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Danh mục :</label>
                                                <select name="iddanhmuc">
                                                    <?php
                                                    $conn = mysqli_connect("localhost", "root", "", "banhang1");
                                                    $sql = "select * from danhmuc ";
                                                    $kq = mysqli_query($conn, $sql);
                                                    while ($row = mysqli_fetch_array($kq)) {
                                                        echo ' <option value =" ' . $row['id'] . '">' . $row['tendanhmuc'] . '</option>';
                                                    }
                                                    ?>
                                                </select><br>
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Nội dung: </label>
                                                <textarea name="content" id="editor" value="<?= (!empty($product) ? $product['content'] : "") ?>">
                                                </textarea>
                                                <script>
                                                    ClassicEditor
                                                        .create(document.querySelector('#editor'))
                                                        .catch(error => {
                                                            console.error(error);
                                                        });
                                                </script>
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