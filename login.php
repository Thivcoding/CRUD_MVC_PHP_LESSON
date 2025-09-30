<?php include './include/header.php';
      include './navbar.php';
?>

<div class="container d-flex align-items-center justify-content-center" style="height: 90vh  ;">
  <div class="shadow-lg p-5 mt-4 rounded-4 border-0" style="max-width: 450px; width: 100%;">
    
    <!-- Title -->
    <h2 class="text-center mb-2 fw-bold text-primary">Welcome Back 👋🧑🏽‍💻</h2>
    <p class="text-center text-muted mb-4">Please login to your account</p>
    
    <!-- Login Form -->
    <form action="./Controller/AuthController/AuthController.php" method="POST">
      <!-- Email -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email..." required>
      </div>

      <!-- Password -->
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="pass" class="form-control form-control-lg" placeholder="Enter your password..." required>
      </div>

      <!-- Submit -->
      <div class="d-grid mb-3">
        <button type="submit" name="btn_login" class="btn btn-primary btn-lg shadow-sm">Login</button>
      </div>
    </form>

    <!-- Divider -->
    <div class="text-center text-muted my-2">
      <small>OR</small>
    </div>

    <!-- Register link -->
    <div class="text-center">
      <p class="mb-3">Don’t have an account?</p>
      <a href="register.php" class="btn btn-outline-primary btn-sm px-4 rounded-pill">Register Now</a>
    </div>
  </div>
</div>

<?php include './include/footer.php' ?>
