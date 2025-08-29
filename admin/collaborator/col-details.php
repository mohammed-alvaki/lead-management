<?php
require_once '../session-init.php';
require_once './../admin-auth.php';
require_once '../../db.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

try {
    if (ctype_digit($id)) {
        $stmt = $pdo->prepare("SELECT * FROM mohammed_collaborators WHERE id = ?");
        $stmt->execute([$id]);
        $collaborator = $stmt->fetch();
    } else {
        die("Collaborator not found");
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
    <meta charset="UTF-8">
    <title>Collaborator Data</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
    
        .col-card {
            margin-top: 100px;
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
        }

        .col-title {
            font-size: 30px;
            color: #0d6efd;
        }

        .col-item {
            margin-bottom: 25px;
        }

        .col-item i {
            width: 24px;
            color: #0d6efd;
        }

        .col-item span.label {
            font-weight: 600;
            color: #495057;
        }

        .col-item p {
            margin: 0;
            padding-left: 30px;
            color: #212529;
        }

        .back-btn {
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        a {
            text-decoration: none;
        }
        footer {
          background-color: #f1f3f5;
        }
    </style>
</head>
<body>

    <header class="bg-white fixed-top">
        <div class="container">
          <div class="d-flex justify-content-between align-items-center py-2">
            <div class="logo">LeadFlow</div>
            <ul class="list-unstyled d-flex gap-4 mb-0 navbar-links">
            <li>
              <a href="../index.php" 
                 class="nav-link py-1 px-3 text-decoration-none text-dark">
                 Leads
              </a>
            </li>
              <?php if ($role === 'admin') { ?>
              <li><a href="./collaborators.php" class="nav-link py-1 px-3 text-decoration-none text-dark">Collaborators</a></li>
              <?php } ?>
            </ul>
            <div class="d-flex gap-1">
                <a href="../profile.php?id=<?php echo $user_id ; ?>" class="btn-profile btn btn-dark d-flex justify-content-center align-items-center">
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
                <div class="col-12 col-md-8 col-xl-6 col-xxl-5">
                    <div class="col-card bg-white p-5">
                        <div class="col-title fw-bold text-center mb-2">
                            <i class="fas fa-user-circle"></i> Collaborator Info
                        </div>
                        <hr/>
                
                        <div class="col-item">
                            <i class="fas fa-user"></i>
                            <span class="label">Name</span>
                            <p><?php echo htmlspecialchars($collaborator['name']); ?></p>
                        </div>
                
                        <div class="col-item">
                            <a href="mailto:<?php echo $collaborator['email']; ?>" target="_blank">
                                <i class="fas fa-envelope"></i>
                            </a>
                            <span class="label">Email</span>
                            <p><?php echo htmlspecialchars($collaborator['email']); ?></p>
                        </div>
                
                        <div class="col-item">
                            <i class="fas fa-lock"></i>
                            <span class="label">Permissions</span>
                            
                            <div class="mt-3">
                                <div class="row text-center border rounded py-2 bg-light fw-semibold">
                                    <div class="col">Read</div>
                                    <div class="col">Add</div>
                                    <div class="col">Delete</div>
                                    <div class="col">Update</div>
                                </div>
                                <div class="row text-center border-start border-end border-bottom py-2">
                                    <div class="col">
                                        <i class="fas fa-check text-success"></i>
                                    </div>
                                    <div class="col">
                                        <?php echo $collaborator['can_add'] ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>'; ?>
                                    </div>
                                    <div class="col">
                                        <?php echo $collaborator['can_delete'] ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>'; ?>
                                    </div>
                                    <div class="col">
                                        <?php echo $collaborator['can_update'] ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                
                        <div class="back-btn">
                            <a href="./collaborators.php" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left"></i> Go Back
                            </a>
                        </div>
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
