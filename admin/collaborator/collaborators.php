<?php
require_once '../session-init.php';
require_once './../admin-auth.php';
require_once '../../db.php';

$id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM mohammed_collaborators ORDER BY creation_date DESC");
    $stmt->execute();
    $collaborators = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->prepare("SELECT * FROM mohammed_admins WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
} catch (PDOException $e) {
    die("Error occured when fetching data: " . $e->getMessage());
}

    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Collaborators List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .logo {
          font-size: 1.8rem;
          font-weight: 700;
          color: #0d6efd;
        }
    
        header {
          box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
    
        .navbar-links a {
          font-weight: 500;
          transition: color 0.2s;
        }
        
        .btn-profile, .btn-logout{
            width: 45px;
            height: 45px;
            border-radius: 50%;
        }
        
        section{
            margin: 60px auto;
        }
        
        .table-wrapper {
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }
        h2 {
            font-weight: 700;
            color: #0d6efd;
        }
        thead {
            background-color: #0d6efd;
        }
        th, td {
            padding: 14px 12px;
            vertical-align: middle;
        }
        tbody tr:hover {
            background-color: #f1f3f5;
            transition: background-color 0.3s;
        }
        .btn-create {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            position: fixed;
            right: 15px;
            bottom: 20px;
            z-index: 10000;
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
        .nav-link.active {
          background: #0d6efd;
          color: #fff !important;
          border-radius: 5px;
        }
        footer {
          background-color: #f1f3f5;
        }
    </style>
</head>
<body>
<main>
    
      <?php if (isset($_SESSION['deleted'])) { ?>
        <div id="success-box">Collaborator deleted successfully.</div>
        <script>
          setTimeout(() => {
            const msg = document.getElementById('success-box');
            if (msg) {
              msg.style.display = 'none';
            }
          }, 800);
        </script>

        <?php unset($_SESSION['deleted']); ?>
      <?php } ?>
  
    <header class="bg-white">
        <div class="container">
          <div class="d-flex justify-content-between align-items-center py-2">
            <div class="logo">LeadFlow</div>
            <ul class="list-unstyled d-flex gap-4 mb-0 navbar-links">
              <li><a href="./../index.php" class="nav-link py-1 px-2 text-decoration-none text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?> ">Leads</a></li>
              <li><a href="./collaborators.php" class="nav-link py-1 px-2 text-decoration-none text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'collaborators.php' ? 'active' : ''; ?>">Collaborators</a></li>
            </ul>
            <div class="d-flex gap-1">
                <a href="./../profile.php?id=<?php echo $user['id']; ?>" class="btn-profile btn btn-dark d-flex justify-content-center align-items-center" target="_blank">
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
        <section class="py-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="table-wrapper bg-white p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h2><i class="fas fa-users-cog me-2"></i>Collaborators</h2>
                                <div class="col-count">Collaborators Count: <?php echo count($collaborators); ?></div>
                            </div>
    
                            <?php if (!$collaborators) { ?>
                                <div class="alert alert-light">No collaborators found.</div>
                            <?php } else { ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100 align-middle">
                                        <thead class="text-white">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Creation Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($collaborators as $collaborator) { ?>
                                                <tr>
                                                    <td>
                                                        <a class="text-decoration-none" href="./col-details.php?id=<?php echo $collaborator['id']; ?>" target="_blank">
                                                            <?php echo htmlspecialchars($collaborator['name']); ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="d-flex gap-1 flex-nowrap">
                                                            <a href="mailto:<?php echo htmlspecialchars($collaborator['email']); ?>" target="_blank">
                                                                <i class="fa-solid fa-envelope fa-lg me-1" style="color: #e24612;"></i>
                                                            </a>
                                                            <?php echo htmlspecialchars($collaborator['email']); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($collaborator['creation_date']); ?></td>
                                                    <td>
                                                        <span class="d-flex gap-1">
                                                            <a href="edit-col.php?id=<?php echo $collaborator['id']; ?>" class="btn btn-warning btn-sm">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                            </a>
                                                            <button class="btn btn-danger btn-sm delete-lead"
                                                                    data-id="<?php echo $collaborator['id']; ?>"
                                                                    data-name="<?php echo htmlspecialchars($collaborator['name']); ?>">
                                                                <i class="fa-regular fa-trash-can"></i>
                                                            </button>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <a href="./add-col.php?id=<?php echo htmlspecialchars($id);?>" class="btn btn-primary btn-create d-flex justify-content-center align-items-center">
            <i class="fa-solid fa-plus fa-lg text-white"></i>
        </a>
    </main>

    <footer class="mt-5 fixed-bottom text-center p-3">
        <div class="container">
          <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
        </div>
    </footer>
    
    
<!-- Deletion Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="col-delete-submit.php" method="post">
                <input type="hidden" name="id" id="deleteColId">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="colNameToDelete"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../submit/logout-submit.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to logout?
                </div>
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
    document.querySelectorAll('.delete-lead').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');

            document.getElementById('deleteColId').value = id;
            document.getElementById('colNameToDelete').innerText = name;

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        });
    });
</script>
</body>
</html>
