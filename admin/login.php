<?php
require_once 'session-init.php';
require '../csrf.php';

$token = generate_csrf_token();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8f9fa;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .form-wrapper {
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-primary {
      border-radius: 30px;
      padding: 10px 30px;
      font-weight: 600;
    }

    #warning-box {
      position: fixed;
      top: 20px;
      right: 20px;
      background-color: #f8d7da;
      color: #842029;
      border: 1px solid #f5c2c7;
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: 500;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      z-index: 9999;
      animation: fadeOut 0s ease-in 2s forwards;
    }

    @keyframes fadeOut {
      to {
        opacity: 0;
        visibility: hidden;
      }
    }

    footer {
      background-color: #f1f3f5;
    }
  </style>

</head>

<body>

  <?php if (isset($_SESSION['not_admin']) || isset($_SESSION['empty'])){ ?>
    <div id="warning-box">
      <?php
        if (isset($_SESSION['empty'])) {
            echo "Name and password can't be empty.";
            unset($_SESSION['empty']);
        } elseif (isset($_SESSION['not_admin'])) {
            echo "Name or password is wrong.";
            unset($_SESSION['not_admin']);
        }
      ?>
    </div>
  <?php } ?>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                <div class="form-wrapper position-relative bg-white p-4">
                    <h2 class="text-center mb-4 fw-bold">Login</h2>
                    <form action="./submit/login-submit.php" method="post">
                      <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                      <input type="text" name="name" class="form-control mb-3" placeholder="User Name *">
                      <input type="password" name="password" class="form-control mb-3" placeholder="Password *">

                      <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="remember" id="remember">
                          <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="forget-password.php">Forgot password?</a>
                      </div>

                      <div class="text-center">
                        <button type="submit" class="btn btn-primary">Login</button>
                      </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-5 fixed-bottom text-center p-3">
        <div class="container">
          <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
        </div>
    </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
