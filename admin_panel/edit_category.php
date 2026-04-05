<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}
include 'includes/config.php';

$id = intval($_GET['id']);
$category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM category WHERE id='$id'"));
if (!$category) {
  header("Location: category.php");
  exit;
}

if (isset($_POST['update'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  if (mysqli_query($conn, "UPDATE category SET name='$name' WHERE id='$id'")) {
    $success = "✅ ক্যাটেগরি সফলভাবে আপডেট হয়েছে!";
  } else {
    $error = "❌ আপডেট ব্যর্থ হয়েছে!";
  }
}
?>

<!DOCTYPE html>
<html lang="bn">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ক্যাটেগরি এডিট | Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

    /* Navbar */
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
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
      z-index: 1000;
    }

    .navbar h1 {
      font-size: 22px;
      font-weight: 600;
    }

    .menu-toggle {
      font-size: 24px;
      background: none;
      border: none;
      color: #fff;
      cursor: pointer;
      display: none;
    }

    /* Profile Menu */
    .profile-menu {
      position: relative;
      display: flex;
      align-items: center;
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
    }

    .profile-icon i {
      color: var(--primary-color);
      font-size: 22px;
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

    /* Sidebar */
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

    /* Main Content */
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 90px 25px 30px;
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

    /* Form Card */
    .form-card {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      max-width: 600px;
      margin: auto;
    }

    .form-card label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: var(--primary-color);
    }

    .form-card input[type="text"],
    .form-card input[type="submit"] {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin: 10px 0;
      font-size: 16px;
    }

    .form-card input[type="submit"] {
      background: var(--secondary-color);
      color: #fff;
      border: none;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }

    .form-card input[type="submit"]:hover {
      background: var(--primary-color);
    }

    /* Toast */
    .toast {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 15px 20px;
      border-radius: 8px;
      color: #fff;
      font-weight: 600;
      z-index: 2000;
      opacity: 0;
      transform: translateY(-20px);
      transition: 0.5s;
    }

    .toast.show {
      opacity: 1;
      transform: translateY(0);
    }

    .toast.success {
      background: #28a745;
    }

    .toast.error {
      background: #dc3545;
    }

    @media(max-width: 900px) {
      .sidebar {
        left: -100%;
      }

      .sidebar.active {
        left: 0;
      }

      .menu-toggle {
        display: block;
      }

      .main-content {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <div class="navbar">
    <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
    <h1>ক্যাটেগরি এডিট</h1>
    <div class="profile-menu">
      <div class="profile-icon" id="profileIcon">
        <i class="fas fa-user-circle"></i>
      </div>
      <div class="dropdown" id="dropdownMenu">
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> লগআউট</a>
      </div>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="dashboard.php"><i class="fas fa-home"></i> ড্যাশবোর্ড</a></li>
      <li><a href="category.php" class="active"><i class="fas fa-list"></i> ক্যাটেগরি</a></li>
      <li><a href="product.php"><i class="fas fa-box"></i> প্রোডাক্ট</a></li>
      <li><a href="banner.php"><i class="fas fa-image"></i> ব্যানার</a></li>
      <li><a href="users.php"><i class="fas fa-users"></i> ব্যবহারকারী</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> অর্ডার</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2>ক্যাটেগরি এডিট করুন</h2>
    <div class="form-card">
      <form method="POST">
        <label>ক্যাটেগরি নাম:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
        <input type="submit" name="update" value="আপডেট করুন">
      </form>
    </div>
  </div>

  <div id="toast" class="toast"></div>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    menuToggle.addEventListener('click', () => sidebar.classList.toggle('active'));

    const profileIcon = document.getElementById('profileIcon');
    const dropdownMenu = document.getElementById('dropdownMenu');
    profileIcon.addEventListener('click', () => dropdownMenu.classList.toggle('show'));
    window.addEventListener('click', (e) => {
      if (!profileIcon.contains(e.target)) dropdownMenu.classList.remove('show');
    });

    function showToast(message, type) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.className = 'toast show ' + type;
      setTimeout(() => toast.className = 'toast', 3000);
    }

    <?php if (isset($success)) { ?> showToast("<?php echo $success; ?>", 'success'); <?php } ?>
    <?php if (isset($error)) { ?> showToast("<?php echo $error; ?>", 'error'); <?php } ?>
  </script>

</body>

</html>