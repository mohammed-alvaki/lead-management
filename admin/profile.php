<?php
require_once 'session-init.php';
require_once './admin-auth.php';
require '../db.php';
require '../csrf.php';

$token = generate_csrf_token();

$id = $_GET['id'];
$role = $_SESSION['user_role'];

try {
    if (!ctype_digit($id)) {
        die("Invalid ID");
    }

    if ($role === 'admin') {
        $stmt = $pdo->prepare("SELECT * FROM mohammed_admins WHERE id = ?");
    } elseif ($role === 'collaborator') {
        $stmt = $pdo->prepare("SELECT * FROM mohammed_collaborators WHERE id = ?");
    } else {
        die("Unknown role");
    }

    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        die("User not found");
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile</title>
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
      margin: 120px 0 50px;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }
    
    .form-control {
      pointer-events: none;
      background-color: #e9ecef;
    }
    
    .user-img {
      font-size: 100px;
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
    .edit-icon {
      position: absolute;
      top: 0;
      right: 0;
      padding: 6px;
      border-radius: 50%;
      font-size: 18px;
      color: #0d6efd;
      border: 3px solid #0d6efd;
      background-color: white;
      cursor: pointer;
      user-select: none;
    }
    .change-pass-link {
      color: #0d6efd;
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
    
    <?php if (isset($_SESSION['error'])) { ?>
        <div id="warning-box"><?php echo htmlspecialchars($_SESSION['error']); ?></div>
        <script>
            setTimeout(() => {
              const warningBox = document.getElementById('warning-box');
              if(warningBox){
                  warningBox.style.display = 'none';
              }
            }, 2000);
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php } ?>
        
    <?php if (isset($_SESSION['updated'])) { ?>
        <div id="success-box">Profile updated successfully.</div>
        <script>
            setTimeout(() => {
              const successBox = document.getElementById('success-box');
              if(successBox){
                  successBox.style.display = 'none';
              }
            }, 2000);
        </script>;
        <?php unset($_SESSION['updated']); ?>
    <?php } ?>

    <header class="bg-white fixed-top">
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
                <a href="./profile.php?id=<?php echo htmlspecialchars($user['id']); ?>" class="btn-profile btn btn-dark d-flex justify-content-center align-items-center">
                    <i class="fa-regular fa-circle-user fa-xl"></i>
                </a>
                <button class="btn-logout btn btn-danger d-flex justify-content-center align-items-center" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fa-solid fa-right-from-bracket fa-lg"></i>
                </button>
            </div>
          </div>
        </div>
    </header>
    
    <main class="h-100">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-xl-6 col-xxl-5">
                    <div class="form-wrapper w-100 position-relative bg-white p-4">
                        <div class="mb-4 text-center position-relative">
                          <i class="fa-regular fa-circle-user user-img text-primary"></i>
                          <i class="fa-solid fa-pen-to-square edit-icon" id="editBtn" title="Edit Profile"></i>
                        </div>
                        <form action="./submit/profile-submit.php" method="post" id="profileForm">
                            <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                            <input type="text" name="name" class="form-control mb-3" placeholder="New username *" value="<?php echo htmlspecialchars($user['name']); ?>" required readonly>
                            <input type="text" name="email" class="form-control mb-3" placeholder="New email *" value="<?php echo htmlspecialchars($user['email']); ?>" required readonly>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary" disabled id="updateBtn">Update</button>
                            </div>
                        </form>
                        <a href="./change-password.php?id=<?php echo htmlspecialchars($user['id']); ?>" class="change-pass-link d-block mt-3 text-end">Change password</a>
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
    
    <footer class="text-center fixed-bottom p-3">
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
    <script>
      const editBtn = document.getElementById('editBtn');
      const form = document.getElementById('profileForm');
      const inputs = form.querySelectorAll('input[type="text"]');
      const updateBtn = document.getElementById('updateBtn');
    
      editBtn.addEventListener('click', () => {
        inputs.forEach(input => {
          input.removeAttribute('readonly');
          input.style.pointerEvents = 'auto';
          input.style.backgroundColor = '';
        });
        updateBtn.disabled = false;
        inputs[0].focus();
      });
    </script>
</body>
</html>
