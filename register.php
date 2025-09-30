<?php include './include/header.php';
      include './navbar.php'; 
?>

<div class="container d-flex align-items-center justify-content-center " style="height: 90vh  ;">
  <div class="shadow-lg p-5 py-3 mt-3 rounded-4 border-0 bg-white" style="max-width: 500px; width: 100%;">
    
    <h2 class="text-center mb-2 fw-bold text-success">Create Account ✨</h2>
    <p class="text-center text-muted mb-2">Please fill in the details to register</p>
    
    <form action="./Controller/AuthController/AuthController.php" method="POST">
      <!-- Full Name -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Full Name</label>
        <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter your full name..." required>
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email..." required>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" name="pass" class="form-control form-control-lg" placeholder="Enter your password..." required>
      </div>

      <!-- Confirm Password -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Confirm Password</label>
        <input type="password" name="c_pass" class="form-control form-control-lg" placeholder="Re-enter your password..." required>
      </div>

      <!-- Submit -->
      <div class="d-grid mb-3">
        <button type="submit" name="btn_register" class="btn btn-success btn-lg shadow-sm">Register</button>
      </div>
    </form>

    <!-- Divider -->
    <div class="text-center text-muted my-3">
      <small>Already have an account?</small>
    </div>

    <!-- Login link -->
    <div class="text-center">
      <a href="login.php" class="btn btn-outline-success btn-sm px-4 rounded-pill">Login Here</a>
    </div>
  </div>
</div>

<?php include './include/footer.php' ?>
