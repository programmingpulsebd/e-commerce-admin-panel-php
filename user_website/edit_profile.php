<?php
session_start();
include '../admin_panel/includes/config.php';

// লগইন না থাকলে লগইন পেজে পাঠিয়ে দিবে
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

// প্রোফাইল আপডেট লজিক
if(isset($_POST['update_profile'])){
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $update_query = "UPDATE users SET full_name = '$full_name', phone = '$phone' WHERE id = '$user_id'";
    
    if(mysqli_query($conn, $update_query)){
        $message = "<div class='alert success'>প্রোফাইল সফলভাবে আপডেট করা হয়েছে!</div>";
    } else {
        $message = "<div class='alert error'>কিছু একটা ভুল হয়েছে। আবার চেষ্টা করুন।</div>";
    }
}

// বর্তমান তথ্য তুলে আনা
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>প্রোফাইল এডিট | ময়মনসিংহ শপঘর</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #ff7800;
            --primary-dark: #e66b00;
            --dark: #130f40;
            --bg: #f4f7f6;
            --white: #ffffff;
            --light-gray: #f1f2f6;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; text-decoration: none; }
        html { font-size: 62.5%; }
        body { background: var(--bg); padding-top: 10rem; }

        /* --- HEADER (Home Page Style) --- */
        .header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.5rem 7%; background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .header .logo { font-size: 2.4rem; font-weight: 800; color: var(--dark); display: flex; align-items: center; gap: 1rem; }
        .header .logo i { color: var(--primary); }
        .header .navbar a { font-size: 1.7rem; margin: 0 1.2rem; color: var(--dark); font-weight: 600; }
        .header .icons { display: flex; align-items: center; }
        .header .icons div, .header .icons a div {
            height: 4.5rem; width: 4.5rem; line-height: 4.5rem; font-size: 2rem;
            background: var(--light-gray); color: var(--dark); border-radius: 50%;
            margin-left: .8rem; cursor: pointer; text-align: center; transition: var(--transition);
        }
        .header .icons div:hover { background: var(--primary); color: var(--white); }

        /* --- EDIT FORM STYLE --- */
        .edit-container { max-width: 50rem; margin: 3rem auto; background: var(--white); padding: 3rem; border-radius: 2rem; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .edit-container h2 { font-size: 2.4rem; color: var(--dark); margin-bottom: 2rem; text-align: center; }
        
        .form-group { margin-bottom: 2rem; }
        .form-group label { display: block; font-size: 1.5rem; color: #666; margin-bottom: .8rem; }
        .form-group input {
            width: 100%; padding: 1.2rem 1.5rem; font-size: 1.6rem;
            border: 1px solid #ddd; border-radius: 1rem; background: #f9f9f9;
        }
        .form-group input:focus { border-color: var(--primary); background: #fff; outline: none; }

        .btn-update {
            width: 100%; padding: 1.3rem; background: var(--primary); color: #fff;
            font-size: 1.7rem; font-weight: 600; border: none; border-radius: 1rem;
            cursor: pointer; transition: var(--transition);
        }
        .btn-update:hover { background: var(--primary-dark); }

        .alert { padding: 1.5rem; border-radius: 1rem; font-size: 1.4rem; margin-bottom: 2rem; text-align: center; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }

        .back-link { display: block; text-align: center; margin-top: 2rem; font-size: 1.5rem; color: var(--primary); }

        /* --- MOBILE RESPONSIVE --- */
        @media (max-width: 768px) {
            html { font-size: 50%; }
            .header { padding: 1.5rem 2rem; }
            #menu-btn { display: inline-block !important; }
            .header .navbar {
                position: fixed; top: 0; right: -110%; width: 28rem; height: 100vh;
                background: var(--white); display: flex; flex-direction: column;
                padding: 4rem 2rem; box-shadow: -1rem 0 3rem rgba(0,0,0,0.1); transition: 0.4s;
            }
            .header .navbar.active { right: 0; }
            .header .navbar a { font-size: 2rem; padding: 1.5rem; border-bottom: 1px solid #eee; width: 100%; }
            #menu-btn { display: none; }
        }
    </style>
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">
        <i class="fas fa-shopping-basket"></i> <span>ময়মনসিংহ শপঘর</span>
    </a>

    <nav class="navbar">
        <a href="index.php">হোম</a>
        <a href="index.php#products">পণ্য</a>
        <a href="index.php#categories">বিভাগ</a>
    </nav>

    <div class="icons">
        <div id="menu-btn" class="fas fa-bars" style="display:none;"></div>
        <div id="search-btn" class="fas fa-search"></div>
        <a href="profile.php"><div class="fas fa-user" style="background: var(--primary); color: white;"></div></a>
    </div>
</header>

<div class="edit-container">
    <h2>প্রোফাইল তথ্য পরিবর্তন করুন</h2>
    
    <?php echo $message; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label><i class="fas fa-user"></i> পূর্ণ নাম</label>
            <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required>
        </div>

        <div class="form-group">
            <label><i class="fas fa-phone"></i> ফোন নম্বর</label>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>" placeholder="আপনার ফোন নম্বর দিন">
        </div>

        <div class="form-group">
            <label><i class="fas fa-envelope"></i> ইমেইল (পরিবর্তনযোগ্য নয়)</label>
            <input type="email" value="<?php echo $user['email']; ?>" disabled style="cursor: not-allowed; opacity: 0.7;">
        </div>

        <button type="submit" name="update_profile" class="btn-update">তথ্যাদি আপডেট করুন</button>
    </form>

    <a href="profile.php" class="back-link"><i class="fas fa-arrow-left"></i> প্রোফাইলে ফিরে যান</a>
</div>

<script>
    let navbar = document.querySelector('.navbar');
    document.querySelector('#menu-btn').onclick = () =>{
        navbar.classList.toggle('active');
    }
</script>

</body>
</html>