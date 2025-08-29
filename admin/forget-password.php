<?php
require_once 'session-init.php';
require '../csrf.php';

$token = generate_csrf_token();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Forget Password</title>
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
        footer {
          background-color: #f1f3f5;
        }
    </style>
</head>
<body>

    
    <main class="h-100">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                    <div class="card bg-white p-4">
                        <h2 class="text-center mb-3">Forget Password</h2>
                
                       <?php
                            if (isset($_SESSION['valid_mail'])) {
                                echo '<div class="alert alert-success" role="alert">' . htmlspecialchars($_SESSION['valid_mail']) . '</div>';
                                unset($_SESSION['valid_mail']);
                                $hideForm = true;
                            } else {
                                $hideForm = false;
                            }
                            
                            if (isset($_SESSION['invalid_mail'])) {
                                echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($_SESSION['invalid_mail']) . '</div>';
                                unset($_SESSION['invalid_mail']);
                            }
                        ?>
                
                        <?php
                        if (!$hideForm) {
                        ?>
                            <form class="text-center" method="post" action="./submit/forget-password-submit.php">
                                <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                                <div class="mb-4 text-start">
                                    <label for="email" class="form-label">Enter your email</label>
                                    <input 
                                        type="email" 
                                        class="form-control" 
                                        id="email" 
                                        name="email" 
                                        placeholder="example@gmail.com" 
                                        required
                                    >
                                </div>
                                <button type="submit" class="btn btn-primary">Send Reset Link</button>
                            </form>
                        <?php
                        }
                        ?>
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
