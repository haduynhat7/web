<div class="main-content">
    <h1>Xóa sản phẩm</h1>
    <div id="content-box">
        <?php
        $error = false;
        if (isset($_GET['idsp']) && !empty($_GET['idsp'])) {
            $conn = mysqli_connect("localhost", "root", "", "banhang");
            $result = mysqli_query($conn, "DELETE FROM `sanpham` WHERE `idsp` = " . $_GET['idsp']);
            if (!$result) {
                $error = "Không thể xóa sản phẩm.";
            }
            mysqli_close($conn);
            if ($error !== false) {
                ?>
                <div id="error-notify" class="box-content">
                    <h2>Thông báo</h2>
                    <h4>
                        <?= $error ?>
                    </h4>
                    <a href="../compare.php">Danh sách sản phẩm</a>
                </div>
            <?php } else {
                header("location: ../compare.php");

            } ?>
        <?php } ?>
    </div>
</div>