<?php
session_start();
include '../admin_panel/includes/config.php';

$error = '';
$success = '';

if(isset($_POST['register'])){
    // ডাটাবেস কলাম full_name অনুযায়ী ভেরিয়েবল নেওয়া হয়েছে
    $name     = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    // পাসওয়ার্ড হ্যাশ করা
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ইমেইল আগে থেকে আছে কিনা চেক করা
    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    
    if(mysqli_num_rows($check_email) > 0){
        $error = "এই ইমেইলটি অলরেডি ব্যবহার করা হয়েছে!";
    } else {
        // ডাটাবেসে ইউজার সেভ করা (full_name কলাম ব্যবহার করা হয়েছে)
        $insert = "INSERT INTO users (full_name, phone, email, password) VALUES ('$name', '$phone', '$email', '$hashed_password')";
        
        if(mysqli_query($conn, $insert)){
            // রেজিস্ট্রেশন সফল হলে সেশন সেট করা যেন সরাসরি লগইন হয়ে যায়
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $name;

            $success = "অ্যাকাউন্ট তৈরি সফল হয়েছে! আপনাকে হোমপেজে নিয়ে যাওয়া হচ্ছে...";
            
            // ৩ সেকেন্ড পর ইনডেক্স পেজে রিডাইরেক্ট করার জন্য মেটা ট্যাগ বা হেডার
            header("refresh:3;url=index.php"); 
        } else {
            $error = "দুঃখিত, ডাটাবেসে সমস্যা হয়েছে। আবার চেষ্টা করুন।";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>রেজিস্ট্রেশন | ময়মনসিংহ শপঘর</title>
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

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; }

        body {
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .register-wrapper {
            width: 100%;
            max-width: 450px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            padding: 40px 30px;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-logo { text-align: center; margin-bottom: 25px; }
        .brand-logo i { font-size: 2.5rem; color: var(--primary); margin-bottom: 5px; }
        .brand-logo h2 { font-size: 2rem; color: var(--dark); font-weight: 700; }

        .msg { padding: 12px; border-radius: 8px; font-size: 0.95rem; text-align: center; margin-bottom: 20px; }
        .error-msg { background: #fff0f0; color: #d63031; border: 1px solid #ffcccc; }
        .success-msg { 
            background: #f0fff4; 
            color: #27ae60; 
            border: 1px solid #c2f0d1;
            font-weight: 600;
        }

        .input-group { position: relative; margin-bottom: 15px; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray); font-size: 1.1rem; }
        .input-group input {
            width: 100%; padding: 12px 15px 12px 45px;
            border: 1px solid #e1e1e1; border-radius: 10px;
            font-size: 1rem; outline: none; transition: 0.3s;
        }
        .input-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(255, 120, 0, 0.1); }

        .register-btn {
            width: 100%; padding: 14px; background: var(--primary); border: none;
            border-radius: 10px; color: var(--white); font-size: 1.1rem;
            font-weight: 600; cursor: pointer; transition: 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-top: 10px;
        }
        .register-btn:hover { background: var(--primary-hover); transform: translateY(-2px); }

        .footer-links { text-align: center; margin-top: 25px; }
        .footer-links p { color: var(--gray); font-size: 1rem; }
        .footer-links a { color: var(--primary); text-decoration: none; font-weight: 600; }
        
        @media (max-width: 480px) {
            .register-wrapper { padding: 30px 20px; }
            .brand-logo h2 { font-size: 1.7rem; }
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="brand-logo">
        <i class="fas fa-user-plus"></i>
        <h2>নতুন অ্যাকাউন্ট</h2>
    </div>

    <?php if($error): ?>
        <div class="msg error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="msg success-msg"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="full_name" placeholder="আপনার পুরো নাম" required>
        </div>

        <div class="input-group">
            <i class="fas fa-phone"></i>
            <input type="text" name="phone" placeholder="ফোন নম্বর" required>
        </div>

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="ইমেইল অ্যাড্রেস" required>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="পাসওয়ার্ড তৈরি করুন" required>
        </div>

        <button type="submit" name="register" class="register-btn">
            <i class="fas fa-user-check"></i> রেজিস্ট্রেশন সম্পন্ন করুন
        </button>
    </form>

    <div class="footer-links">
        <p>অলরেডি অ্যাকাউন্ট আছে? <a href="login.php">লগইন করুন</a></p>
    </div>
</div>

</body>
</html>