<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "banhang1");
if (!$conn) {
    die("Lỗi kết nối CSDL: " . mysqli_connect_error());
}

$error = "";

// Nếu form được submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        // Truy vấn user
        $sql = "SELECT * FROM user WHERE username=? AND password=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && $result->num_rows > 0) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user'] = $user;
            $_SESSION['isAdmin'] = $user['isAdmin'];

            // Redirect theo quyền
            if ($_SESSION['isAdmin'] == 1) {
                header("Location: compare.php");
                exit;
            } else {
                header("Location: index1.php");
                exit;
            }
        } else {
            $error = "Thông tin đăng nhập không chính xác.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HONO - Multi Purpose HTML Template</title>

    <link rel="shortcut icon" href="assets/images/favicon.ico" type="image/png">
    <link rel="stylesheet" href="assets/css/vendor/vendor.min.css">
    
    <link rel="stylesheet" href="assets/css/style.min.css">

    <style>
        .breadcrumb-bg-color--golden .banner-container {
            position: relative;
            overflow: hidden;
            height: 300px;
        }
        .breadcrumb-bg-color--golden .banner-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>

<body>
<!-- Offcanvas Overlay -->
<div class="offcanvas-overlay"></div>

<!-- ...:::: Start Breadcrumb Section:::... -->
<div class="breadcrumb-section">
    <div class="breadcrumb-wrapper">
        <div class="container">
            <div class="row">
                <!-- Thêm banner -->
                <div class="col-12">
                    <div class="banner-container">
                        <img src="assets/images/banner/a7.jpg" alt="Banner Image" class="img-fluid banner-image">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ...:::: End Breadcrumb Section:::... -->

<!-- ...:::: Start Customer Login Section :::... -->
<div class="customer-login">
    <div class="container">
        <div class="row">
            <!--login area start-->
            <div class="col-lg-6 col-md-6">
                <div class="account_form" data-aos="fade-up" data-aos-delay="0">
                    <h3>Login</h3>
                    <?php if (!empty($error)): ?>
                        <div class="error-message"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form action="login.php" method="POST">
                        <div class="default-form-box">
                            <label>Username <span>*</span></label>
                            <input type="text" name="username" required>
                        </div>
                        <div class="default-form-box">
                            <label>Password <span>*</span></label>
                            <input type="password" name="password" required>
                        </div>
                        <div class="login_submit">
                            <button class="btn btn-md btn-black-default-hover mb-4" type="submit">Login</button>
                            <a href="Register.php">Do not have an account ?</a>
                        </div>
                    </form>
                </div>
            </div>
            <!--login area end-->
        </div>
    </div>
</div>
<!-- ...:::: End Customer Login Section :::... -->

<?php include 'view/footer.php'; ?>

<!-- material-scrolltop button -->
<button class="material-scrolltop" type="button"></button>

<script src="assets/js/vendor/vendor.min.js"></script>
<script src="assets/js/plugins/plugins.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
