<?php
session_start();
header('Content-Type: application/json');

// Kết nối CSDL
$conn = new mysqli("localhost", "root", "", "banhang1");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Lỗi kết nối CSDL']);
    exit;
}

// Nhận dữ liệu từ client (POST)
$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'] ?? '';
$signature = base64_decode($data['signature'] ?? '');
$challenge_nonce = $data['challenge_nonce'] ?? '';

// Kiểm tra nonce có khớp với session không
if (!isset($_SESSION['challenge_nonce']) || $_SESSION['challenge_nonce'] !== $challenge_nonce) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Challenge nonce không hợp lệ']);
    exit;
}

// Truy vấn public_key từ bảng user
$stmt = $conn->prepare("SELECT public_key, fullname FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Người dùng không tồn tại']);
    exit;
}

$row = $result->fetch_assoc();
$public_key = $row['public_key'];
$fullname = $row['fullname'];

// Xác minh chữ ký
$verified = openssl_verify($challenge_nonce, $signature, $public_key, OPENSSL_ALGO_SHA256);

if ($verified === 1) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Đăng nhập thành công!',
        'fullname' => $fullname
    ]);
} else {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Xác minh chữ ký thất bại']);
}
?>
