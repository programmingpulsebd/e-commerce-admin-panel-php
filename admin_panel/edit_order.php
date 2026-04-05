<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

include 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM orders WHERE id='$id'");
$order = mysqli_fetch_assoc($result);

$success = $error = "";

if (isset($_POST['update'])) {
    $order_status = mysqli_real_escape_string($conn, $_POST['order_status']);
    $payment_status = mysqli_real_escape_string($conn, $_POST['payment_status']);

    $update = mysqli_query($conn, "UPDATE orders SET order_status='$order_status', payment_status='$payment_status', order_date=NOW() WHERE id='$id'");

    if ($update) {
        header("Location: orders.php");
        exit;
    } else {
        $error = "আপডেট করতে সমস্যা হয়েছে!";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার সম্পাদনা - অ্যাডমিন</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a41a8;
            --secondary-color: #6c63ff;
            --text-color: #333;
            --light-bg: #f5f7fa;
            --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Hind Siliguri', sans-serif; }
        body { background: var(--light-bg); color: var(--text-color); line-height: 1.6; overflow-x: hidden; }

        .navbar { position: fixed; top: 0; left: 0; width: 100%; height: 65px; background: var(--primary-color); color: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 25px; box-shadow: 0 3px 10px rgba(0,0,0,0.15); z-index: 1000; }
        .navbar h1 { font-size: 27px; font-weight: 600; letter-spacing: 0.5px; white-space: nowrap; }
        .menu-toggle { display: none; font-size: 26px; background: none; border: none; color: #fff; cursor: pointer; }
        .profile-menu { position: relative; display: flex; align-items: center; gap: 10px; }
        .profile-icon { width: 42px; height: 42px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; }
        .profile-icon i { color: var(--primary-color); font-size: 22px; }
        .profile-icon:hover { transform: scale(1.1); background: #f0f0f0; }
        .dropdown { position: absolute; top: 50px; right: 0; background: #fff; border-radius: 10px; box-shadow: var(--card-shadow); display: none; min-width: 160px; overflow: hidden; z-index: 2000; }
        .dropdown a { display: flex; align-items: center; gap: 10px; padding: 10px 15px; text-decoration: none; color: var(--text-color); font-size: 15px; transition: 0.3s; }
        .dropdown a:hover { background: var(--secondary-color); color: #fff; }
        .show { display: block; }

        .sidebar { width: var(--sidebar-width); background: #fff; position: fixed; top: 65px; left: 0; height: calc(100vh - 65px); padding-top: 20px; box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05); transition: 0.3s; z-index: 999; }
        .sidebar ul { list-style: none; padding: 0 15px; }
        .sidebar ul li { margin: 10px 0; }
        .sidebar ul li a { display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 8px; color: var(--text-color); text-decoration: none; font-weight: 500; transition: 0.3s; }
        .sidebar ul li a i { color: var(--secondary-color); }
        .sidebar ul li a.active, .sidebar ul li a:hover { background: var(--secondary-color); color: #fff; box-shadow: 0 2px 8px rgba(108, 99, 255, 0.4); }
        .sidebar ul li a.active i, .sidebar ul li a:hover i { color: #fff; }

        .main-content { margin-left: var(--sidebar-width); padding: 100px 30px 30px; transition: 0.3s; min-height: 100vh; }
        .main-content h2 { font-size: 30px; color: var(--primary-color); font-weight: 700; margin-bottom: 30px; border-left: 5px solid var(--secondary-color); padding-left: 15px; }

        .form-card { background: #fff; padding: 25px; border-radius: 15px; box-shadow: var(--card-shadow); margin-bottom: 40px; }
        .form-card h3 { margin-bottom: 15px; color: var(--primary-color); border-left: 4px solid var(--secondary-color); padding-left: 10px; }
        .form-card label { font-weight: 500; }
        .form-card select, .form-card button { width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ddd; font-size: 14px; }
        .form-card button { width: auto; background: var(--secondary-color); color: #fff; border: none; cursor: pointer; transition: 0.3s; }
        .form-card button:hover { background: var(--primary-color); }

        @media(max-width:768px) { .main-content { margin-left:0; padding:90px 20px; } }
        @media(max-width:576px) { .menu-toggle { display:block; } .sidebar { left:-260px; } .sidebar.active { left:0; } }
    </style>
</head>

<body>

    <div class="navbar">
        <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
        <h1>অর্ডার সম্পাদনা</h1>
        <div class="profile-menu">
            <div class="profile-icon" id="profileIcon"><i class="fas fa-user-circle"></i></div>
            <div class="dropdown" id="dropdownMenu">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
            </div>
        </div>
    </div>

    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> ড্যাশবোর্ড</a></li>
            <li><a href="category.php"><i class="fas fa-list"></i> ক্যাটেগরি</a></li>
            <li><a href="product.php"><i class="fas fa-box"></i> প্রোডাক্ট</a></li>
            <li><a href="banner.php"><i class="fas fa-image"></i> ব্যানার</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> ব্যবহারকারী</a></li>
            <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> অর্ডার</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h2>অর্ডার ID: <?php echo $order['id']; ?> সম্পাদনা</h2>

        <div class="form-card">
            <form method="POST">
                <label>অর্ডার স্ট্যাটাস:</label>
                <select name="order_status" required>
                    <option value="pending" <?php if ($order['order_status'] == 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="processing" <?php if ($order['order_status'] == 'processing') echo 'selected'; ?>>Processing</option>
                    <option value="shipping" <?php if ($order['order_status'] == 'shipping') echo 'selected'; ?>>Shipping</option>
                    <option value="completed" <?php if ($order['order_status'] == 'completed') echo 'selected'; ?>>Completed</option>
                    <option value="cancelled" <?php if ($order['order_status'] == 'cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>

                <label>পেমেন্ট স্ট্যাটাস:</label>
                <select name="payment_status" required>
                    <option value="pending" <?php if ($order['payment_status'] == 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="completed" <?php if ($order['payment_status'] == 'completed') echo 'selected'; ?>>Completed</option>
                    <option value="failed" <?php if ($order['payment_status'] == 'failed') echo 'selected'; ?>>Failed</option>
                </select>

                <button type="submit" name="update">আপডেট করুন</button>
            </form>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        menuToggle.addEventListener('click', () => sidebar.classList.toggle('active'));
        const profileIcon = document.getElementById('profileIcon');
        const dropdownMenu = document.getElementById('dropdownMenu');
        profileIcon.addEventListener('click', () => dropdownMenu.classList.toggle('show'));
        window.addEventListener('click', (e) => { if (!profileIcon.contains(e.target)) dropdownMenu.classList.remove('show'); });
    </script>

</body>
</html>
