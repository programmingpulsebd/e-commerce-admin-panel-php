<?php
session_start();
include '../admin_panel/includes/config.php';

if (!isset($_SESSION['seller_id'])) {
  header("Location: login.php");
  exit;
}

$seller_id = $_SESSION['seller_id'];

// Fetch seller info
$seller_query = mysqli_query($conn, "SELECT * FROM seller_user WHERE id='$seller_id'");
$seller = mysqli_fetch_assoc($seller_query);

$seller_name = $seller['name'];
$seller_email = $seller['email'];
$seller_phone = $seller['phone'];
$seller_shop = $seller['shop_name'];
$seller_image = $seller['shop_image'] ?? 'default.png';
$seller_address = $seller['address'] ?? 'N/A';

// Counts
$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products WHERE seller_id='$seller_id'"));
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE seller_id='$seller_id'"));

// Total sales
$total_sales = 0;
$result = mysqli_query($conn, "SELECT SUM(total_amount) as sales FROM orders WHERE seller_id='$seller_id'");
if ($result) {
  $row = mysqli_fetch_assoc($result);
  if ($row && isset($row['sales'])) {
    $total_sales = $row['sales'];
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Hind Siliguri', sans-serif;
    }

    body {
      background: #f5f7fa;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #6a11cb, #2575fc);
      color: #fff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      width: 100%;
      z-index: 1000;
      top: 0;
    }

    .navbar h1 {
      font-size: 22px;
    }

    .menu-btn {
      display: none;
      font-size: 22px;
      cursor: pointer;
    }

    .profile-dropdown {
      position: relative;
    }

    .profile-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
      cursor: pointer;
    }

    .dropdown-menu {
      display: none;
      position: absolute;
      right: 0;
      top: 50px;
      background: #fff;
      color: #333;
      min-width: 200px;
      border-radius: 10px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      z-index: 1001;
    }

    .dropdown-menu a {
      display: block;
      padding: 12px 15px;
      text-decoration: none;
      color: #333;
      transition: 0.3s;
    }

    .dropdown-menu a:hover {
      background: #f2f2f2;
    }

    .profile-info {
      padding: 15px;
      border-bottom: 1px solid #eee;
      text-align: center;
    }

    .profile-info img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 10px;
    }

    .profile-info h3 {
      margin-bottom: 5px;
      font-size: 18px;
    }

    .profile-info p {
      font-size: 14px;
      color: #555;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: linear-gradient(180deg, #6a11cb, #2575fc);
      color: #fff;
      position: fixed;
      top: 60px;
      left: 0;
      height: calc(100vh - 60px);
      padding-top: 20px;
      transition: all 0.3s;
      border-radius: 0 15px 15px 0;
      z-index: 999;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li {
      margin: 12px 0;
    }

    .sidebar ul li a {
      color: #fff;
      text-decoration: none;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      border-radius: 8px;
      transition: 0.3s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background: rgba(255, 255, 255, 0.25);
    }

    /* Main Content */
    .main-content {
      margin-left: 220px;
      padding: 100px 30px 30px;
      min-height: 100vh;
      transition: margin-left 0.3s;
    }

    .main-content h2 {
      text-align: center;
      margin-bottom: 40px;
      color: #333;
    }

    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
      justify-items: center;
    }

    .card {
      background: #fff;
      padding: 25px 20px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: 0.3s;
      width: 100%;
      max-width: 280px;
    }

    .card i {
      font-size: 36px;
      margin-bottom: 15px;
      color: #6a11cb;
    }

    .card h2 {
      font-size: 36px;
      margin-bottom: 8px;
      color: #333;
    }

    .card p {
      font-size: 16px;
      font-weight: 600;
      color: #555;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    /* Profile Card */
    .profile-card {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      max-width: 300px;
      margin: auto;
      margin-bottom: 30px;
    }

    .profile-card img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 10px;
    }

    .profile-card h3 {
      font-size: 22px;
      color: #333;
      margin-bottom: 5px;
    }

    .profile-card p {
      font-size: 14px;
      color: #555;
      margin-bottom: 5px;
    }

    .logout-btn {
      display: block;
      width: 150px;
      margin: 20px auto;
      padding: 10px 0;
      background: #2575fc;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      text-align: center;
      text-decoration: none;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background: #6a11cb;
    }

    /* Responsive */
    @media(max-width:768px) {
      .sidebar {
        left: -240px;
      }

      .main-content {
        margin-left: 0;
        padding: 100px 20px 20px;
      }

      .menu-btn {
        display: block;
        color: #fff;
      }
    }
  </style>
</head>

<body>

  <div class="navbar">
    <span class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></span>
    <h1>Seller Dashboard</h1>
    <div class="profile-dropdown">
      <img src="uploads/shop/<?php echo $seller_image; ?>" alt="Profile" class="profile-icon"
        onclick="toggleDropdown()">
      <div id="dropdown-menu" class="dropdown-menu">
        <div class="profile-info">
          <img src="uploads/shop/<?php echo $seller_image; ?>" alt="Profile">
          <h3><?php echo $seller_name; ?></h3>
          <p>Email: <?php echo $seller_email; ?></p>
          <p>Phone: <?php echo $seller_phone; ?></p>
        </div>
        <a href="profile.php">Edit Profile</a>
        <a href="logout.php">Logout</a>
      </div>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="seller_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
      <li><a href="products.php"><i class="fas fa-box"></i> Banner</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
      <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
    </ul>
  </div>

  <div class="main-content">
    <h2>Welcome, <?php echo $seller_name; ?></h2>
    <div class="cards">


      <div class="card">
        <i class="fas fa-box"></i>
        <h2><?php echo $total_products; ?></h2>
        <p>Total Products</p>
      </div>

      <div class="card">
        <i class="fas fa-box"></i>
        <h2><?php echo $total_products; ?></h2>
        <p>Total Banner</p>
      </div>

      <div class="card">
        <i class="fas fa-shopping-cart"></i>
        <h2><?php echo $total_orders; ?></h2>
        <p>Total Orders</p>
      </div>

      <div class="card">
        <i class="fas fa-dollar-sign"></i>
        <h2><?php echo $total_sales ? $total_sales : 0; ?></h2>
        <p>Total Sales</p>
      </div>
    </div>

    <div class="profile-card">
      <img src="uploads/shop/<?php echo $seller_image; ?>" alt="Shop Image">
      <h3><?php echo $seller_name; ?></h3>
      <p>Shop: <?php echo $seller_shop; ?></p>
      <p>Email: <?php echo $seller_email; ?></p>
      <p>Phone: <?php echo $seller_phone; ?></p>
      <p>Address: <?php echo $seller_address; ?></p>
      <a href="profile.php" class="logout-btn">Edit Profile</a>
    </div>
  </div>

  <script>
    function toggleDropdown() {
      const menu = document.getElementById('dropdown-menu');
      menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }
    window.onclick = function (event) {
      if (!event.target.matches('.profile-icon')) {
        const dropdowns = document.getElementsByClassName("dropdown-menu");
        for (let i = 0; i < dropdowns.length; i++) { dropdowns[i].style.display = 'none'; }
      }
    }
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.style.left = (sidebar.style.left === '0px') ? '-240px' : '0px';
    }
  </script>

</body>

</html>