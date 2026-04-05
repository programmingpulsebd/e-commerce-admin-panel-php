<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}
include 'includes/config.php';

$success = $error = "";

// Banner ID
if (!isset($_GET['id'])) {
  header("Location: banner.php");
  exit;
}
$id = intval($_GET['id']);

// Fetch existing banner
$res = mysqli_query($conn, "SELECT * FROM banner WHERE id=$id");
if (!$res || mysqli_num_rows($res) == 0) {
  header("Location: banner.php");
  exit;
}
$banner = mysqli_fetch_assoc($res);

// Update Banner
if (isset($_POST['update'])) {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $link = mysqli_real_escape_string($conn, $_POST['link']);
  $status = isset($_POST['status']) ? 1 : 0;

  $image = $banner['image'];
  if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, $allowed_ext)) {
      if ($banner['image'] && file_exists('uploads/' . $banner['image'])) {
        unlink('uploads/' . $banner['image']);
      }
      $image = time() . '_' . $_FILES['image']['name'];
      move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
    } else {
      $error = "ছবির ফরম্যাট jpg, jpeg, png বা gif হতে হবে!";
    }
  }

  if (!$error) {
    $sql = "UPDATE banner SET title='$title', link='$link', status='$status', image='$image' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
      $success = "Banner সফলভাবে আপডেট হয়েছে!";
      header("Location: banner.php");
      exit;
    } else {
      $error = "Banner আপডেট করা যায়নি!";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="bn">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Banner - Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #4a41a8;
      --secondary-color: #6c63ff;
      --light-bg: #f5f7fa;
      --text-color: #333;
      --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
      --sidebar-width: 260px;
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
      line-height: 1.6;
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
      padding: 0 25px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
      z-index: 1000;
    }

    .navbar h1 {
      font-size: 22px;
      font-weight: 600;
      letter-spacing: 0.5px;
      white-space: nowrap;
    }

    .menu-toggle {
      display: none;
      font-size: 26px;
      background: none;
      border: none;
      color: #fff;
      cursor: pointer;
    }

    /* Profile Menu */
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

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-width);
      background: #fff;
      position: fixed;
      top: 65px;
      left: 0;
      height: calc(100vh-65px);
      padding-top: 20px;
      transition: 0.3s;
      box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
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
      transition: 0.2s;
    }

    .sidebar ul li a i {
      font-size: 18px;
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
      padding: 100px 30px 30px;
      transition: 0.3s;
      min-height: 100vh;
    }

    .main-content h2 {
      font-size: 30px;
      color: var(--primary-color);
      font-weight: 700;
      margin-bottom: 30px;
      border-left: 5px solid var(--secondary-color);
      padding-left: 15px;
    }

    /* Form Card */
    .form-card {
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      margin-bottom: 40px;
    }

    .form-card h3 {
      margin-bottom: 15px;
      color: var(--primary-color);
      border-left: 4px solid var(--secondary-color);
      padding-left: 10px;
    }

    .form-card label {
      font-weight: 500;
    }

    .form-card input,
    .form-card textarea,
    .form-card select,
    .form-card button {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 14px;
    }

    .form-card button {
      width: auto;
      background: var(--secondary-color);
      color: #fff;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .form-card button:hover {
      background: var(--primary-color);
    }

    /* Toast */
    .toast {
      visibility: hidden;
      min-width: 250px;
      margin-left: -125px;
      background-color: #333;
      color: #fff;
      text-align: center;
      border-radius: 8px;
      padding: 15px;
      position: fixed;
      z-index: 10000;
      left: 50%;
      bottom: 30px;
      font-size: 16px;
      opacity: 0;
      transition: opacity 0.5s, bottom 0.5s;
    }

    .toast.show {
      visibility: visible;
      opacity: 1;
      bottom: 50px;
    }

    /* Responsive */
    @media(max-width:768px) {
      .main-content {
        margin-left: 0;
        padding: 90px 20px;
      }
    }

    @media(max-width:576px) {
      .menu-toggle {
        display: block;
      }

      .sidebar {
        left: -260px;
      }

      .sidebar.active {
        left: 0;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <div class="navbar">
    <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
    <h1>ব্যানার সম্পাদনা করুন</h1>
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
      <li><a href="add_product.php"><i class="fas fa-box"></i> প্রোডাক্ট</a></li>
      <li><a href="banner.php" class="active"><i class="fas fa-image"></i> ব্যানার</a></li>
      <li><a href="users.php"><i class="fas fa-users"></i> ব্যবহারকারী</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> অর্ডার</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> লগআউট</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2>ব্যানার সম্পাদনা</h2>
    <div class="form-card">
      <h3>আপডেট ব্যানার</h3>
      <form action="" method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo $banner['title']; ?>" required>
        <label>Link:</label>
        <input type="text" name="link" value="<?php echo $banner['link']; ?>">
        <label>Status:</label>
        <input type="checkbox" name="status" <?php if ($banner['status'])
          echo 'checked'; ?>> Active
        <label>Current Image:</label>
        <?php if ($banner['image'] && file_exists('uploads/' . $banner['image'])): ?>
          <img src="uploads/<?php echo $banner['image']; ?>" width="150">
        <?php else: ?>
          <p>No Image</p>
        <?php endif; ?>
        <label>Change Image:</label>
        <input type="file" name="image" accept="image/*">
        <button type="submit" name="update">আপডেট ব্যানার</button>
      </form>
    </div>
  </div>

  <script>
    // Sidebar toggle
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    menuToggle.addEventListener('click', () => sidebar.classList.toggle('active'));

    // Profile dropdown
    const profileIcon = document.getElementById('profileIcon');
    const dropdownMenu = document.getElementById('dropdownMenu');
    profileIcon.addEventListener('click', () => dropdownMenu.classList.toggle('show'));
    window.addEventListener('click', (e) => { if (!profileIcon.contains(e.target)) dropdownMenu.classList.remove('show'); });

    // Toast notifications
    function showToast(message, type = 'success') {
      let toast = document.createElement('div');
      toast.className = 'toast';
      toast.innerText = message;
      toast.style.backgroundColor = (type === 'success') ? '#28a745' : '#dc3545';
      document.body.appendChild(toast);
      setTimeout(() => toast.classList.add('show'), 100);
      setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => document.body.removeChild(toast), 500);
      }, 3000);
    }
    <?php if ($success) {
      echo "showToast('" . $success . "','success');";
    } ?>
    <?php if ($error) {
      echo "showToast('" . $error . "','error');";
    } ?>
  </script>

</body>

</html>