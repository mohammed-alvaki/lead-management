<?php
require_once 'session-init.php';
require_once './admin-auth.php';
require '../db.php';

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
    <meta charset="UTF-8">
    <title>Lead Data</title>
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
            transition: all 0.3s ease-in-out; 
            border-radius: 5px; 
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
        
        .lead-card {
            margin-top: 100px;
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
            background: #ffffff;
        }

        .lead-title {
            font-size: 30px;
            color: #0d6efd;
            border-bottom: 2px solid #dee2e6;
        }

        .lead-item {
            margin-bottom: 25px;
        }

        .lead-item i {
            width: 24px;
            color: #0d6efd;
        }

        .lead-item span.label {
            font-weight: 600;
            color: #495057;
        }

        .lead-item p {
            margin: 0;
            padding-left: 30px;
            color: #212529;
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
                <div class="col-12 col-md-8 col-lg-6 col-xxl-5">
                    <div class="lead-card p-4">
                        <div class="lead-title text-center mb-4 fw-bold pb-3">
                            <i class="fas fa-user-circle"></i> Lead Info
                        </div>
                
                        <div class="lead-item">
                            <i class="fas fa-user"></i>
                            <span class="label">Name</span>
                            <p><?php echo htmlspecialchars($lead['name']); ?></p>
                        </div>
                
                        <div class="lead-item">
                            <i class="fa-solid fa-info-circle"></i>
                            <span class="label">Status</span>
                            <p><?php echo htmlspecialchars($lead['status']); ?></p>
                        </div>
                        
                        <div class="lead-item">
                            <a href="mailto:<?php echo $lead['email']; ?>" target="_blank">
                                <i class="fas fa-envelope"></i>
                            </a>
                            <span class="label">Email</span>
                            <p><?php echo htmlspecialchars($lead['email']); ?></p>
                        </div>
                
                        <div class="lead-item">
                            <a href="https://wa.me/<?php echo $lead['phone']; ?>" target="_blank"><i class="fas fa-phone"></i>
                            </a>
                            <span class="label">Phone</span>
                            <p><?php echo htmlspecialchars($lead['phone']); ?></p>
                        </div>
                
                        <div class="lead-item">
                            <i class="fas fa-comment-dots"></i><span class="label">Comment</span>
                            <p><?php echo htmlspecialchars($lead['comment']); ?></p>
                        </div>
                        
                        <div class="lead-item">
                             <i class="fa-regular fa-note-sticky"></i>
                             <span class="label">Note</span>
                            <p><?php echo htmlspecialchars($lead['note']); ?></p>
                        </div>
                
                        <div class="back-btn mt-4 d-flex justify-content-center">
                            <a href="./index.php" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left"></i> Go Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-5 text-center p-3">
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
