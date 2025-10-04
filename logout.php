<?php
session_start();
session_destroy(); // Xóa tất cả các session
// Chuyển hướng đến trang index1.php
header('Location: index1.php');
exit;
?>
