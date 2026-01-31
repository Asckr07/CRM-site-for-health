<?php
session_start();

// Giriş kontrolü
if (!isset($_SESSION['customer_id'])) {
    header('Location: dashboard.php');
    exit;
}
else{
    $_SESSION['message'] = 'Randevu alınırken bir hata oluştu!';
    header('Location: dashboard.php');
    exit;
}
if (isset($_SESSION['message'])) {
    echo '<p>' . htmlspecialchars($_SESSION['message']) . '</p>';
    unset($_SESSION['message']);
}

// Veritabanı bağlantısı
$DATABASE_HOST = 'localhost';
$DATABASE_USER = 'root';
$DATABASE_PASS = '';
$DATABASE_NAME = 'dental_clinic';

$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

if (mysqli_connect_errno()) {
    exit('Veritabanına bağlanılamadı: ' . mysqli_connect_error());
}

if (isset($_POST['book'])) {
    $customer_id = $_SESSION['customer_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $service = $_POST['service'];

    // Randevu kaydetme
    $stmt = $conn->prepare('INSERT INTO appointments (customer_id, appointment_date, appointment_time, service) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('isss', $customer_id, $appointment_date, $appointment_time, $service);

    if ($stmt->execute()) {
        echo 'Randevu başarıyla alındı!';
        header('Location: dashboard.php');
        exit;
    } else {
        echo 'Randevu alınırken bir hata oluştu!';
    }

    $stmt->close();
}

$conn->close();
?>