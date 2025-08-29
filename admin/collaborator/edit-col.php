<?php
require_once '../session-init.php';
require_once '../admin-auth.php';
require_once '../../db.php';
require '../../csrf.php';

$token = generate_csrf_token();

$id      = $_GET['id'];
$role    = $_SESSION['user_role'];
$user_id = $_SESSION['user_id'];

if (!ctype_digit($id)) {
    die("Invalid ID");
}

try {
    if ($role !== 'admin') {
        die("Access denied");
    }

    $stmt = $pdo->prepare("SELECT * FROM mohammed_collaborators WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("Collaborator not found");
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
    <title>Edit Collaborator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        header {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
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
            margin-top: 50px;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            background-color: #fff;
        }

        #warning-box,
        #success-box {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            z-index: 9999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        #warning-box {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        #success-box {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        footer {
            background-color: #f1f3f5;
            padding: 1rem 0;
            text-align: center;
        }
    </style>
</head>
<body>

    <?php if(isset($_SESSION['error'])){ ?>
        <div id="warning-box"><?php echo htmlspecialchars($_SESSION['error']); ?></div>
        <script>
            setTimeout(() => { 
                const warningBox = document.getElementById('warning-box');
                if(warningBox)
                warningBox.style.display='none'; 
            }, 2000);
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php } ?>

    <?php if(isset($_SESSION['updated'])){ ?>
        <div id="success-box">Collaborator updated successfully.</div>
        <script>
            setTimeout(() => { const successBox = document.getElementById('success-box'); if(successBox) successBox.style.display='none'; }, 2000);
        </script>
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
              <li><a href="./collaborators.php" class="nav-link py-1 px-3 text-decoration-none text-dark">Collaborators</a></li>
              <?php } ?>
            </ul>
            <div class="d-flex gap-1">
                <a href="../profile.php?id=<?php echo htmlspecialchars($user_id) ; ?>" class="btn-profile btn btn-dark d-flex justify-content-center align-items-center">
                    <i class="fa-regular fa-circle-user fa-xl"></i>
                </a>
                <button class="btn-logout btn btn-danger d-flex justify-content-center align-items-center" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fa-solid fa-right-from-bracket fa-lg"></i>
                </button>
            </div>
          </div>
        </div>
    </header>
    
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-xl-6 col-xxl-5">
                <div class="form-wrapper p-4">
                    <h2 class="text-center mb-4 fw-bold">Edit Collaborator</h2>
                    <form action="./edit-col-submit.php" method="post">
                        <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
    
                        <input type="text" name="name" class="form-control mb-3" placeholder="Name *" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email *" value="<?php echo htmlspecialchars($user['email']); ?>" required>
    
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password (leave empty to keep current)</label>
                            <input type="password" name="password" class="form-control" placeholder="New password">
                        </div>
    
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Permissions</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="read" checked disabled>
                                <input type="hidden" name="can_read" value="1">
                                <label class="form-check-label" for="read">Read</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="can_add" id="add" <?php if($user['can_add']) echo 'checked'; ?>>
                                <label class="form-check-label" for="add">Add</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="can_update" id="update" <?php if($user['can_update']) echo 'checked'; ?>>
                                <label class="form-check-label" for="update">Update</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="can_delete" id="delete" <?php if($user['can_delete']) echo 'checked'; ?>>
                                <label class="form-check-label" for="delete">Delete</label>
                            </div>
                        </div>
    
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Update Collaborator</button>
                        </div>
                    </form>
    
                    <div class="text-center mt-3">
                        <a href="./collaborators.php" class="btn btn-outline-primary">
                            <i class="fa-solid fa-arrow-left me-2"></i> Go Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="mt-5 text-center">
        <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
    </footer>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="../submit/logout-submit.php" method="post">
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
