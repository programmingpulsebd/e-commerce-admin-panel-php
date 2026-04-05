<?php
session_start();
include 'includes/config.php';

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = md5($_POST['password']);

  $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
  if (mysqli_num_rows($query) > 0) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "ভুল ব্যবহারকারীর নাম অথবা পাসওয়ার্ড";
  }
}
?>

<!DOCTYPE html>
<html lang="bn">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>অ্যাডমিন লগইন</title>
  <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Hind Siliguri', sans-serif;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.1);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      text-align: center;
      width: 100%;
      max-width: 350px;
    }

    h2 {
      margin-bottom: 30px;
      font-weight: 600;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: none;
      outline: none;
      font-size: 16px;
      transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      background: rgba(255, 255, 255, 0.2);
    }

    input[type="submit"] {
      width: 100%;
      padding: 12px;
      margin-top: 20px;
      border: none;
      border-radius: 8px;
      background: #ff6b6b;
      color: #fff;
      font-size: 18px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    input[type="submit"]:hover {
      background: #ff4757;
    }

    .error {
      margin-top: 15px;
      color: #ff6b6b;
      font-weight: 500;
    }

    /* Mobile Responsiveness */
    @media(max-width:480px) {
      .login-container {
        padding: 30px 20px;
      }

      h2 {
        font-size: 22px;
      }

      input[type="text"],
      input[type="password"],
      input[type="submit"] {
        font-size: 15px;
        padding: 10px;
      }
    }
  </style>
</head>

<body>
  <div class="login-container">
    <h2>অ্যাডমিন লগইন</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="ব্যবহারকারীর নাম" required>
      <input type="password" name="password" placeholder="পাসওয়ার্ড" required>
      <input type="submit" name="login" value="লগইন">
    </form>
    <?php if (isset($error)) { ?>
      <div class="error"><?php echo $error; ?></div>
    <?php } ?>
  </div>
</body>

</html>