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



</head>

<body>
    <?php ob_start(); include 'view/header.php'; ?>
    <!-- Offcanvas Overlay -->
    <div class="offcanvas-overlay"></div>

    <!-- ...:::: Start Breadcrumb Section:::... -->
    <div class="breadcrumb-section breadcrumb-bg-color--golden">
        <div class="breadcrumb-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="breadcrumb-title">My Account</h3>
                        <div class="breadcrumb-nav breadcrumb-nav-color--black breadcrumb-nav-hover-color--golden">
                            <nav aria-label="breadcrumb">
                                <ul>
                                    <li><a href="my-account.php" class="btn btn-md btn-golden"
                                                        ><span>Quản lý Thành Viên
                                                        </span></a></li>
                                    <li><a href="my-order.php" class="btn btn-md btn-golden"
                                                        ><span>Quản lý đơn hàng
                                                        </span></a></li>
                                    <li><a href="my-repply.php" class="btn btn-md btn-golden"
                                                        ><span>Quản lý phản hồi khách
                                                        </span></a></li>
                                    <li><a href="Insert-product.php" class="btn btn-md btn-golden"
                                                         ><span>Thêm sản phẩm
                                                        </span></a></li>
                                    
                                </ul>
                            </nav>
                        </div>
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
                                        
                                        if(isset($_POST['submit'])){
                                            $name = $_POST['tensp'];        
                                            $gia = $_POST['gia'];
                                            $soluong = $_POST['soluong'];
                                            $iddm = $_POST['iddanhmuc'];
                                            $content = $_POST['content'];

                                            if(isset($_FILES['image'])){
                                                $file = $_FILES['image'];
                                                $filename = $file['name']; // tên ảnh
                                                move_uploaded_file($file['tmp_name'],'uploads/'.$filename); // để truyền tới thư mục uploads

                                            }

                                            if(isset($_FILES['image_library'])){
                                                $files = $_FILES['image_library'];
                                                $filenames = $files['name']; // tên ảnh
                                                foreach ($filenames as $key => $value) {
                                                    move_uploaded_file($files['tmp_name'][$key],'uploads/'.$value); // để truyền tới thư mục uploads
                                                }
                                            }

                                            $sql = "INSERT into sanpham(tensanpham,gia,soluong,iddanhmuc,image1,content) values ('$name','$gia','$soluong','$iddm','$filename','$content')";


                                            $kq = mysqli_query($conn,$sql);
                                            $id_sp = mysqli_insert_id($conn);

                                            foreach ($filenames as $key => $value) {
                                                mysqli_query($conn, "INSERT into image_library(product_id,image2) values ('$id_sp','$value')");
                                            }

                                            if($kq){
                                                header('location: compare.php');
                                                ob_end_flush();

                                            }else{
                                                echo "lỗi";
                                            }
                                        }
                        ?>
                    <div class="tab-content dashboard_content" data-aos="fade-up" data-aos-delay="200">
                        <div class="" id="account-details">
                            <h4>Insert product </h4>
                            <div class="login">
                                <div class="login_form_container">
                                    <div class="account_login_form">
                                        <form  method="POST" action=""  enctype="multipart/form-data">
                                            <div class="default-form-box mb-20">
                                                <label>Tên sản phẩm :</label>
                                                <input type="text" name="tensp" value="">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Số lượng :</label>
                                                <input type="text" name="soluong" value="">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Giá :</label>
                                                <input type="text" name="gia" value="">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Ảnh đại diện :</label>
                                                <input type="file" name="image">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Thư viện ảnh:</label>
                                                <input type="file" name="image_library[]" multiple="multiple">
                                            </div>
                                            <div class="default-form-box mb-20">
                                                <label>Danh mục :</label>
                                                <select name="iddanhmuc">
                                                <?php
                                                        $conn = mysqli_connect("localhost", "root", "","banhang1");
                                                        $sql = "select * from danhmuc ";
                                                        $kq = mysqli_query($conn, $sql);
                                                        while ($row = mysqli_fetch_array($kq)) {
                                                        echo ' <option value =" '.$row['id'] .'">' . $row['tendanhmuc'] .'</option>';
                                                        }               
                                                ?>
                                                </select><br>
                                            </div>
                                            <div class="default-form-box mb-20">
                                            <label>Nội dung: </label>
                                                <textarea name="content" id="editor">
                                                
                                                </textarea>
                                                <script>
                                                    ClassicEditor
                                                    .create( document.querySelector( '#editor' ) )
                                                    .catch( error => {
                                                    console.error( error );
                                                    } );
                                                </script>
                                            </div>

                                            <div class="save_button mt-3">
                                                <button class="btn btn-md btn-black-default-hover"
                                                    type="submit" name="submit">Save</button>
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