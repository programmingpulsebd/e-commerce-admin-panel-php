<?php
session_start();
include '../admin_panel/includes/config.php';

if (isset($_POST['register'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $phone = mysqli_real_escape_string($conn, $_POST['phone']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $shop_name = mysqli_real_escape_string($conn, $_POST['shop_name']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);

  $shop_image = null;
  if (!empty($_FILES['shop_image']['name'])) {
    $target_dir = "uploads/shop/";
    if (!is_dir($target_dir))
      mkdir($target_dir, 0777, true);
    $shop_image = time() . '_' . basename($_FILES['shop_image']['name']);
    move_uploaded_file($_FILES['shop_image']['tmp_name'], $target_dir . $shop_image);
  }

  $check = mysqli_query($conn, "SELECT * FROM seller_user WHERE email='$email'");
  if (mysqli_num_rows($check) > 0) {
    $error = "Email already registered!";
  } else {
    $insert = mysqli_query($conn, "INSERT INTO seller_user(name, phone, email, password, shop_name, shop_image, address)
            VALUES('$name','$phone','$email','$password','$shop_name','$shop_image','$address')");
    if ($insert) {
      $success = "Registration successful! Redirecting to login...";
      header("refresh:2;url=login.php"); // 2 seconds পরে login page এ redirect
    } else {
      $error = "Registration failed!";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Registration</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Hind Siliguri', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      background-attachment: fixed;
    }

    .form-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 480px;
      position: relative;
      z-index: 2;
      animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 25px;
      font-size: 28px;
      font-weight: 600;
    }

    form input[type="text"],
    form input[type="email"],
    form input[type="password"],
    form input[type="file"],
    form textarea {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 16px;
      transition: 0.3s;
    }

    form input:focus,
    form textarea:focus {
      border-color: #6a11cb;
      outline: none;
    }

    form textarea {
      resize: vertical;
      min-height: 80px;
    }

    form input[type="submit"] {
      width: 100%;
      padding: 14px;
      margin-top: 20px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    form input[type="submit"]:hover {
      background: linear-gradient(135deg, #2575fc, #6a11cb);
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .login-link a {
      color: #6a11cb;
      text-decoration: none;
      font-weight: 600;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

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

    @media(max-width:480px) {
      .form-container {
        padding: 30px 20px;
      }

      h2 {
        font-size: 24px;
      }

      form input[type="submit"] {
        font-size: 16px;
        padding: 12px;
      }
    }
  </style>
</head>

<body>

  <div class="form-container">
    <h2>Seller Registration</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="text" name="phone" placeholder="Phone" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="text" name="shop_name" placeholder="Shop Name" required>
      <input type="file" name="shop_image">
      <textarea name="address" placeholder="Shop Address"></textarea>
      <input type="submit" name="register" value="Register">
    </form>
    <div class="login-link">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>

  <div id="toast" class="toast"></div>

  <script>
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