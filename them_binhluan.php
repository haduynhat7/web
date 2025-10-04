<?php
session_start();

if(isset($_GET['id'])){
    $idsp = $_GET['id'];
}



// Kết nối đến cơ sở dữ liệu
$conn = mysqli_connect("localhost", "root", "", "banhang1");

// Xử lý khi người dùng gửi bình luận
if (isset($_POST['guibinhluan'])) {
    $name = $_POST['name'];
    $noidung = $_POST['noidung'];
    
    

    // Thực hiện truy vấn để chèn bình luận vào cơ sở dữ liệu
    $sql = "INSERT INTO binhluan (name, idsp, noidung) VALUES ('$name', '$idsp', '$noidung')";
    $kq = mysqli_query($conn, $sql);

    if ($kq) {
        
        header("location: product-details-default.php?idsp=$idsp");
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}



?>