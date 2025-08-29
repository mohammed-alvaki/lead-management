<?php
require_once 'session-init.php';
require_once './admin-auth.php';
require '../csrf.php';
require '../db.php';

$token = generate_csrf_token();

$id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

$lead_id = $_GET['id'];

try {
    if (ctype_digit($lead_id)) {
        $stmt = $pdo->prepare("SELECT * FROM mohammed_leads WHERE id = ?");
        $stmt->execute([$lead_id]);
        $lead = $stmt->fetch();
    } else {
        die("Lead not found");
    }
    
    if ($role === 'admin') {
        $userTable = 'mohammed_admins';
    } elseif ($role === 'collaborator') {
        $userTable = 'mohammed_collaborators';
    } else {
        header('Location: ./login.php');
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM {$userTable} WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
} catch (PDOException $e) {
    echo "The error is: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update Lead</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8f9fa;
    }
    
    header { 
        box-shadow: 0 2px 8px rgba(0,0,0,0.05); 
    }
        
    .logo { 
        font-size: 1.8rem; 
        font-weight: 700; 
        color: #0d6efd; 
    }
    
    .navbar-links a { 
        font-weight: 500; 
        border-radius: 5px; 
        transition: all 0.2s ease-in-out; 
    }
    .nav-link:hover { 
        background: #0d6efd; 
        color: #fff !important; 
    }
    
    .btn-profile, 
    .btn-logout { 
        width: 45px; 
        height: 45px; 
        border-radius: 50%; 
    }

    .form-wrapper {
      margin-top: 100px;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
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

    <?php if (isset($_SESSION['updated'])) { ?>
        <div id="success-box">Lead updated successfully.</div>
        <script>
          setTimeout(() => {
            const box = document.getElementById('success-box');
            if(box){
                box.style.display = 'none';
            }
          }, 2000);
        </script>
        <?php unset($_SESSION['updated']); ?>
    <?php } ?>

    <?php if (isset($_SESSION['error'])) { ?>
        <div id="error-box">There is a lead with same email.</div>
        <script>
          setTimeout(() => {
            const errorBox = document.getElementById('error-box');
            if(errorBox){
                errorBox.style.display = 'none';
            }
          }, 2500);
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php } ?>
    
    <header class="bg-white">
        <div class="container">
          <div class="d-flex justify-content-between align-items-center py-2">
            <div class="logo">LeadFlow</div>
            <ul class="list-unstyled d-flex gap-4 mb-0 navbar-links">
            <li>
              <a href="./index.php" 
                 class="nav-link py-1 px-3 text-decoration-none text-dark">
                 Leads
              </a>
            </li>
              <?php if ($role === 'admin') { ?>
              <li><a href="./collaborator/collaborators.php" class="nav-link py-1 px-3 text-decoration-none text-dark">Collaborators</a></li>
              <?php } ?>
            </ul>
            <div class="d-flex gap-1">
                <a href="./profile.php?id=<?php echo $user['id']; ?>" class="btn-profile btn btn-dark d-flex justify-content-center align-items-center">
                    <i class="fa-regular fa-circle-user fa-xl"></i>
                </a>
                <button class="btn-logout btn btn-danger d-flex justify-content-center align-items-center" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fa-solid fa-right-from-bracket fa-lg"></i>
                </button>
            </div>
          </div>
        </div>
    </header>
    
    <main>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-6">
                    <div class="form-wrapper w-100 bg-white py-5 px-4 mt-5">
                        <h2 class="text-center mb-4 fw-bold">Update Lead</h2>
                        <form action="./submit/edit-lead-submit.php" method="post" id="infoForm">
                          <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                          <input type="hidden" name="id" value="<?php echo $lead['id']; ?>">
                          <input type="text" name="name" class="form-control mb-3" value="<?php echo $lead['name']; ?>" placeholder="Your Name *" required>
                          <input type="email" name="email" class="form-control mb-3" value="<?php echo $lead['email']; ?>" placeholder="Your Email *" required>
                          <input type="tel" name="phone" class="form-control mb-3" value="<?php echo $lead['phone']; ?>" placeholder="Your Phone *" required>
                          <textarea name="comment" class="form-control mb-4" placeholder="Your Message" rows="4"><?php echo $lead['comment']; ?></textarea>
                          <div class="text-center">
                            <button type="submit" class="btn btn-primary">Update</button>
                          </div>
                        </form>
                    
                        <div class="text-center mt-3">
                          <a href="./index.php" class="btn btn-outline-primary">
                            <i class="fa-solid fa-arrow-left me-2"></i> Go Back
                          </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="mt-5  text-center p-3">
        <div class="container">
          <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
        </div>
    </footer>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="./submit/logout-submit.php" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Logout</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">Are you sure you want to logout?</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
