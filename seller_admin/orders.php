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
$seller_image = $seller['shop_image'] ?? 'default.png';

// ===== Delete Order =====
if (isset($_GET['delete'])) {
  $order_id = intval($_GET['delete']);
  mysqli_query($conn, "DELETE FROM orders WHERE id='$order_id' AND seller_id='$seller_id'");
  header("Location: orders.php");
  exit;
}

// ===== Fetch Orders =====
$result = mysqli_query($conn, "
    SELECT o.*, p.name AS product_name
    FROM orders o
    INNER JOIN products p ON o.product_id = p.id
    WHERE o.seller_id='$seller_id'
    ORDER BY o.order_date DESC
");

// ===== Edit Order =====
$edit_order = null;
if (isset($_GET['edit'])) {
  $order_id = intval($_GET['edit']);
  $query = mysqli_query($conn, "
        SELECT o.*, p.name AS product_name
        FROM orders o
        INNER JOIN products p ON o.product_id = p.id
        WHERE o.id='$order_id' AND o.seller_id='$seller_id'
    ");
  $edit_order = mysqli_fetch_assoc($query);
  if (!$edit_order) {
    $error = "Order not found!";
  }
}

// ===== Update Order =====
if (isset($_POST['update_order'])) {
  $order_id = intval($_POST['order_id']);
  $buyer_name = mysqli_real_escape_string($conn, $_POST['buyer_name']);
  $buyer_email = mysqli_real_escape_string($conn, $_POST['buyer_email']);
  $buyer_phone = mysqli_real_escape_string($conn, $_POST['buyer_phone']);
  $quantity = intval($_POST['quantity']);
  $total_price = floatval($_POST['total_price']);
  $status = $_POST['status'];
  $payment_status = $_POST['payment_status'];

  $update = mysqli_query($conn, "
        UPDATE orders SET
        buyer_name='$buyer_name',
        buyer_email='$buyer_email',
        buyer_phone='$buyer_phone',
        quantity='$quantity',
        total_price='$total_price',
        status='$status',
        payment_status='$payment_status',
        updated_at=NOW()
        WHERE id='$order_id' AND seller_id='$seller_id'
    ");

  if ($update) {
    header("Location: orders.php");
    exit;
  } else {
    $error = "Failed to update order!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders - Seller Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* Basic Reset & Fonts */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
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
      box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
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
      transition: all .3s;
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
      transition: .3s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background: rgba(255, 255, 255, .25);
    }

    /* Main Content */
    .main-content {
      margin-left: 220px;
      padding: 100px 20px 20px;
      min-height: 100vh;
      transition: .3s;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    /* Table */
    .table-container {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, .1);
      margin-bottom: 30px;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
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

    a.edit-btn {
      background: orange;
    }

    a.delete-btn {
      background: red;
      color: #fff;
      border-radius: 5px;
      padding: 5px 10px;
      text-decoration: none;
    }

    /* Edit Form */
    .container {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, .1);
      max-width: 700px;
      margin: auto 0 30px;
    }

    input,
    select {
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
    }

    button:hover {
      background: #6a11cb;
    }

    /* Responsive */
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
    }
  </style>
</head>

<body>

  <div class="navbar">
    <span class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></span>
    <h1>Orders</h1>
    <div class="profile-dropdown">
      <img src="uploads/shop/<?php echo $seller_image; ?>" class="profile-icon" onclick="toggleDropdown()">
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
      <li><a href="seller_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
      <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a></li>
      <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
    </ul>
  </div>

  <div class="main-content">
    <h2>My Orders</h2>
    <?php if (!empty($error))
      echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
    <div class="table-container">
      <table>
        <tr>
          <th>ID</th>
          <th>Product</th>
          <th>Buyer</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Status</th>
          <th>Payment</th>
          <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['buyer_name']; ?></td>
            <td><?php echo $row['buyer_email']; ?></td>
            <td><?php echo $row['buyer_phone']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['total_price']; ?></td>
            <td><?php echo ucfirst($row['status']); ?></td>
            <td><?php echo ucfirst($row['payment_status']); ?></td>
            <td>
              <a href="orders.php?edit=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
              <a href="orders.php?delete=<?php echo $row['id']; ?>" class="delete-btn"
                onclick="return confirm('Delete this order?')">Delete</a>
            </td>
          </tr>
        <?php } ?>
      </table>
    </div>

    <?php if ($edit_order): ?>
      <div class="container">
        <h2>Edit Order (<?php echo $edit_order['product_name']; ?>)</h2>
        <form method="POST">
          <input type="hidden" name="order_id" value="<?php echo $edit_order['id']; ?>">
          <label>Buyer Name</label>
          <input type="text" name="buyer_name" value="<?php echo $edit_order['buyer_name']; ?>" required>
          <label>Buyer Email</label>
          <input type="email" name="buyer_email" value="<?php echo $edit_order['buyer_email']; ?>" required>
          <label>Buyer Phone</label>
          <input type="text" name="buyer_phone" value="<?php echo $edit_order['buyer_phone']; ?>" required>
          <label>Quantity</label>
          <input type="number" name="quantity" value="<?php echo $edit_order['quantity']; ?>" required>
          <label>Total Price</label>
          <input type="number" step="0.01" name="total_price" value="<?php echo $edit_order['total_price']; ?>" required>
          <label>Status</label>
          <select name="status">
            <option value="pending" <?php if ($edit_order['status'] == 'pending')
              echo 'selected'; ?>>Pending</option>
            <option value="processing" <?php if ($edit_order['status'] == 'processing')
              echo 'selected'; ?>>Processing
            </option>
            <option value="completed" <?php if ($edit_order['status'] == 'completed')
              echo 'selected'; ?>>Completed</option>
            <option value="cancelled" <?php if ($edit_order['status'] == 'cancelled')
              echo 'selected'; ?>>Cancelled</option>
          </select>
          <label>Payment Status</label>
          <select name="payment_status">
            <option value="pending" <?php if ($edit_order['payment_status'] == 'pending')
              echo 'selected'; ?>>Pending
            </option>
            <option value="paid" <?php if ($edit_order['payment_status'] == 'paid')
              echo 'selected'; ?>>Paid</option>
            <option value="failed" <?php if ($edit_order['payment_status'] == 'failed')
              echo 'selected'; ?>>Failed</option>
          </select>
          <button type="submit" name="update_order">Update Order</button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <script>
    function toggleDropdown() {
      const menu = document.getElementById('dropdown-menu');
      menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    }
    window.onclick = function (event) {
      if (!event.target.matches('.profile-icon')) {
        document.getElementById('dropdown-menu').style.display = 'none';
      }
    }
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.style.left = (sidebar.style.left === '0px') ? '-240px' : '0px';
    }
  </script>
</body>

</html>