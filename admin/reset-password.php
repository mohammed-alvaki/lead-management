<?php
require_once 'session-init.php';
require '../csrf.php';

$token = generate_csrf_token();

if (!isset($_GET['token']) || !isset($_GET['type'])) {
    $_SESSION['reset_error'] = "Invalid token.";
    header('Location: ./forget-password.php');
    exit;
}

$reset_token = $_GET['token'];
$type = $_GET['type'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f5f7fa;
            height: 100vh;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            font-weight: 600;
            color: #333;
        }
        #success-box {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 12px 24px;
            border-radius: 8px;
            z-index: 9999;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        #error-box {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 12px 24px;
            border-radius: 8px;
            z-index: 9999;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        footer {
            background-color: #f1f3f5;
        }
    </style>
</head>
<body>

    <main class="h-100">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-xl-6 col-xxl-5">
                    <div class="card w-100 p-4 bg-white">
                        <h2 class="text-center mb-4">Reset Password</h2>
                
                        <?php
                        if (isset($_GET['done']) && isset($_SESSION['reset_success'])) {
                            echo '<div id="success-box">' . htmlspecialchars($_SESSION['reset_success']) . '</div>';
                            echo '<script>
                                    setTimeout(() => {
                                        window.location.href = "./login.php";
                                    }, 2000);
                                  </script>';
                            unset($_SESSION['reset_success']);
                        }
                
                        if (isset($_SESSION['reset_error'])) {
                            echo '<div id="error-box">' . htmlspecialchars($_SESSION['reset_error']) . '</div>';
                            unset($_SESSION['reset_error']);
                        }
                        ?>
                
                        <form method="post" action="./submit/reset-password-submit.php">
                            <input type="hidden" name="secure_token" value="<?php echo $token ; ?>"> <!-- CSRF token -->
                            <input type="hidden" name="reset_token" value="<?php echo $reset_token ; ?>"> <!-- Reset token -->
                            <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
                            <div class="mb-4">
                                <label for="new_password" class="form-label">New Password</label>
                                <input 
                                    type="password" 
                                    class="form-control" 
                                    id="new_password" 
                                    name="new_password" 
                                    required
                                    minlength="6"
                                    placeholder="Enter new password"
                                >
                            </div>
                            <div class="mb-4">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input 
                                    type="password" 
                                    class="form-control" 
                                    id="confirm_password" 
                                    name="confirm_password" 
                                    required
                                    minlength="6"
                                    placeholder="Confirm new password"
                                >
                            </div>
                            <button type="submit" class="btn btn-primary d-block mx-auto px-4">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-5 fixed-bottom text-center p-3">
        <div class="container">
          <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
