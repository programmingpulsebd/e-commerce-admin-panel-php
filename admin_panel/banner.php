<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}
include 'includes/config.php';

$success = $error = "";

// Add Banner
if (isset($_POST['add'])) {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $link = mysqli_real_escape_string($conn, $_POST['link']);
  $status = isset($_POST['status']) ? 1 : 0;

  $image = "";
  if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, $allowed_ext)) {
      $image = time() . '_' . $_FILES['image']['name'];
      move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
    } else {
      $error = "ছবির ফরম্যাট jpg, jpeg, png বা gif হতে হবে!";
    }
  }

  if (!$error) {
    $sql = "INSERT INTO banner (title, link, status, image) VALUES ('$title','$link','$status','$image')";
    if (mysqli_query($conn, $sql)) {
      $success = "Banner সফলভাবে যোগ করা হয়েছে!";
      header("Refresh:1");
    } else {
      $error = "Banner যোগ করা যায়নি!";
    }
  }
}

// Delete Banner
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $res = mysqli_query($conn, "SELECT image FROM banner WHERE id=$id");
  if ($res && mysqli_num_rows($res)) {
    $row = mysqli_fetch_assoc($res);
    if ($row['image'] && file_exists('uploads/' . $row['image'])) {
      unlink('uploads/' . $row['image']);
    }
    mysqli_query($conn, "DELETE FROM banner WHERE id=$id");
    $success = "Banner সফলভাবে মুছে ফেলা হয়েছে!";
    header("Location: banner.php");
    exit;
  }
}

// Fetch Banner List
$banners = mysqli_query($conn, "SELECT * FROM banner ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="bn">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Banner Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #4a41a8;
      --secondary-color: #6c63ff;
      --text-color: #333;
      --light-bg: #f5f7fa;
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

    /* ===== Form Card ===== */
    .form-card {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      margin-bottom: 30px;
    }

    .form-card label {
      font-weight: 500;
    }

    .form-card input,
    .form-card button {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      margin-bottom: 10px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 14px;
    }

    .form-card button {
      background: var(--secondary-color);
      color: #fff;
      border: none;
      cursor: pointer;
    }

    .form-card button:hover {
      background: var(--primary-color);
    }

    /* ===== Banner Table ===== */
    .banner-table {
      width: 100%;
      border-collapse: collapse;
    }

    .banner-table thead {
      display: none;
    }

    .banner-table tbody tr {
      display: block;
      margin-bottom: 15px;
      background: #fff;
      border-radius: 10px;
      box-shadow: var(--card-shadow);
      padding: 10px;
    }

    .banner-table td {
      display: flex;
      justify-content: space-between;
      padding: 10px;
      border-bottom: 1px solid #eee;
    }

    .banner-table td::before {
      content: attr(data-label);
      font-weight: 600;
      color: var(--secondary-color);
    }

    .banner-table img {
      border-radius: 5px;
      width: 80px;
    }

    .action-btn {
      padding: 5px 10px;
      border: none;
      border-radius: 5px;
      color: #fff;
      cursor: pointer;
      font-size: 13px;
      margin-right: 5px;
    }

    .edit-btn {
      background: #28a745;
    }

    .delete-btn {
      background: #dc3545;
    }

    /* ===== Toast ===== */
    .toast {
      position: fixed;
      bottom: 30px;
      right: 20px;
      padding: 15px 20px;
      border-radius: 8px;
      background: #333;
      color: #fff;
      opacity: 0;
      transform: translateY(20px);
      transition: 0.5s;
      z-index: 10000;
    }

    .toast.show {
      opacity: 1;
      transform: translateY(0);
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
  <!-- Navbar -->
  <div class="navbar">
    <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
    <h1>ব্যানার ম্যানেজমেন্ট</h1>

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
      <li><a href="banner.php" class="active"><i class="fas fa-image"></i> ব্যানার</a></li>
      <li><a href="users.php"><i class="fas fa-users"></i> ব্যবহারকারী</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> অর্ডার</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2>নতুন ব্যানার যোগ করুন</h2>
    <div class="form-card">
      <form method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" required>
        <label>Link:</label>
        <input type="text" name="link">
        <label>Status:</label>
        <input type="checkbox" name="status"> Active
        <label>Image:</label>
        <input type="file" name="image" accept="image/*">
        <button type="submit" name="add">Add Banner</button>
      </form>
    </div>

    <table class="banner-table">
      <tbody>
        <?php
        if ($banners && mysqli_num_rows($banners) > 0) {
          while ($row = mysqli_fetch_assoc($banners)) {
            echo '<tr>';
            echo '<td data-label="ID">' . $row['id'] . '</td>';
            echo '<td data-label="Title">' . $row['title'] . '</td>';
            echo '<td data-label="Link">' . $row['link'] . '</td>';
            echo '<td data-label="Status">' . ($row['status'] ? 'Active' : 'Inactive') . '</td>';
            echo '<td data-label="Image">' . ($row['image'] ? '<img src="uploads/' . $row['image'] . '">' : '-') . '</td>';
            echo '<td data-label="Actions">
              <a href="edit_banner.php?id=' . $row['id'] . '" class="action-btn edit-btn"><i class="fas fa-edit"></i></a>
              <a href="?delete=' . $row['id'] . '" class="action-btn delete-btn" onclick="return confirm(\'Are you sure?\');"><i class="fas fa-trash"></i></a>
            </td>';
            echo '</tr>';
          }
        } else {
          echo '<tr><td colspan="6" style="text-align:center;">কোনো Banner পাওয়া যায়নি</td></tr>';
        }
        ?>
      </tbody>
    </table>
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

    function showToast(message, type = 'success') {
      const toast = document.getElementById('toast');
      toast.innerText = message;
      toast.style.background = (type === 'success') ? '#28a745' : '#dc3545';
      toast.classList.add('show');
      setTimeout(() => toast.classList.remove('show'), 3000);
    }

    <?php if ($success)
      echo "showToast('$success','success');"; ?>
    <?php if ($error)
      echo "showToast('$error','error');"; ?>
  </script>
</body>

</html>