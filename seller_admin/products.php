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
$seller_image = $seller['shop_image'] ?? 'default.png';

// ===== Add Product =====
if (isset($_POST['add_product'])) {
  $category_id = $_POST['category_id'];
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $description = mysqli_real_escape_string($conn, $_POST['description']);
  $price = $_POST['price'];
  $quantity = $_POST['quantity'];

  // category_name আনছি category table থেকে
  $cat_res = mysqli_query($conn, "SELECT name FROM category WHERE id='$category_id'");
  $cat_row = mysqli_fetch_assoc($cat_res);
  $category_name = $cat_row['name'] ?? NULL;

  // Image upload
  $product_image = null;
  if (!empty($_FILES['product_image']['name'])) {
    $target_dir = "uploads/products/";
    if (!is_dir($target_dir))
      mkdir($target_dir, 0777, true);
    $product_image = time() . "_" . basename($_FILES['product_image']['name']);
    move_uploaded_file($_FILES['product_image']['tmp_name'], $target_dir . $product_image);
  }

  $insert = mysqli_query($conn, "INSERT INTO products(seller_id, category_id, category_name, name, description, price, quantity, product_image) 
    VALUES('$seller_id','$category_id','$category_name','$name','$description','$price','$quantity','$product_image')");

  if ($insert) {
    $success = "✅ Product added successfully!";
  } else {
    $error = "❌ Failed to add product!";
  }
}

// ===== Delete Product =====
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  mysqli_query($conn, "DELETE FROM products WHERE id='$id' AND seller_id='$seller_id'");
  header("Location: products.php");
  exit;
}

// ===== Fetch Products =====
$result = mysqli_query($conn, "SELECT * FROM products WHERE seller_id='$seller_id'");

// ===== Fetch Categories =====
$categories = mysqli_query($conn, "SELECT * FROM category");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products</title>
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
      top: 0;
      z-index: 1000;
    }

    .navbar h1 {
      font-size: 20px;
    }

    .menu-btn {
      display: none;
      font-size: 22px;
      cursor: pointer;
    }

    .profile-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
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
      transition: all .3s;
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
      transition: .3s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background: rgba(255, 255, 255, 0.25);
    }

    /* Main Content */
    .main-content {
      margin-left: 220px;
      padding: 100px 20px;
      min-height: 100vh;
      transition: .3s;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    /* Form */
    .form-section {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
      max-width: 800px;
      margin: auto;
    }

    .form-section h3 {
      text-align: center;
      margin-bottom: 15px;
    }

    input,
    select,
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
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
      transition: .3s;
    }

    button:hover {
      background: #6a11cb;
    }

    /* Table */
    .table-container {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      max-width: 1200px;
      margin: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th,
    td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }

    th {
      background: #2575fc;
      color: #fff;
    }

    img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 5px;
    }

    .action-btns a {
      margin: 0 5px;
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 5px;
      color: #fff;
      font-size: 13px;
    }

    .edit-btn {
      background: orange;
    }

    .delete-btn {
      background: red;
    }

    @media(max-width:768px) {
      .sidebar {
        left: -240px;
      }

      .main-content {
        margin-left: 0;
        padding: 100px 15px;
      }

      .menu-btn {
        display: block;
        color: #fff;
      }

      table {
        font-size: 12px;
      }

      img {
        width: 35px;
        height: 35px;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <div class="navbar">
    <span class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></span>
    <h1>Manage Products</h1>
    
    <img src="uploads/shop/<?php echo $seller_image; ?>" alt="Profile" class="profile-icon">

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
    <h2>Products Management</h2>

    <?php if (!empty($success))
      echo "<p style='color:green;text-align:center;'>$success</p>"; ?>
    <?php if (!empty($error))
      echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

    <!-- Add Product Form -->
    <div class="form-section">
      <h3>Add New Product</h3>
      <form method="POST" enctype="multipart/form-data">
        <select name="category_id" required>
          <option value="">-- Select Category --</option>
          <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
          <?php } ?>
        </select>
        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Product Description"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <input type="file" name="product_image">
        <button type="submit" name="add_product">Add Product</button>
      </form>
    </div>

    <!-- Product List -->
    <div class="table-container">
      <h3 style="text-align:center;">My Products</h3>
      <table>
        <tr>
          <th>ID</th>
          <th>Category</th>
          <th>Name</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Image</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['category_name']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
              <?php if ($row['product_image']) { ?>
                <img src="uploads/products/<?php echo $row['product_image']; ?>" alt="">
              <?php } else {
                echo "No Image";
              } ?>
            </td>
            <td><?php echo ucfirst($row['status']); ?></td>
            <td class="action-btns">
              <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
              <a href="products.php?delete=<?php echo $row['id']; ?>" class="delete-btn"
                onclick="return confirm('Delete this product?')">Delete</a>
            </td>
          </tr>
        <?php } ?>
      </table>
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