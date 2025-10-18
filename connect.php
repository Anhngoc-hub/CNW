<?php
$servername = "localhost";
$username = "root";
$password = ""; // Lưu ý: Để trống là không an toàn, nên dùng mật khẩu mạnh khi triển khai thực tế.
$dbname = "dulieu";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    // Dừng chương trình và thông báo lỗi nếu kết nối thất bại
    die("Connection failed: " . $conn->connect_error);
}
?>