<?php
session_start();
include '../admin_panel/includes/config.php';

/* Redirect URL */
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

/* Login Process */
$error = '';
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email' LIMIT 1"
    );

    if(mysqli_num_rows($query) == 1){
        $user = mysqli_fetch_assoc($query);

        // Password verify (recommended)
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: $redirect");
            exit;
        }else{
            $error = "ভুল পাসওয়ার্ড!";
        }
    }else{
        $error = "ইমেইল খুঁজে পাওয়া যায়নি!";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>লগইন | ময়মনসিংহ শপঘর</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #ff7800;
        --primary-hover: #e66b00;
        --dark: #130f40;
        --gray: #666;
        --bg: #f8f9fa;
        --white: #ffffff;
    }

    * {
        margin: 0; padding: 0; box-sizing: border-box;
        font-family: 'Hind Siliguri', sans-serif;
    }

    body {
        background: var(--bg);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 20px;
    }

    .login-wrapper {
        width: 100%;
        max-width: 420px;
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        overflow: hidden;
        padding: 40px 30px;
        position: relative;
    }

    /* লোগো সেকশন */
    .brand-logo {
        text-align: center;
        margin-bottom: 30px;
    }
    .brand-logo i {
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 10px;
    }
    .brand-logo h2 {
        font-size: 2.2rem;
        color: var(--dark);
        font-weight: 700;
    }

    .error-msg {
        background: #fff0f0;
        color: #d63031;
        padding: 12px;
        border-radius: 8px;
        font-size: 0.9rem;
        text-align: center;
        margin-bottom: 20px;
        border: 1px solid #ffcccc;
    }

    /* ইনপুট ফিল্ড ডিজাইন */
    .input-group {
        position: relative;
        margin-bottom: 20px;
    }
    .input-group i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 1.1rem;
    }
    .input-group input {
        width: 100%;
        padding: 14px 15px 14px 45px;
        border: 1px solid #e1e1e1;
        border-radius: 10px;
        font-size: 1rem;
        outline: none;
        transition: 0.3s;
    }
    .input-group input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(255, 120, 0, 0.1);
    }

    .login-btn {
        width: 100%;
        padding: 14px;
        background: var(--primary);
        border: none;
        border-radius: 10px;
        color: var(--white);
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .login-btn:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
    }

    .footer-links {
        text-align: center;
        margin-top: 25px;
    }
    .footer-links p {
        color: var(--gray);
        font-size: 1rem;
    }
    .footer-links a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }
    .footer-links a:hover {
        text-decoration: underline;
    }

    /* ব্যাক টু হোম বাটন */
    .back-home {
        display: block;
        text-align: center;
        margin-top: 15px;
        font-size: 0.9rem;
        color: #999;
    }

    /* মোবাইল রেসপন্সিভ */
    @media (max-width: 480px) {
        .login-wrapper {
            padding: 30px 20px;
            box-shadow: none; /* মোবাইলে ক্লিন লুকের জন্য */
            border: 1px solid #eee;
        }
        .brand-logo h2 { font-size: 1.8rem; }
    }
</style>
</head>
<body>

<div class="login-wrapper">
    <div class="brand-logo">
        <i class="fas fa-shopping-basket"></i>
        <h2>লগইন করুন</h2>
    </div>

    <?php if($error): ?>
        <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="আপনার ইমেইল" required>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="আপনার পাসওয়ার্ড" required>
        </div>

        <button type="submit" name="login" class="login-btn">
            <i class="fas fa-sign-in-alt"></i> লগইন
        </button>
    </form>

    <div class="footer-links">
        <p>নতুন ইউজার? <a href="register.php">অ্যাকাউন্ট তৈরি করুন</a></p>
        <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> হোমপেজে ফিরে যান</a>
    </div>
</div>

</body>
</html>