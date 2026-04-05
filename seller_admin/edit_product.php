<?php
session_start();
include '../admin_panel/includes/config.php';

if (!isset($_SESSION['seller_id'])) {
  header("Location: login.php");
  exit;
}

$seller_id = $_SESSION['seller_id'];

if (!isset($_GET['id'])) {
  header("Location: products.php");
  exit;
}

$product_id = intval($_GET['id']);

// ===== Fetch product =====
$query = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id' AND seller_id='$seller_id'");
$product = mysqli_fetch_assoc($query);

if (!$product) {
  die("Product not found or you don’t have permission!");
}

// ===== Fetch Categories =====
$categories = mysqli_query($conn, "SELECT * FROM category");

// ===== Update Product =====
if (isset($_POST['update_product'])) {
  $category_id = $_POST['category_id'];
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $price = $_POST['price'];
  $quantity = $_POST['quantity'];
  $status = $_POST['status'];

  // Category name আনছি
  $cat_res = mysqli_query($conn, "SELECT name FROM category WHERE id='$category_id'");
  $cat_row = mysqli_fetch_assoc($cat_res);
  $category_name = $cat_row['name'] ?? NULL;

  $product_image = $product['product_image'];

  // যদি নতুন image upload করে
  if (!empty($_FILES['product_image']['name'])) {
    $target_dir = "uploads/products/";
    if (!is_dir($target_dir))
      mkdir($target_dir, 0777, true);

    // পুরানো image delete
    if ($product['product_image'] && file_exists($target_dir . $product['product_image'])) {
      unlink($target_dir . $product['product_image']);
    }

    $product_image = time() . "_" . basename($_FILES['product_image']['name']);
    move_uploaded_file($_FILES['product_image']['tmp_name'], $target_dir . $product_image);
  }

  $update = mysqli_query($conn, "UPDATE products 
    SET category_id='$category_id', category_name='$category_name', name='$name',
        description='$description', price='$price', quantity='$quantity',
        product_image='$product_image', status='$status'
    WHERE id='$product_id' AND seller_id='$seller_id'");

  if ($update) {
    header("Location: products.php");
    exit;
  } else {
    $error = "Failed to update product!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product</title>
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
      border-radius: 0 15px 15px 0;
      z-index: 999;
      transition: 0.3s;
    }

    .sidebar ul {
      list-style: none;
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

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    .form-container {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    label {
      font-weight: 600;
      display: block;
      margin-top: 10px;
      margin-bottom: 5px;
      color: #444;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 15px;
    }

    textarea {
      resize: vertical;
      min-height: 80px;
    }

    button {
      background: #2575fc;
      color: #fff;
      border: none;
      padding: 12px 18px;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
      transition: 0.3s;
    }

    button:hover {
      background: #6a11cb;
    }

    img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      margin-bottom: 10px;
      border-radius: 8px;
      border: 1px solid #ddd;
    }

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

  <!-- Navbar -->
  <div class="navbar">
    <span class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></span>
    <h1>Edit Product</h1>
  </div>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="seller_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="products.php" class="active"><i class="fas fa-box"></i> Products</a></li>
      <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
      <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2>Edit Product</h2>
    <div class="form-container">
      <?php if (!empty($error))
        echo "<p style='color:red;'>$error</p>"; ?>
      <form method="POST" enctype="multipart/form-data">
        <label>Category</label>
        <select name="category_id" required>
          <option value="">-- Select Category --</option>
          <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
            <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $product['category_id'])
                 echo "selected"; ?>>
              <?php echo $cat['name']; ?>
            </option>
          <?php } ?>
        </select>

        <label>Product Name</label>
        <input type="text" name="name" value="<?php echo $product['name']; ?>" required>

        <label>Description</label>
        <textarea name="description"><?php echo $product['description']; ?></textarea>

        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

        <label>Quantity</label>
        <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required>

        <label>Product Image</label><br>
        <?php if ($product['product_image']) { ?>
          <img src="uploads/products/<?php echo $product['product_image']; ?>" alt="">
        <?php } ?>
        <input type="file" name="product_image">

        <label>Status</label>
        <select name="status">
          <option value="active" <?php if ($product['status'] == 'active')
            echo "selected"; ?>>Active</option>
          <option value="inactive" <?php if ($product['status'] == 'inactive')
            echo "selected"; ?>>Inactive</option>
        </select>

        <button type="submit" name="update_product">Update Product</button>
      </form>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.style.left = (sidebar.style.left === '0px') ? '-240px' : '0px';
    }
  </script>

</body>

</html>