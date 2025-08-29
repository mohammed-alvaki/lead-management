<?php
require_once 'session-init.php';
require_once './admin-auth.php';
require_once '../csrf.php';
require_once '../db.php';

$token = generate_csrf_token();

$id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Status filter
$statusFilter = $_GET['status'] ?? 'all';
if (!in_array($statusFilter, ['all', 'lead', 'contact', 'junk'])) {
    $statusFilter = 'all';
}

// Time filter
$timeFilter = $_GET['time'] ?? 'all';
$timeCondition = '';
switch ($timeFilter) {
    case 'today': $timeCondition = "DATE(registration_date) = CURDATE()"; break;
    case 'yesterday': $timeCondition = "DATE(registration_date) = CURDATE() - INTERVAL 1 DAY"; break;
    case 'last_week': $timeCondition = "registration_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)"; break;
    case 'last_month': $timeCondition = "registration_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)"; break;
}

// Search filter
$search = $_GET['search'] ?? '';

// Pagination
$perPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

try {
    // Determine user table
    if ($role === 'admin') {
        $userTable = 'mohammed_admins';
    } elseif ($role === 'collaborator') {
        $userTable = 'mohammed_collaborators';
    } else {
        header('Location: ./login.php');
        exit;
    }

    // leads counts
    $totalLeadsCountStmt = $pdo->query("SELECT COUNT(*) FROM mohammed_leads");
    $totalLeadsCount = $totalLeadsCountStmt->fetchColumn();
    
    // Build base query
    $query = "SELECT * FROM mohammed_leads WHERE 1=1";
    $params = [];

    // Status filter
    if ($statusFilter !== 'all') {
        $query .= " AND status = ?";
        $params[] = $statusFilter;
    }

    // Time filter
    if ($timeCondition) {
        $query .= " AND $timeCondition";
    }

    // Search filter
    if ($search !== '') {
        $query .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR comment LIKE ? OR note LIKE ?)";
        $likeSearch = "%$search%";
        $params = array_merge($params, [$likeSearch, $likeSearch, $likeSearch, $likeSearch, $likeSearch]);
    }

    // Count total leads
    $countStmt = $pdo->prepare(str_replace("*", "COUNT(*)", $query));
    $countStmt->execute($params);
    $totalLeads = $countStmt->fetchColumn();
    $totalPages = ceil($totalLeads / $perPage);

    // Add ordering and limit
    $query .= " ORDER BY registration_date DESC LIMIT $perPage OFFSET $offset";

    // Fetch leads
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $leads = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch user
    $stmt = $pdo->prepare("SELECT * FROM {$userTable} WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

} catch (PDOException $e) {
    die("Error occured when fetching data: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Leads List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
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
            transition: color 0.2s; 
        }
        .nav-link.active { 
            background: #0d6efd; 
            color: #fff !important; 
            border-radius: 5px; 
        }
        
        .btn-profile, 
        .btn-logout { 
            width: 45px; 
            height: 45px; 
            border-radius: 50%; 
        }
        
        .table-wrapper { 
            border-radius: 16px; 
            box-shadow: 0 12px 30px rgba(0,0,0,0.1); 
        }
        
        h2 { 
            font-weight: 700; 
            color: #0d6efd; 
        }
        
        thead { 
            background-color: #0d6efd; 
        }
        
        th, 
        td { 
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
        
        #success-box1, 
        #success-box2, 
        #success-box3 { 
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
        
        .dropdown-menu { 
            width: auto !important; 
            min-width: 0 !important; 
            white-space: nowrap; 
        }

        footer {
          background-color: #f1f3f5;
        }
    </style>
</head>
<body>
    
    <?php if (isset($_SESSION['deleted'])) { ?>
        <div id="success-box1">Lead deleted successfully.</div>
        <script>
          setTimeout(() => { 
              const msg = document.getElementById('success-box1'); 
              if(msg) msg.style.display='none'; 
              
          }, 1500);
        </script>
        <?php unset($_SESSION['deleted']); ?>
    <?php } ?>
    
    <?php if (isset($_SESSION['note_updated'])) { ?>
        <div id="success-box2">Note updated successfully.</div>
        <script>
          setTimeout(() => { 
              const msg = document.getElementById('success-box2'); 
              if(msg) msg.style.display='none'; 
              
          }, 1500);
        </script>
        <?php unset($_SESSION['note_updated']); ?>
    <?php } ?>
    
    <?php if (isset($_SESSION['converted'])) { ?>
        <div id="success-box3"><?php echo htmlspecialchars($_SESSION['converted']); ?></div>
        <script>
          setTimeout(() => { 
              const msg = document.getElementById('success-box3'); 
              if(msg) msg.style.display='none'; 
              
          }, 2000);
        </script>
        <?php unset($_SESSION['converted']); ?>
    <?php } ?>
    
    <header class="bg-white">
        <div class="container">
          <div class="d-flex justify-content-between align-items-center py-2">
            <div class="logo">LeadFlow</div>
            <ul class="list-unstyled d-flex gap-4 mb-0 navbar-links">
            <li>
              <a href="./index.php" 
                 class="nav-link py-1 px-3 text-decoration-none text-dark <?php echo basename($_SERVER['PHP_SELF'])=='index.php' ? 'active' : '' ?>">
                 Leads
              </a>
            </li>
              <?php if ($role === 'admin') { ?>
              <li><a href="./collaborator/collaborators.php" class="nav-link py-1 px-3 text-decoration-none text-dark <?php echo basename($_SERVER['PHP_SELF'])=='collaborators.php' ? 'active' : '' ?>">Collaborators</a></li>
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
        <section class="py-5 px-auto">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="table-wrapper bg-white p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h2><i class="fas fa-address-book me-2"></i>Leads</h2>
                                <!-- Search -->
                                <form method="GET" class="d-flex align-items-center gap-2">
                                    <input type="text" name="search" class="form-control" placeholder="Search by name, email or phone" value="<?php echo htmlspecialchars($search); ?>">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                </form>
    
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="lead-count">Count: <?php echo $totalLeadsCount; ?></div>
                                    
                                    <!-- Status Dropdown -->
                                    <div class="dropdown">
                                        <button class="btn btn-dark dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            Filter: <?php echo ucfirst($statusFilter); ?>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="filterDropdown">
                                            <li><a class="dropdown-item" href="?status=all">All</a></li>
                                            <li><a class="dropdown-item" href="?status=lead">Lead</a></li>
                                            <li><a class="dropdown-item" href="?status=contact">Contact</a></li>
                                            <li><a class="dropdown-item" href="?status=junk">Junk</a></li>
                                        </ul>
                                    </div>
                            
                                    <!-- Time Dropdown -->
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="timeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            Time: <?php echo ucfirst(str_replace('_', ' ', $timeFilter)); ?>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="timeDropdown">
                                            <li><a class="dropdown-item" href="?time=today">Today</a></li>
                                            <li><a class="dropdown-item" href="?time=yesterday">Yesterday</a></li>
                                            <li><a class="dropdown-item" href="?time=last_week">Last Week</a></li>
                                            <li><a class="dropdown-item" href="?time=last_month">Last Month</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
    
    
                            <?php if (!$leads) { ?>
                                <div class="alert alert-light">No leads found.</div>
                            <?php } else { ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100 align-middle">
                                        <thead class="text-white">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Phone</th>
                                            <th>Comment</th>
                                            <th>Note</th>
                                            <th>Registration Date</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($leads as $lead) { ?>
                                            <tr>
                                                <td>
                                                    <a class="text-decoration-none" href="./lead-details.php?id=<?php echo $lead['id']; ?>">
                                                        <?php echo htmlspecialchars($lead['name']); ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="d-flex gap-1 flex-nowrap">
                                                        <a href="mailto:<?php echo htmlspecialchars($lead['email']); ?>" target="_blank">
                                                            <i class="fa-solid fa-envelope fa-lg me-1" style="color: #e24612;"></i>
                                                        </a>
                                                        <?php echo htmlspecialchars($lead['email']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($lead['status']); ?></td>
                                                <td>
                                                    <span class="d-flex gap-1 flex-nowrap">
                                                        <a href="https://wa.me/<?php echo htmlspecialchars($lead['phone']); ?>" target="_blank">
                                                            <i class="fa-brands fa-whatsapp fa-lg me-1" style="color: #25c154;"></i>
                                                        </a>
                                                        <?php echo htmlspecialchars($lead['phone']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($lead['comment']); ?></td>
                                                <td><?php echo htmlspecialchars($lead['note']); ?></td>
                                                <td><?php echo htmlspecialchars($lead['registration_date']); ?></td>
                                                <td>
                                                    <!-- admin/collaborator action buttons -->
                                                    <div class="d-flex gap-1">
                                                        <?php if ($role === 'admin') { ?>
                                                            <a href="edit-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                                                <i class="fa-regular fa-pen-to-square"></i>
                                                            </a>
                                                            <button class="btn btn-info btn-sm add-note-btn"
                                                                data-id="<?php echo $lead['id']; ?>"
                                                                data-note="<?php echo htmlspecialchars($lead['note']); ?>"
                                                                title="Add Note">
                                                                <i class="fa-regular fa-note-sticky"></i>
                                                            </button>
                                                            <button class="btn btn-dark btn-sm" type="button" title="convert" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fa-solid fa-share-from-square"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end p-0 overflow-hidden">
                                                                <li><form method="post" action="./submit/convert-lead-submit.php">
                                                                    <input type="hidden" name="id" value="<?php echo $lead['id']; ?>" />
                                                                    <input type="hidden" name="status" value="lead" />
                                                                    <button type="submit" class="dropdown-item">Lead</button>
                                                                </form></li>
                                                                <li><form method="post" action="./submit/convert-lead-submit.php">
                                                                    <input type="hidden" name="id" value="<?php echo $lead['id']; ?>" />
                                                                    <input type="hidden" name="status" value="contact" />
                                                                    <button type="submit" class="dropdown-item">Contact</button>
                                                                </form></li>
                                                                <li><form method="post" action="./submit/convert-lead-submit.php">
                                                                    <input type="hidden" name="id" value="<?php echo $lead['id']; ?>" />
                                                                    <input type="hidden" name="status" value="junk" />
                                                                    <button type="submit" class="dropdown-item">Junk</button>
                                                                </form></li>
                                                            </ul>
                                                            <button class="btn btn-danger btn-sm delete-lead"
                                                                data-id="<?php echo $lead['id']; ?>"
                                                                data-name="<?php echo htmlspecialchars($lead['name']); ?>"
                                                                title="Delete">
                                                                <i class="fa-regular fa-trash-can"></i>
                                                            </button>
                                                        <?php } else { ?>
                                                            <?php if ($user['can_update'] == 1) { ?>
                                                                <a href="edit-lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                                </a>
                                                            <?php } ?>
                                                            <?php if ($user['can_add'] == 1) { ?>
                                                                <button class="btn btn-info btn-sm add-note-btn"
                                                                    data-id="<?php echo $lead['id']; ?>"
                                                                    data-note="<?php echo htmlspecialchars($lead['note']); ?> "
                                                                    title="Add Note">
                                                                    <i class="fa-regular fa-note-sticky"></i>
                                                                </button>
                                                            <?php } ?>
                                                            <?php if ($user['can_delete'] == 1) { ?>
                                                                <button class="btn btn-danger btn-sm delete-lead"
                                                                    data-id="<?php echo $lead['id']; ?>"
                                                                    data-name="<?php echo htmlspecialchars($lead['name']); ?>"
                                                                    title="Delete">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                </button>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                    
                                    <?php if ($totalPages > 1) { ?>
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination justify-content-center mt-3">
                                            <!-- Previous -->
                                            <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                                                <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $statusFilter; ?>&time=<?php echo $timeFilter; ?>">&laquo;</a>
                                            </li>
                                    
                                            <?php
                                            $start = max(1, $page - 1);
                                            $end = min($totalPages, $start + 2);
                                            if($end - $start < 2) {
                                                $start = max(1, $end - 2);
                                            }
                                    
                                            for($i = $start; $i <= $end; $i++){ ?>
                                                <li class="page-item <?php if($i == $page) echo 'active'; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $statusFilter; ?>&time=<?php echo $timeFilter; ?>">
                                                        <?php echo $i; ?>
                                                    </a>
                                                </li>
                                            <?php } ?>
                                    
                                            <!-- Next -->
                                            <li class="page-item <?php if($page >= $totalPages) echo 'disabled'; ?>">
                                                <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $statusFilter; ?>&time=<?php echo $timeFilter; ?>">&raquo;</a>
                                            </li>
                                        </ul>
                                    </nav>
                                    <?php } ?>

                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <?php if ($role === 'admin' || ($role === 'collaborator' && $user['can_add'] == 1)) { ?>
            <a href="./create-lead.php" class="btn btn-primary btn-create d-flex justify-content-center align-items-center" title="Create Lead">
                <i class="fa-solid fa-plus fa-lg text-white"></i>
            </a>
        <?php } ?>
    </main>
    
    <footer class="mt-5 fixed-bottom text-center p-3">
        <div class="container">
          <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
        </div>
    </footer>
    
    <!-- Add Note Modal -->
    <div class="modal fade" id="addNoteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="addNoteForm" method="post" action="./submit/add-note-submit.php">
                <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                <input type="hidden" name="lead_id" id="noteLeadId" />
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Note</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <textarea name="note" id="noteTextarea" class="form-control" rows="4" placeholder="Enter your note here..." required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Note</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="./submit/delete-lead-submit.php" method="post">
                    <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                    <input type="hidden" name="id" id="deleteLeadId" />
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete <strong id="leadNameToDelete"></strong>?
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
        document.querySelectorAll('.delete-lead').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                document.getElementById('deleteLeadId').value = id;
                document.getElementById('leadNameToDelete').innerText = name;
                const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
                modal.show();
            });
        });
    
        document.querySelectorAll('.add-note-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const note = this.getAttribute('data-note') || '';
                document.getElementById('noteLeadId').value = id;
                document.getElementById('noteTextarea').value = note;
                const modal = new bootstrap.Modal(document.getElementById('addNoteModal'));
                modal.show();
            });
        });
    </script>
</body>
</html>
