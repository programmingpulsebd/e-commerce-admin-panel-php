<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}
include 'includes/config.php';

// === Total counts ===
$total_category = $total_products = $total_user = $total_orders = $total_banner = 0;

if (isset($conn)) {
  $total_category = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM category"));
  $total_products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM product"));
  $total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
  $total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
  $total_banner = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM banner"));

  // Recent users
  $recent_users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC LIMIT 5");
}
?>
<!DOCTYPE html>
<html lang="bn">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>অ্যাডমিন ড্যাশবোর্ড</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root {
      --primary-color: #4a41a8;
      --secondary-color: #6c63ff;
      --light-bg: #f5f7fa;
      --text-color: #333;
      --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      --sidebar-width: 250px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Hind Siliguri', sans-serif;
    }

    body {
      background: var(--light-bg);
      color: var(--text-color);
      overflow-x: hidden;
    }

    /* ===== Navbar ===== */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 65px;
      background: var(--primary-color);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      z-index: 1000;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
    }

    .navbar h1 {
      font-size: 22px;
      font-weight: 600;
      white-space: nowrap;
    }

    .menu-toggle {
      font-size: 24px;
      background: none;
      border: none;
      color: #fff;
      cursor: pointer;
      display: none;
    }

    /* ===== Profile Menu ===== */
    .profile-menu {
      position: relative;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .profile-icon {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: 0.3s;
    }

    .profile-icon i {
      color: var(--primary-color);
      font-size: 22px;
    }

    .profile-icon:hover {
      transform: scale(1.1);
      background: #f0f0f0;
    }

    .dropdown {
      position: absolute;
      top: 50px;
      right: 0;
      background: #fff;
      border-radius: 10px;
      box-shadow: var(--card-shadow);
      display: none;
      min-width: 160px;
      overflow: hidden;
      z-index: 2000;
    }

    .dropdown a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 15px;
      text-decoration: none;
      color: var(--text-color);
      font-size: 15px;
      transition: 0.3s;
    }

    .dropdown a:hover {
      background: var(--secondary-color);
      color: #fff;
    }

    .show {
      display: block;
    }

    /* ===== Sidebar ===== */
    .sidebar {
      width: var(--sidebar-width);
      background: #fff;
      position: fixed;
      top: 65px;
      left: 0;
      height: calc(100vh - 65px);
      padding-top: 20px;
      box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
      transition: 0.3s;
      z-index: 999;
    }

    .sidebar ul {
      list-style: none;
      padding: 0 15px;
    }

    .sidebar ul li {
      margin: 10px 0;
    }

    .sidebar ul li a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 15px;
      border-radius: 8px;
      color: var(--text-color);
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .sidebar ul li a i {
      color: var(--secondary-color);
    }

    .sidebar ul li a.active,
    .sidebar ul li a:hover {
      background: var(--secondary-color);
      color: #fff;
      box-shadow: 0 2px 8px rgba(108, 99, 255, 0.4);
    }

    .sidebar ul li a.active i,
    .sidebar ul li a:hover i {
      color: #fff;
    }

    /* ===== Main Content ===== */
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 90px 20px 30px;
      transition: 0.3s;
    }

    .main-content h2 {
      font-size: 26px;
      color: var(--primary-color);
      font-weight: 700;
      margin-bottom: 25px;
      border-left: 5px solid var(--secondary-color);
      padding-left: 10px;
    }

    /* ===== Cards ===== */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 50px;
    }

    .card {
      padding: 25px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      color: #fff;
      min-height: 140px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .card h2 {
      font-size: 34px;
      color: #ddd;
    }

    .card:nth-child(1) {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
    }

    .card:nth-child(2) {
      background: linear-gradient(135deg, #ff4160, #f86f8a);
    }

    .card:nth-child(3) {
      background: linear-gradient(135deg, #00b09b, #96c93d);
    }

    .card:nth-child(4) {
      background: linear-gradient(135deg, #fc4a1a, #f7b733);
    }

    .card:nth-child(5) {
      background: linear-gradient(135deg, #6c63ff, #4a41a8);
    }

    /* ===== Charts ===== */
    .charts-wrapper {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      justify-content: center;
      margin-bottom: 50px;
    }

    .chart-container {
      flex: 1 1 30%;
      max-width: 480px;
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
    }

    .chart-container h3 {
      margin-bottom: 15px;
      color: var(--primary-color);
    }

    /* ===== Recent Users ===== */
    .recent-sellers {
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
    }

    .recent-sellers h3 {
      color: var(--primary-color);
      margin-bottom: 15px;
    }

    .recent-sellers table {
      width: 100%;
      border-collapse: collapse;
    }

    .recent-sellers th,
    .recent-sellers td {
      padding: 10px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .recent-sellers th {
      background: var(--secondary-color);
      color: #fff;
    }

    .recent-sellers tr:hover {
      background: #f0f0ff;
    }

    /* ===== Responsive ===== */
    @media (max-width: 900px) {
      .main-content {
        margin-left: 0;
        padding-top: 90px;
      }

      .sidebar {
        left: -100%;
      }

      .sidebar.active {
        left: 0;
      }

      .menu-toggle {
        display: block;
      }


    }
  </style>
</head>

<body>
  <div class="navbar">
    <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
    <h1>অ্যাডমিন ড্যাশবোর্ড</h1>

    <div class="profile-menu">
      <div class="profile-icon" id="profileIcon">
        <i class="fas fa-user-circle"></i>
      </div>


      <div class="dropdown" id="dropdownMenu">
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
      </div>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> ড্যাশবোর্ড</a></li>
      <li><a href="category.php"><i class="fas fa-list"></i> ক্যাটেগরি</a></li>
      <li><a href="product.php"><i class="fas fa-box"></i> প্রোডাক্ট</a></li>
      <li><a href="banner.php"><i class="fas fa-image"></i> ব্যানার</a></li>
      <li><a href="users.php"><i class="fas fa-users"></i> ব্যবহারকারী</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> অর্ডার</a></li>
    </ul>
  </div>

  <div class="main-content">
    <h2>ড্যাশবোর্ড ওভারভিউ</h2>

    <div class="cards">
      <div class="card">
        <div class="card-content">
          <h2><?php echo $total_category; ?></h2><i class="fas fa-list-alt"></i>
        </div>
        <p>মোট ক্যাটেগরি</p>
      </div>
      <div class="card">
        <div class="card-content">
          <h2><?php echo $total_products; ?></h2><i class="fas fa-box"></i>
        </div>
        <p>মোট পণ্য</p>
      </div>
      <div class="card">
        <div class="card-content">
          <h2><?php echo $total_banner; ?></h2><i class="fas fa-image"></i>
        </div>
        <p>মোট ব্যানার</p>
      </div>
      <div class="card">
        <div class="card-content">
          <h2><?php echo $total_orders; ?></h2><i class="fas fa-shopping-cart"></i>
        </div>
        <p>মোট অর্ডার</p>
      </div>
      <div class="card">
        <div class="card-content">
          <h2><?php echo $total_user; ?></h2><i class="fas fa-users"></i>
        </div>
        <p>মোট ব্যবহারকারী</p>
      </div>
    </div>

    <div class="charts-wrapper">
      <div class="chart-container">
        <h3>সংখ্যা তুলনা</h3><canvas id="barChart"></canvas>
      </div>
      <div class="chart-container">
        <h3>শতকরা হার</h3><canvas id="pieChart"></canvas>
      </div>
      <div class="chart-container">
        <h3>বৃদ্ধি হার</h3><canvas id="lineChart"></canvas>
      </div>
    </div>

    <div class="recent-sellers">
      <h3>সাম্প্রতিক ব্যবহারকারী</h3>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>নাম</th>
            <th>ইমেইল</th>
            <th>যোগদানের তারিখ</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($recent_users_result && mysqli_num_rows($recent_users_result) > 0) {
            while ($user = mysqli_fetch_assoc($recent_users_result)) {
              echo "<tr>
                    <td>{$user['id']}</td>
                    <td>{$user['full_name']}</td>
                    <td>{$user['email']}</td>
                    <td>{$user['created_at']}</td>
                  </tr>";
            }
          } else {
            echo "<tr><td colspan='4' style='text-align:center'>কোনো ব্যবহারকারী পাওয়া যায়নি</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    // Chart.js
    const chartLabels = ['ক্যাটেগরি', 'পণ্য', 'অর্ডার', 'ব্যবহারকারী'];
    const chartData = [<?php echo $total_category; ?>, <?php echo $total_products; ?>, <?php echo $total_orders; ?>, <?php echo $total_user; ?>];
    const chartColors = ['#1e3c72', '#f86f8a', '#fc4a1a', '#6c63ff'];

    new Chart(document.getElementById('barChart'), {
      type: 'bar',
      data: { labels: chartLabels, datasets: [{ data: chartData, backgroundColor: chartColors, borderRadius: 8 }] },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('pieChart'), {
      type: 'doughnut',
      data: { labels: chartLabels, datasets: [{ data: chartData, backgroundColor: chartColors }] },
      options: { plugins: { legend: { position: 'bottom' } } }
    });

    const ctx = document.getElementById('lineChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(108,99,255,0.5)');
    gradient.addColorStop(1, 'rgba(108,99,255,0.05)');
    new Chart(ctx, {
      type: 'line',
      data: { labels: chartLabels, datasets: [{ label: 'বৃদ্ধি হার', data: chartData, borderColor: '#6c63ff', backgroundColor: gradient, fill: true, tension: 0.4 }] },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    // Sidebar toggle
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