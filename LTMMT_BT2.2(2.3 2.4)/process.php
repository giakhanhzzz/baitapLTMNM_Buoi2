<?php
// Kiểm tra xem có dữ liệu POST gửi lên
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy loại phương thức gửi (form hay ajax)
    $type = $_POST['type'] ?? '';

    if ($type == 'form') {
        // Xử lý cho Form HTML (chuyển hẳn sang trang này)
        $name = $_POST['username'];
        $age = $_POST['age'];
        
        echo "<h2>Kết quả xử lý Form</h2>";
        echo "Xin chào " . htmlspecialchars($name) . ", bạn " . htmlspecialchars($age) . " tuổi.<br><br>";
        echo "<a href='index.php'>Quay lại trang chính</a>";
        
    } elseif ($type == 'ajax') {
        // Xử lý cho AJAX (chỉ trả về chuỗi text, JS bên kia sẽ tự bắt lấy)
        $name = $_POST['name'];
        $age = $_POST['age'];
        
        echo "Xin chào " . $name . ", hệ thống xác nhận bạn " . $age . " tuổi!";
        
    } else {
        echo "Không có dữ liệu hợp lệ.";
    }
}
?>