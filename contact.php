<?php
session_start();
require './csrf.php';
$token = generate_csrf_token();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f9fafb;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: #0d6efd;
    }

    header {
      background-color: #fff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .navbar-links a {
      font-weight: 500;
      color: #343a40;
      transition: 0.2s;
    }

    .navbar-links a:hover {
      color: #0d6efd;
    }

    .contact-section {
      padding: 80px 0;
    }

    .form-wrapper {
      background-color: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .btn-primary {
      border-radius: 30px;
      padding: 10px 30px;
      font-weight: 600;
    }

    .form-img {
      border-radius: 12px;
      object-fit: cover;
      width: 100%;
      height: 100%;
      max-height: 450px;
    }

    @media (max-width: 768px) {
      .form-wrapper {
        padding: 25px;
      }

      .form-img {
        margin-bottom: 20px;
      }
    }
   .nav-link.active {
      background: #0d6efd;
      color: #fff !important;
      border-radius: 5px;
    }
    
    footer {
      background-color: #f1f3f5;
      padding: 20px 0;
      text-align: center;
    }
  </style>
</head>

<body>
  <header>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center py-3">
        <div class="logo">LeadFlow</div>
        <ul class="list-unstyled d-flex gap-4 mb-0 navbar-links">
          <li><a href="index.php" class="nav-link py-1 px-2 text-decoration-none <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
          <li><a href="contact.php" class="nav-link py-1 px-2 text-decoration-none <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
        </ul>
        <div></div>
      </div>
    </div>
  </header>

  <main>
    <section class="contact-section">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-12 col-lg-6">
            <img src="./assets/imgs/hero.jpg" alt="Contact Us" class="form-img img-fluid shadow-sm">
          </div>
          <div class="col-12 col-lg-6 mt-4 mt-lg-0">
            <div class="form-wrapper">
              <h2 class="text-center mb-4 fw-bold">Get in Touch</h2>
              <p class="text-center text-muted mb-4">Please fill out the form and our team will get back to you shortly.</p>
              <form action="submit.php" method="post" id="myForm">
                <input type="hidden" name="secure_token" value="<?php echo $token ; ?>">
                <input type="text" name="name" class="name form-control mb-3" placeholder="Your Name *" required>
                <input type="email" name="email" class="mail form-control mb-3" placeholder="Your Email *" required>
                <input type="tel" name="phone" class="tel form-control mb-3" placeholder="Your Phone *" required>
                <textarea name="comment" class="form-control mb-3" placeholder="Your Message" rows="4"></textarea>
                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Send Message</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="mt-5">
    <div class="container">
      <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
