<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <title>Chi tiết đơn hàng</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="" >
        <script src="../resources/ckeditor/ckeditor.js"></script>
        <style>
            #order-detail-wrapper {
                    width: 50%;
                    margin: 20px auto;
                    background-color: #f4f4f4;
                    padding: 15px;
                    border: 1px solid #ddd;
                    border-radius: 5px;
            }

            #order-detail {
                font-family: 'Arial', sans-serif;
                color: #333;
            }

            h1 {
                color: #333;
                text-align: center;
                border-bottom: 2px solid #3498db;
                padding-bottom: 10px;
            }

            label {
                font-weight: bold;
                display: block;
                margin-top: 10px;
            }

            span {
                display: block;
                margin-bottom: 10px;
            }

            hr {
                border: 0.5px solid #ddd;
                margin: 15px 0;
            }

            h3 {
                color: #333;
                margin-bottom: 10px;
            }

            ul {
                list-style-type: none;
                padding: 0;
            }

            li {
                margin-bottom: 10px;
            }

            .item-name {
                font-weight: bold;
            }

            .item-quantity {
                font-style: italic;
            }

            .total-info {
                font-weight: bold;
                margin-top: 15px;
            }

            p {
                margin-top: 10px;
            }

            a {
                display: inline-block;
                padding: 8px 15px;
                background-color: #3498db;
                color: #fff;
                text-decoration: none;
                border-radius: 5px;
                margin-top: 15px;
            }

            a:hover {
                background-color: #2980b9;
            }

        </style>
    </head>
    <body>
    <?php
        if (isset($_GET['id'])) {
            $order_id = $_GET['id'];
            $conn = mysqli_connect("localhost", "root", "", "banhang1");
            $orders = mysqli_query($conn, "SELECT orders.name, orders.address, orders.phone, orders.note, order_detail.*, sanpham.tensanpham as product_name 
                                    FROM orders
                                    INNER JOIN order_detail ON orders.id = order_detail.order_id
                                    INNER JOIN sanpham ON sanpham.idsp = order_detail.product_id WHERE orders.id = $order_id");
            $orders = mysqli_fetch_all($orders, MYSQLI_ASSOC);

            if (!empty($orders)) {
                $orderInfo = [
                    'name' => $orders[0]['name'],
                    'phone' => $orders[0]['phone'],
                    'address' => $orders[0]['address'],
                    'note' => $orders[0]['note']
                ];
            } else {
                echo "Đơn hàng không tồn tại.";
                exit;
            }
        } else {
            echo "Không có mã đơn hàng được cung cấp.";
            exit;
        }
        ?>
        <?php
        
        session_start();
        if (!empty($_SESSION['order_info'])) {
            $orderInfo = $_SESSION['order_info'];
            $conn = mysqli_connect("localhost","root","","banhang1");
            $orders = mysqli_query($conn, "SELECT orders.name, orders.address, orders.phone, orders.note, order_detail.*, sanpham.tensanpham as product_name 
                                    FROM orders
                                    INNER JOIN order_detail ON orders.id = order_detail.order_id
                                    INNER JOIN sanpham ON sanpham.idsp = order_detail.product_id WHERE orders.id = " . $_GET['id']);
            $orders = mysqli_fetch_all($orders, MYSQLI_ASSOC);
        }
        ?>
        <div id="order-detail-wrapper">
            <div id="order-detail">
                <h1>Chi tiết đơn hàng</h1>
                <label>Người nhận: </label><span> <?= $orderInfo['name'] ?></span><br/>
                <label>Điện thoại: </label><span> <?= $orderInfo['phone'] ?></span><br/>
                <label>Địa chỉ: </label><span> <?= $orderInfo['address'] ?></span><br/>
                <hr/>
                <h3>Danh sách sản phẩm</h3>
                <ul>
                    <?php
                    $totalQuantity = 0;
                    $totalMoney = 0;
                    foreach ($orders as $row) {
                        ?>
                        <li>
                            <span class="item-name"><?= $row['product_name'] ?></span>
                            <span class="item-quantity"> - SL: <?= $row['soluong'] ?> sản phẩm</span>
                        </li>
                        <?php
                        $totalMoney += ($row['gia'] * $row['soluong']);
                        $totalQuantity += $row['soluong'];
                    }
                    ?>
                </ul>
                <hr/>
                <label>Tổng SL:</label> <?= $totalQuantity ?> - <label>Tổng tiền:</label> <?= number_format($totalMoney, 0, ",", ".") ?> đ
                <p><label>Ghi chú: </label><?= $orders[0]['note'] ?></p>
                <a href="javascript:history.go(-1)">Quay về</a>
            </div>
        </div>
    </body>
</html>