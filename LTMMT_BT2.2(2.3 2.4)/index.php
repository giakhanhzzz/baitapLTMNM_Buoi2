<?php
// 2.2.3.1 Truyền dữ liệu từ PHP sang JavaScript
$userName = "Phạm Gia Khánh";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập 2.2 - Tương tác PHP & JS</title>
</head>
<body>
    <h2>Thực hành Mục 2.2: Phạm Gia Khánh</h2>

    <!-- Mục 2.2.2: Sự kiện & DOM Manipulation -->
    <h3>1. JavaScript Cơ bản & DOM</h3>
    <p id="demo">Nội dung ban đầu</p>
    <button onclick="document.getElementById('demo').innerHTML = 'Đã thay đổi nội dung bằng DOM!';">Thay đổi nội dung</button>
    
    <!-- Mục 2.2.3.2: Gửi dữ liệu JS lên PHP (Cách 1: Form) -->
    <h3>2. Gửi dữ liệu qua Form truyền thống</h3>
    <form action="process.php" method="POST">
        <input type="text" name="username" value="Phạm Gia Khánh">
        <input type="number" name="age" value="21">
        <input type="hidden" name="type" value="form">
        <button type="submit">Gửi bằng Form</button>
    </form>

    <!-- Mục 2.2.3.2: Gửi dữ liệu JS lên PHP (Cách 2: AJAX Fetch) -->
    <h3>3. Gửi dữ liệu ngầm bằng AJAX</h3>
    <button onclick="sendAjax()">Gửi AJAX</button>
    <p>Phản hồi từ Server: <b id="ajax-response" style="color:red;">...</b></p>

    <!-- Mục 2.2.4: JSON -->
    <h3>4. Xử lý JSON</h3>
    <button onclick="parseJson()">Đọc dữ liệu JSON</button>
    <p id="json-response">...</p>

    <script>
        // 2.2.3.1 Nhận biến từ PHP
        let userFromPHP = "<?php echo $userName; ?>";
        console.log("Đã nhận biến từ PHP:", userFromPHP);

        // 2.2.3.2 Hàm gửi AJAX
        function sendAjax() {
            fetch("process.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "name=Khánh IT&age=21&type=ajax"
            })
            .then(res => res.text())
            .then(data => {
                // In kết quả trả về từ PHP thẳng ra màn hình mà không cần load lại trang
                document.getElementById('ajax-response').innerText = data;
            });
        }

        // 2.2.4 Hàm Parse JSON
        function parseJson() {
            // Chuỗi JSON mô phỏng lấy từ PHP (json_encode)
            let jsonString = '{"name":"Phạm Gia Khánh","major":"Software Engineering"}';
            
            // Dịch ngược JSON thành Object của JS
            let obj = JSON.parse(jsonString);
            
            document.getElementById('json-response').innerText = "Tên: " + obj.name + " - Chuyên ngành: " + obj.major;
        }
    </script>
</body>
</html>