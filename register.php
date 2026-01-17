<?php
// Nếu form được submit bằng POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    // Lấy dữ liệu từ form
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : '';
    $hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];

    // Kiểm tra hợp lệ
    if (empty($name)) {
        $errors[] = "Họ tên không được để trống.";
    }
    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    }

    // Nếu có lỗi → in lỗi
    if (!empty($errors)) {
        echo "<h3>Lỗi hợp lệ:</h3><ul>";
        foreach ($errors as $err) {
            echo "<li>" . $err . "</li>";
        }
        echo "</ul>";
    } else {
        // Nếu hợp lệ → hiển thị dữ liệu
        echo "<h3>Dữ liệu đã gửi:</h3><ul>";
        echo "<li>Họ tên: {$name}</li>";
        echo "<li>Email: {$email}</li>";
        echo "<li>Giới tính: {$gender}</li>";
        echo "<li>Sở thích: ";
        if (!empty($hobbies)) {
            echo htmlspecialchars(implode(", ", $hobbies));
        } else {
            echo "Không chọn";
        }
        echo "</li>";
        echo "</ul>";
    }
}
?>

<!-- Form đăng ký -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form đăng ký</title>
</head>
<body>
    <h2>Đăng ký thông tin</h2>
    <form method="POST" action="register.php">
        <label>Họ tên:</label>
        <input type="text" name="name"><br><br>

        <label>Email:</label>
        <input type="email" name="email"><br><br>

        <label>Giới tính:</label>
        <input type="radio" name="gender" value="Nam"> Nam
        <input type="radio" name="gender" value="Nữ"> Nữ
        <input type="radio" name="gender" value="Khác"> Khác<br><br>

        <label>Sở thích:</label><br>
        <input type="checkbox" name="hobbies[]" value="Đọc sách"> Đọc sách<br>
        <input type="checkbox" name="hobbies[]" value="Nghe nhạc"> Nghe nhạc<br>
        <input type="checkbox" name="hobbies[]" value="Du lịch"> Du lịch<br>
        <input type="checkbox" name="hobbies[]" value="Thể thao"> Thể thao<br><br>

        <button type="submit">Submit</button>
    </form>

</body>
</html>