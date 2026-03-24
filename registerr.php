<!DOCTYPE html>
<html lang="en">
<head>
  <style>
    /* Rounded, clean look */
    .form-control, .form-select {
      border-radius: 0.8rem;
      padding: 0.75rem 1rem;
      border: 1px solid #ced4da;
      background-color: #f8f9fa;
      font-size: 0.95rem;
    }

    .form-control:focus, .form-select:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }

    .captcha-box {
      letter-spacing: 3px;
      font-weight: bold;
      background: #e2e3e5;
      padding: 10px;
      border-radius: 0.8rem;
      text-align: center;
      user-select: none;
      font-size: 18px;
      color: #495057;
    }

    .form-label {
      font-weight: 600;
      color: #495057;
    }

    .btn {
      border-radius: 0.8rem;
      font-weight: 500;
    }

    .btn-primary {
      background-color: #0d6efd;
      border: none;
    }

    .btn-outline-secondary {
      color: #6c757d;
      border-color: #6c757d;
    }

    .card {
      border-radius: 1rem;
    }

    .card-header {
      background-color: #0d6efd;
      color: white;
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
    }

    body {
      background-color: #f5f6fa;
    }
  </style>
</head>
  <?php
  include 'db.php';
  include_once("header.php");
  ?>
  <div id="layoutSidenav">
      <?php include_once("sidebar.php"); ?>
      <div id="layoutSidenav_content">
          <main>
          <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-9"> <!-- 3/4 width -->
        <div class="card shadow">
          <div class="card-header text-center">
            <h4>Create Account</h4>
          </div>
          <div class="card-body">
            <form>
              <div class="row g-3">
                <!-- Username -->
                <div class="col-md-6">
                  <label for="username" class="form-label">User Name</label>
                  <input type="text" class="form-control" id="username" placeholder="Enter your full name" required>
                </div>
                <!-- User ID -->
                <div class="col-md-6">
                  <label for="userid" class="form-label">User ID</label>
                  <input type="text" class="form-control" id="userid" placeholder="Choose a user ID" required>
                </div>
                <!-- User Role -->
                <div class="col-md-6">
                  <label for="role" class="form-label">User Role</label>
                  <select class="form-select" id="role" required>
                    <option selected disabled>Select role</option>
                    <option value="admin">Admin</option>
                    <option value="manager">Manager</option>
                    <option value="employee">Employee</option>
                  </select>
                </div>
                <!-- Department -->
                <div class="col-md-6">
                  <label for="department" class="form-label">Department Name</label>
                  <select class="form-select" id="department" required>
                    <option selected disabled>Select department</option>
                    <option value="hr">HR</option>
                    <option value="it">IT</option>
                    <option value="sales">Sales</option>
                    <option value="finance">Finance</option>
                  </select>
                </div>
                <!-- Password -->
                <div class="col-md-6">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" class="form-control" id="password" placeholder="Enter password" required>
                </div>
                <!-- Captcha -->
                <div class="col-md-6">
                  <label class="form-label">Captcha</label>
                  <div class="d-flex mb-2 align-items-center">
                    <div id="captcha" class="captcha-box flex-grow-1"></div>
                    <button type="button" class="btn btn-outline-secondary btn-sm ms-2" onclick="generateCaptcha()">↻</button>
                  </div>
                  <input type="text" class="form-control" id="captchaInput" placeholder="Enter captcha" required>
                </div>
              </div>
              <!-- Buttons -->
              <div class="row mt-4">
                <div class="col-md-6 d-grid">
                  <button type="submit" class="btn btn-primary">Create Account</button>
                </div>
                <div class="col-md-6 d-grid">
                  <button type="button" class="btn btn-outline-secondary">Already Exist?</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include_once("footer.php"); ?>
</div>
</div>

<script>
    function generateCaptcha() {
      const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      let captcha = '';
      for (let i = 0; i < 6; i++) {
        captcha += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      document.getElementById('captcha').textContent = captcha;
    }
    window.onload = generateCaptcha;
  </script>

</body>
</html>
