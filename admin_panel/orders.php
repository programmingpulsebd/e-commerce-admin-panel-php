<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

include 'includes/config.php';

// Orders query
$orders_result = mysqli_query($conn, "
    SELECT * FROM orders ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার ম্যানেজমেন্ট - অ্যাডমিন</title>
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

        /* Navbar */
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

        /* Sidebar */
        .sidebar { width: var(--sidebar-width); background: #fff; position: fixed; top: 65px; left: 0; height: calc(100vh - 65px); padding-top: 20px; box-shadow: 4px 0 15px rgba(0,0,0,0.05); transition: 0.3s; z-index: 999; }
        .sidebar ul { list-style: none; padding: 0 15px; }
        .sidebar ul li { margin: 10px 0; }
        .sidebar ul li a { display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 8px; color: var(--text-color); text-decoration: none; font-weight: 500; transition: 0.3s; }
        .sidebar ul li a i { color: var(--secondary-color); }
        .sidebar ul li a.active, .sidebar ul li a:hover { background: var(--secondary-color); color: #fff; box-shadow: 0 2px 8px rgba(108, 99, 255, 0.4); }
        .sidebar ul li a.active i, .sidebar ul li a:hover i { color: #fff; }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); padding: 100px 30px 30px; transition: 0.3s; min-height: 100vh; }
        .main-content h2 { font-size: 30px; color: var(--primary-color); font-weight: 700; margin-bottom: 30px; border-left: 5px solid var(--secondary-color); padding-left: 15px; }

        .order-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
        .order-table th { background: var(--secondary-color); color: #fff; text-align: left; padding: 12px 15px; font-size: 15px; border-radius: 8px 8px 0 0; }
        .order-table td { padding: 12px 15px; color: #333; font-size: 14px; background: #fff; border-radius: 8px; }
        .order-table tbody tr:hover { background: #f9f9ff; transform: scale(1.01); }
        .action-btn { padding: 5px 10px; border: none; border-radius: 5px; color: #fff; cursor: pointer; margin-right: 5px; font-size: 13px; }
        .edit-btn { background: #00b09b; }
        .delete-btn { background: #fc4a1a; }

        /* Responsive */
        @media(max-width:768px) {
            .main-content { margin-left:0; padding:90px 20px; }
            .order-table, .order-table thead, .order-table tbody, .order-table th, .order-table td, .order-table tr { display: block; }
            .order-table thead { display: none; }
            .order-table tbody tr { margin-bottom: 15px; padding: 10px; border-radius: 10px; }
            .order-table tbody td { text-align: right; position: relative; padding-left: 50%; }
            .order-table tbody td::before { content: attr(data-label); position: absolute; left: 10px; font-weight: 600; color: var(--secondary-color); }
        }
        @media(max-width:576px) { .menu-toggle { display:block; } .sidebar { left:-260px; } .sidebar.active { left:0; } }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
        <h1>অর্ডার ম্যানেজমেন্ট</h1>
        <div class="profile-menu">
            <div class="profile-icon" id="profileIcon"><i class="fas fa-user-circle"></i></div>
            <div class="dropdown" id="dropdownMenu">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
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

    <!-- Main Content -->
    <div class="main-content">
        <h2>অর্ডার তালিকা</h2>
        <table class="order-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>মোট দাম</th>
                    <th>পেমেন্ট স্ট্যাটাস</th>
                    <th>অর্ডার স্ট্যাটাস</th>
                    <th>তারিখ</th>
                    <th>প্রক্রিয়া</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($orders_result && mysqli_num_rows($orders_result) > 0) {
                    while ($row = mysqli_fetch_assoc($orders_result)) {
                        echo '<tr>';
                        echo '<td data-label="ID">' . $row['id'] . '</td>';
                        echo '<td data-label="Email">' . $row['email'] . '</td>';
                        echo '<td data-label="মোট দাম">' . $row['total_amount'] . '</td>';
                        echo '<td data-label="পেমেন্ট স্ট্যাটাস">' . ucfirst($row['payment_status']) . '</td>';
                        echo '<td data-label="অর্ডার স্ট্যাটাস">' . ucfirst($row['order_status']) . '</td>';
                        echo '<td data-label="তারিখ">' . $row['order_date'] . '</td>';
                        echo '<td data-label="প্রক্রিয়া">
                                <a href="edit_order.php?id=' . $row['id'] . '" class="action-btn edit-btn"><i class="fas fa-eye"></i> দেখুন</a>
                                <a href="delete_order.php?id=' . $row['id'] . '" class="action-btn delete-btn" onclick="return confirm(\'আপনি কি নিশ্চিত?\')"><i class="fas fa-trash"></i> মুছুন</a>
                              </td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="7" style="text-align:center;">কোনো অর্ডার পাওয়া যায়নি</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        menuToggle.addEventListener('click', () => sidebar.classList.toggle('active'));

        // Profile dropdown
        const profileIcon = document.getElementById('profileIcon');
        const dropdownMenu = document.getElementById('dropdownMenu');
        profileIcon.addEventListener('click', () => dropdownMenu.classList.toggle('show'));
        window.addEventListener('click', (e) => { if (!profileIcon.contains(e.target)) dropdownMenu.classList.remove('show'); });
    </script>

</body>
</html>
