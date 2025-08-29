<?php
require_once 'session-init.php';
require_once './admin-auth.php';
require '../db.php';
require '../csrf.php';

$token = generate_csrf_token();

$id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

try {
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
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Change Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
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
    .btn-profile, .btn-logout { 
        width: 45px; 
        height: 45px; 
        border-radius: 50%; 
    }
    .outer {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
      position: relative;
    }
    h2 { font-weight: 600; }
    .form-control { border-radius: 10px; }

    #notification-box {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: 500;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      z-index: 9999;
      opacity: 1;
      transition: opacity 0.5s ease;
    }
    #notification-box.error {
      background-color: #f8d7da;
      color: #842029;
      border: 1px solid #f5c2c7;
    }
    #notification-box.success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    footer { background-color: #f1f3f5; }
  </style>
</head>
<body>

<?php
if (isset($_SESSION['error'])) {
    echo '<div id="notification-box" class="error">' . htmlspecialchars($_SESSION['error']) . '</div>';
    unset($_SESSION['error']);
    echo '<script>
      setTimeout(() => {
        const box = document.getElementById("notification-box");
        if(box) {
          box.style.display = "none";
        }
      }, 2000);
    </script>';
}

if (isset($_SESSION['success'])) {
    echo '<div id="notification-box" class="success">' . htmlspecialchars($_SESSION['success']) . '</div>';
    unset($_SESSION['success']);
    echo '<script>
      setTimeout(() => {
        const box = document.getElementById("notification-box");
        if(box) {
          box.style.display = "none";
        }
      }, 2000);
    </script>';
}
?>

<header class="bg-white fixed-top">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center py-2">
        <div class="logo">LeadFlow</div>
        <ul class="list-unstyled d-flex gap-4 mb-0 navbar-links">
          <li>
            <a href="./index.php" class="nav-link py-1 px-3 text-decoration-none text-dark">
              Leads
            </a>
          </li>
          <?php if ($role === 'admin') { ?>
          <li>
            <a href="./collaborator/collaborators.php" class="nav-link py-1 px-3 text-decoration-none text-dark">
              Collaborators
            </a>
          </li>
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
    <div class="container outer text-center">
        <h2 class="text-center mb-3">Change Password</h2>
        <form method="post" action="./submit/change-password-submit.php">
          <input type="hidden" name="secure_token" value="<?php echo $token; ?>">
          <input type="hidden" name="id" value="<?php echo $user['id']; ?>" />
          <input type="password" name="old_password" class="form-control mb-3" placeholder="Old Password *" required autofocus />
          <input type="password" name="new_password" class="form-control mb-3" placeholder="New Password *" required />
          <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password *" required />
          <button type="submit" class="btn btn-primary">Update Password</button>
        </form>
        <a href="profile.php?id=<?php echo $user['id']; ?>" class="mt-3 btn btn-outline-primary rounded-pill">
            <i class="fa-solid fa-arrow-left"></i> Back to Profile
        </a>
    </div>
</main>

<footer class="mt-5 fixed-bottom text-center p-3">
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
