<?php
session_start();
include '../admin_panel/includes/config.php';

if (!isset($_SESSION['seller_id'])) {
  header("Location: login.php");
  exit;
}

$seller_id = $_SESSION['seller_id'];

// Fetch seller info
$result = mysqli_query($conn, "SELECT * FROM seller_user WHERE id='$seller_id'");
$seller = mysqli_fetch_assoc($result);

// Initialize variables
$name = $seller['name'];
$email = $seller['email'];
$phone = $seller['phone'];
$shop_name = $seller['shop_name'];
$shop_image = $seller['shop_image'] ?? 'default.png';
$address = $seller['address'] ?? '';

// Handle form submission
$success = $error = '';

if (isset($_POST['update_profile'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $shop_name = mysqli_real_escape_string($conn, $_POST['shop_name']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);

  // Handle image upload
  if (isset($_FILES['shop_image']) && $_FILES['shop_image']['name'] != '') {
    $target_dir = "uploads/shop/";
    if (!is_dir($target_dir))
      mkdir($target_dir, 0755, true);

    $image_name = time() . '_' . basename($_FILES['shop_image']['name']);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES['shop_image']['tmp_name'], $target_file)) {
      $shop_image = $image_name;
    } else {
      $error = "Failed to upload image.";
    }
  }

  if (!$error) {
    $update_query = "UPDATE seller_user SET 
            name='$name',
            email='$email',
            phone='$phone',
            shop_name='$shop_name',
            shop_image='$shop_image',
            address='$address'
            WHERE id='$seller_id'";

    if (mysqli_query($conn, $update_query)) {
      $success = "Profile updated successfully!";
      // Update session variables
      $_SESSION['seller_name'] = $name;
      $_SESSION['shop_image'] = $shop_image;
      $_SESSION['seller_email'] = $email;
      $_SESSION['seller_phone'] = $phone;
      $_SESSION['seller_shop'] = $shop_name;
    } else {
      $error = "Database update failed!";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>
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

    .sidebar ul li a:hover {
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
      margin-bottom: 20px;
    }

    .container {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      margin: auto;
    }

    input[type=text],
    input[type=email],
    input[type=file],
    textarea {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      background: #2575fc;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background: #6a11cb;
    }

    img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 10px;
    }

    .success {
      color: green;
      margin-bottom: 10px;
    }

    .error {
      color: red;
      margin-bottom: 10px;
    }

    @media(max-width:768px) {
      .menu-btn {
        display: block;
        color: #fff;
      }

      .sidebar {
        left: -240px;
      }

      .main-content {
        margin-left: 0;
        padding: 100px 20px 20px;
      }
    }
  </style>
</head>

<body>

  <div class="navbar">
    <span class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></span>
    <h1>Seller Dashboard</h1>
    <div class="profile-dropdown">
      <img src="uploads/shop/<?php echo $shop_image; ?>" alt="Profile" class="profile-icon" onclick="toggleDropdown()">
      <div id="dropdown-menu" class="dropdown-menu">
        <div class="profile-info">
          <img src="uploads/shop/<?php echo $shop_image; ?>" alt="Profile">
          <h3><?php echo $_SESSION['seller_name']; ?></h3>
          <p><?php echo $_SESSION['seller_email'] ?? 'N/A'; ?></p>
        </div>
        <a href="profile.php">Edit Profile</a>
        <a href="logout.php">Logout</a>
      </div>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="seller_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
      <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Profile</a></li>
    </ul>
  </div>

  <div class="main-content">
    <h2>Edit Profile</h2>
    <div class="container">
      <?php if ($success)
        echo "<p class='success'>$success</p>"; ?>
      <?php if ($error)
        echo "<p class='error'>$error</p>"; ?>
      <form method="POST" enctype="multipart/form-data">
        <div style="text-align:center;">
          <img src="uploads/shop/<?php echo $shop_image; ?>" alt="Profile Image">
        </div>
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>

        <label>Shop Name:</label>
        <input type="text" name="shop_name" value="<?php echo htmlspecialchars($shop_name); ?>" required>

        <label>Shop Image:</label>
        <input type="file" name="shop_image">

        <label>Address:</label>
        <textarea name="address" rows="3"><?php echo htmlspecialchars($address); ?></textarea>

        <button type="submit" name="update_profile">Update Profile</button>
      </form>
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