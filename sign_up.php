<?php session_start(); ?>
<?php include './core/sessions.php'; ?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modern Sign Up Form</title>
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
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      }
      .form-control:focus {
        box-shadow: none;
        border-color: #4ca1af;
      }
      .btn-primary {
        background-color: #4ca1af;
        border: none;
      }
      .btn-primary:hover {
        background-color: #357f89;
      }
    </style>
  </head>
  <body>
    <div class="card p-4 p-md-5" style="max-width: 450px; width: 100%;">
      <h2 class="text-center mb-4">Create Account</h2>



      <!-- form  -->
      <?php foreach(sessionGet('errors') as $error): ?>
      <div class="alert alert-danger p-1"> <?php echo $error ;?> </div>
      <?php endforeach ; ?>
      <?php removeSession("errors") ?>

      <form action="handelers/handelRegister.php" method= "POST">
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" class="form-control" id="name" placeholder="John Doe" name = "name">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="email" class="form-control" id="email" placeholder="you@example.com" name = "email">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name = "password" placeholder="Enter password">
        </div>
        <div class="mb-4">
          <label for="confirmPassword" class="form-label">Confirm Password</label>
          <input type="password" class="form-control" id="confirmPassword" name = "confirmPassword" placeholder="Confirm password">
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign Up</button>
        <p class="mt-3 text-center">
          Already have an account? <a href="logIn.php">Login</a>
        </p>
      </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
