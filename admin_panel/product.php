<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}
include 'includes/config.php';

// Products
$products_result = mysqli_query($conn, "SELECT * FROM product ORDER BY id DESC");
// Categories
$categories_result = mysqli_query($conn, "SELECT * FROM category ORDER BY name ASC");

$success = $error = "";
if (isset($_POST['add'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $price = mysqli_real_escape_string($conn, $_POST['price']);
  $discount_price = mysqli_real_escape_string($conn, $_POST['discount_price']);
  $stock = mysqli_real_escape_string($conn, $_POST['stock']);
  $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
  $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);

  $image = "";
  if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
    $image = time() . '_' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image);
  }

  $sql = "INSERT INTO product (name, description, price, discount_price, stock, category_id, category_name, image) 
          VALUES ('$name','$description','$price','$discount_price','$stock','$category_id','$category_name','$image')";
  if (mysqli_query($conn, $sql)) {
    $success = "✅ পণ্য সফলভাবে যোগ করা হয়েছে!";
    header("Refresh:1");
  } else {
    $error = "❌ পণ্য যোগ করা যায়নি!";
  }
}
?>

<!DOCTYPE html>
<html lang="bn">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>পণ্য ব্যবস্থাপনা - অ্যাডমিন ড্যাশবোর্ড</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root {
      --primary-color: #4a41a8;
      --secondary-color: #6c63ff;
      --light-bg: #f5f7fa;
      --text-color: #333;
      --sidebar-width: 250px;
      --card-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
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
      background: var(--primary-color);
      color: #fff;
      height: 65px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
    }

    .navbar h1 {
      font-size: 22px;
      font-weight: 600;
    }

    .menu-toggle {
      background: none;
      border: none;
      color: #fff;
      font-size: 24px;
      cursor: pointer;
      display: none;
    }

    /* Profile */
    .profile-menu {
      position: relative;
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
      z-index: 2000;
    }

    .dropdown a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 15px;
      text-decoration: none;
      color: var(--text-color);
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
      position: fixed;
      top: 65px;
      left: 0;
      width: var(--sidebar-width);
      height: calc(100vh - 65px);
      background: #fff;
      box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
      transition: 0.3s;
      z-index: 900;
    }

    .sidebar ul {
      list-style: none;
      padding: 15px;
    }

    .sidebar ul li {
      margin: 10px 0;
    }

    .sidebar ul li a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 15px;
      text-decoration: none;
      color: var(--text-color);
      border-radius: 8px;
      font-weight: 500;
      transition: 0.3s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background: var(--secondary-color);
      color: #fff;
      box-shadow: 0 3px 10px rgba(108, 99, 255, 0.3);
    }

    .sidebar ul li a i {
      font-size: 18px;
      color: var(--secondary-color);
    }

    .sidebar ul li a.active i,
    .sidebar ul li a:hover i {
      color: #fff;
    }

    /* Main */
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 100px 25px 40px;
      transition: 0.3s;
    }

    .main-content h2 {
      color: var(--primary-color);
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 25px;
      border-left: 5px solid var(--secondary-color);
      padding-left: 12px;
    }

    /* Form */
    .form-card {
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      margin-bottom: 40px;
    }

    .form-card h3 {
      color: var(--primary-color);
      border-left: 4px solid var(--secondary-color);
      padding-left: 10px;
      margin-bottom: 20px;
    }

    .form-card input,
    .form-card select,
    .form-card textarea {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ddd;
      margin-bottom: 15px;
      font-size: 15px;
    }

    .form-card button {
      background: var(--secondary-color);
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .form-card button:hover {
      background: var(--primary-color);
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      box-shadow: var(--card-shadow);
    }

    th {
      background: var(--secondary-color);
      color: #fff;
      text-align: left;
      padding: 12px;
    }

    td {
      padding: 12px;
      border-bottom: 1px solid #eee;
    }

    td img {
      border-radius: 5px;
    }

    .action-btn {
      padding: 5px 10px;
      border: none;
      border-radius: 5px;
      color: #fff;
      cursor: pointer;
      font-size: 13px;
    }

    .edit-btn {
      background: #28a745;
    }

    .delete-btn {
      background: #dc3545;
    }

    /* Toast */
    .toast {
      position: fixed;
      top: 20px;
      right: 20px;
      background: #333;
      color: #fff;
      padding: 15px 20px;
      border-radius: 8px;
      opacity: 0;
      transform: translateY(-20px);
      transition: 0.5s;
      z-index: 2000;
    }

    .toast.show {
      opacity: 1;
      transform: translateY(0);
    }

    /* Responsive */
    @media(max-width:768px) {
      .menu-toggle {
        display: block;
      }

      .sidebar {
        left: -250px;
      }

      .sidebar.active {
        left: 0;
      }

      .main-content {
        margin-left: 0;
        padding: 90px 20px;
      }

      table,
      thead,
      tbody,
      th,
      td,
      tr {
        display: block;
      }

      thead {
        display: none;
      }

      tr {
        margin-bottom: 15px;
        background: #fff;
        border-radius: 8px;
        padding: 10px;
        box-shadow: var(--card-shadow);
      }

      td {
        padding-left: 50%;
        position: relative;
        text-align: right;
      }

      td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        color: var(--secondary-color);
        font-weight: 600;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <div class="navbar">
    <button class="menu-toggle"><i class="fas fa-bars"></i></button>
    <h1>অ্যাডমিন ড্যাশবোর্ড - পণ্য</h1>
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
  <div class="sidebar">
    <ul>
      <li><a href="dashboard.php"><i class="fas fa-home"></i> ড্যাশবোর্ড</a></li>
      <li><a href="category.php"><i class="fas fa-list"></i> ক্যাটেগরি</a></li>
      <li><a href="product.php" class="active"><i class="fas fa-box"></i> প্রোডাক্ট</a></li>
      <li><a href="banner.php"><i class="fas fa-image"></i> ব্যানার</a></li>
      <li><a href="users.php"><i class="fas fa-users"></i> ব্যবহারকারী</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> অর্ডার</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> লগআউট</a></li>
    </ul>
  </div>

  <!-- Main -->
  <div class="main-content">
    <h2>পণ্য যোগ ও তালিকা</h2>

    <div class="form-card">
      <h3>নতুন পণ্য যোগ করুন</h3>
      <form method="POST" enctype="multipart/form-data">
        <label>পণ্যের নাম:</label>
        <input type="text" name="name" required>

        <label>বর্ণনা:</label>
        <textarea name="description" rows="3"></textarea>

        <label>মূল্য:</label>
        <input type="number" step="0.01" name="price" required>

        <label>ডিসকাউন্ট মূল্য:</label>
        <input type="number" step="0.01" name="discount_price">

        <label>স্টক:</label>
        <input type="number" name="stock" required>

        <label>ক্যাটেগরি:</label>
        <select name="category_id" required
          onchange="this.form.category_name.value=this.options[this.selectedIndex].text;">
          <option value="">-- নির্বাচন করুন --</option>
          <?php while ($cat = mysqli_fetch_assoc($categories_result)) {
            echo '<option value="' . $cat['id'] . '">' . $cat['name'] . '</option>';
          } ?>
        </select>
        <input type="hidden" name="category_name">

        <label>ছবি:</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="add">পণ্য যোগ করুন</button>
      </form>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>নাম</th>
          <th>মূল্য</th>
          <th>ডিসকাউন্ট</th>
          <th>স্টক</th>
          <th>ক্যাটেগরি</th>
          <th>ছবি</th>
          <th>প্রক্রিয়া</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($products_result && mysqli_num_rows($products_result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($products_result)): ?>
            <tr>
              <td data-label="ID"><?= $row['id'] ?></td>
              <td data-label="নাম"><?= $row['name'] ?></td>
              <td data-label="মূল্য"><?= $row['price'] ?></td>
              <td data-label="ডিসকাউন্ট"><?= $row['discount_price'] ?: '-' ?></td>
              <td data-label="স্টক"><?= $row['stock'] ?></td>
              <td data-label="ক্যাটেগরি"><?= $row['category_name'] ?></td>
              <td data-label="ছবি"><?= $row['image'] ? '<img src="uploads/' . $row['image'] . '" width="50">' : '-' ?></td>
              <td data-label="প্রক্রিয়া">
                <a href="edit_product.php?id=<?= $row['id'] ?>" class="action-btn edit-btn"><i class="fas fa-edit"></i></a>
                <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('আপনি কি নিশ্চিত?');"
                  class="action-btn delete-btn"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" style="text-align:center;">কোনো পণ্য পাওয়া যায়নি</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div id="toast" class="toast"></div>

  <script>
    // Sidebar toggle
    const toggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    toggle.addEventListener('click', () => sidebar.classList.toggle('active'));

    // Profile dropdown
    const profileIcon = document.getElementById('profileIcon');
    const dropdownMenu = document.getElementById('dropdownMenu');
    profileIcon.addEventListener('click', () => dropdownMenu.classList.toggle('show'));
    window.addEventListener('click', (e) => {
      if (!profileIcon.contains(e.target)) dropdownMenu.classList.remove('show');
    });

    // Toast
    function showToast(message, type) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.style.background = (type === 'success') ? '#28a745' : '#dc3545';
      toast.classList.add('show');
      setTimeout(() => toast.classList.remove('show'), 3000);
    }

    <?php if ($success): ?> showToast("<?= $success ?>", 'success'); <?php endif; ?>
    <?php if ($error): ?> showToast("<?= $error ?>", 'error'); <?php endif; ?>
  </script>
</body>

</html>