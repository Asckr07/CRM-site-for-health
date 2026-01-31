<?php
session_start();

// Veritabanı bağlantısı
$DATABASE_HOST = 'localhost';
$DATABASE_USER = 'root';
$DATABASE_PASS = '';
$DATABASE_NAME = 'your_business';

$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

if (mysqli_connect_errno()) {
    exit('Veritabanına bağlanılamadı: ' . mysqli_connect_error());
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // SQL enjeksiyonunu önlemek için prepared statements kullanıyoruz
    $stmt = $conn->prepare('SELECT id, password FROM customers WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        // Şifreyi doğrulama
        if (password_verify($password, $hashed_password)) {
            $_SESSION['customer_id'] = $id;
            $_SESSION['customer_email'] = $email;
            header('Location: dashboard.php');
            exit;
        } else {
            echo 'Hatalı şifre!';
        }
    } else {
        echo 'Bu e-posta adresiyle kayıtlı bir hesap bulunamadı!';
    }

    $stmt->close();
}

$conn->close();
?>