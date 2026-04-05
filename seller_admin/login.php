<?php
session_start();
include '../admin_panel/includes/config.php';
if (isset($_POST['login'])) {
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM seller_user WHERE email='$email'");
  if (mysqli_num_rows($query) == 1) {
    $user = mysqli_fetch_assoc($query);
    if (password_verify($password, $user['password'])) {
      $_SESSION['seller_id'] = $user['id'];
      $_SESSION['seller_name'] = $user['name'];
      header("Location: seller_dashboard.php");
      exit;
    } else {
      $error = "Invalid password!";
    }
  } else {
    $error = "Email not found!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Login</title>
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

    .login-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 400px;
      position: relative;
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

    form input[type="email"],
    form input[type="password"] {
      width: 100%;
      padding: 12px 15px;
      margin: 10px 0;
      border-radius: 10px;
      border: 1px solid #ccc;
      font-size: 16px;
      transition: 0.3s;
    }

    form input:focus {
      border-color: #6a11cb;
      outline: none;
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

    .register-link {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .register-link a {
      color: #6a11cb;
      text-decoration: none;
      font-weight: 600;
    }

    .register-link a:hover {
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
      .login-container {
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

  <div class="login-container">
    <h2>Seller Login</h2>
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" name="login" value="Login">
    </form>
    <div class="register-link">
      Don't have an account? <a href="register.php">Register</a>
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