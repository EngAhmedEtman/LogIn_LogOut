<?php
session_start();

include 'core/sessions.php';
// if (!isset($_SESSION['name'])) {
//     header('Location: login.php');
//     exit;
// }

// $userName = $_SESSION['name'];
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .card {
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      text-align: center;
    }
  </style>
</head>
<body>

<div class="card">



  <h1 class="mb-4">مرحبًا بك، <?php echo ($_SESSION['user']['name']); ?>! 🎉</h1>
  <h1 class="mb-4"> <?php echo ($_SESSION['user']['email']); ?>! 🎉</h1>
  
  <p class="lead">لقد قمت بتسجيل الدخول بنجاح.</p>
  <a href="logOut.php" class="btn btn-danger mt-3">تسجيل الخروج</a>
</div>
</a>



</body>
</html>
