<?php
// Kết nối CSDL
$conn = new mysqli("localhost", "root", "", "banhang1");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $fullname = $_POST["fullname"];
    $publicKey = $_POST["public_key"];

    // Kiểm tra trùng tên người dùng
    $check = $conn->prepare("SELECT * FROM user WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Tên đăng nhập đã tồn tại!');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO user (username, fullname, public_key) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $fullname, $publicKey);
        if ($stmt->execute()) {
            echo "<script>alert('Đăng ký thành công! Bạn sẽ được chuyển đến trang đăng nhập.'); window.location='login.php';</script>";
        } else {
            echo "Lỗi: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký ZKP - Hệ thống bán hàng</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Đăng ký tài khoản (ZKP)</h2>
    <form method="post" id="registerForm">
        <label>Họ tên:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Tên đăng nhập:</label><br>
        <input type="text" name="username" required><br><br>

        <!-- Trường ẩn chứa public key sẽ được sinh tự động -->
        <input type="hidden" name="public_key" id="public_key">

        <button type="submit">Đăng ký</button>
    </form>

    <script>
        // Tham số hệ thống ZKP (Z_p)
        const p = BigInt("0xfffffffffffffffffffffffffffffffeffffffffffffffff"); // số nguyên tố lớn
        const g = BigInt(2); // cơ số

        function generatePrivateKey() {
            // Tạo số ngẫu nhiên lớn (giả lập)
            const rand = Math.floor(Math.random() * 1e12) + 1;
            return BigInt(rand);
        }

        function modPow(base, exponent, mod) {
            let result = 1n;
            base = base % mod;
            while (exponent > 0n) {
                if (exponent % 2n === 1n) result = (result * base) % mod;
                exponent = exponent >> 1n;
                base = (base * base) % mod;
            }
            return result;
        }

        // Xử lý sự kiện submit
        document.getElementById("registerForm").addEventListener("submit", function (event) {
            event.preventDefault();

            // Sinh private key
            const privateKey = generatePrivateKey();

            // Tính public key = g^private_key mod p
            const publicKey = modPow(g, privateKey, p);

            // Lưu public key vào trường ẩn
            document.getElementById("public_key").value = publicKey.toString();

            // Lưu private key vào localStorage để client dùng khi đăng nhập
            localStorage.setItem("zkp_private_key", privateKey.toString());

            // Gửi form đi
            this.submit();
        });
    </script>
</body>
</html>
