<?php
// แก้ไขไฟล์ routes/register.php
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        renderView('register', ['title' => 'สมัครสมาชิก']);
        break;
    case 'POST':
        handleRegister();
        break;
}

function handleRegister(): void {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        echo "รหัสผ่านไม่ตรงกัน!";
        return;
    }

    $conn = getConnection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 2. แก้ไข SQL ให้มี phone (มี ? เพิ่มมา 1 ตัว)
    $sql = "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    // 3. แก้ bind_param จาก "sss" เป็น "ssss" (เพราะมี 4 ตัวแปรที่เป็น string ทั้งหมด)
    $stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);

    if ($stmt->execute()) {
        header("Location: /login");
        exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}