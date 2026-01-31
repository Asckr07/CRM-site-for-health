<?php
// Veritabanı bağlantısı
$DATABASE_HOST = 'localhost';
$DATABASE_USER = 'root';
$DATABASE_PASS = '';
$DATABASE_NAME = 'dental_clinic';

$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

if (mysqli_connect_errno()) {
    exit('Veritabanına bağlanılamadı: ' . mysqli_connect_error());
}

$message = '';

if (isset($_POST['register'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $identity_number = $_POST['identity_number'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Şifreyi hash'leme
    $phone = $_POST['phone'];

    // Kayıt ekleme
    $stmt = $conn->prepare('INSERT INTO customers (first_name, last_name, identity_number, email, password, phone) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssss', $first_name, $last_name, $identity_number, $email, $password, $phone);

    if ($stmt->execute()) {
        $message = 'Kayıt başarıyla tamamlandı! Şimdi giriş yapabilirsiniz.';
    } else {
        $message = 'Kayıt sırasında bir hata oluştu!';
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Dental Clinic</title>
    <link rel="stylesheet" href="../public/css/topbar.css">
</head>
<body>
    <div class="register-container">
        <h2>Kayıt Ol</h2>
        <?php if ($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="first_name">Ad</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>
            <div class="form-group">
                <label for="last_name">Soyad</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>
            <div class="form-group">
                <label for="identity_number">Kimlik Numarası</label>
                <input type="text" id="identity_number" name="identity_number" required>
            </div>
            <div class="form-group">
                <label for="email">E-posta</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Şifre</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="phone">Telefon</label>
                <input type="text" id="phone" name="phone">
            </div>
            <button type="submit" name="register">Kayıt Ol</button>
        </form>
        <p>Zaten bir hesabınız var mı? <a href="../index.php">Giriş Yap</a></p>
    </div>
</body>
</html>