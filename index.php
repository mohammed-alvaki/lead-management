<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lead Management</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: 700;
      color: #0d6efd;
    }

    header {
      background-color: #fff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .navbar-links a {
      font-weight: 500;
      transition: color 0.2s;
    }

    .navbar-links a:hover {
      color: #0d6efd;
    }

    .hero {
      background: linear-gradient(to right, #0d6efd, #66b2ff);
      color: white;
      padding: 100px 20px;
      border-bottom-left-radius: 50px;
      border-bottom-right-radius: 50px;
      text-align: center;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .hero p {
      font-size: 1.25rem;
      max-width: 600px;
      margin: 15px auto 0;
    }

    .section-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #343a40;
      text-align: center;
      margin-bottom: 2rem;
    }

    .card {
      width: 100%;
      max-width: 320px;
      border: none;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 36px rgba(0, 0, 0, 0.12);
    }

    .card img {
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
    }

    .btn-primary {
      border-radius: 50px;
      padding: 8px 24px;
    }

    footer {
      background-color: #f1f3f5;
      padding: 20px 0;
      text-align: center;
      margin-top: 60px;
    }

    @media (max-width: 576px) {
      .hero h1 {
        font-size: 2.2rem;
      }

      .hero p {
        font-size: 1rem;
      }
    }
   .nav-link.active {
      background: #0d6efd;
      color: #fff !important;
      border-radius: 5px;
    }
  </style>
</head>

<body>
  <header>
    <div class="container">
      <div class="d-flex justify-content-between align-items-center py-3">
        <div class="logo">LeadFlow</div>
        <ul class="list-unstyled d-flex gap-4 mb-0 navbar-links">
          <li><a href="index.php" class="nav-link py-1 px-2 text-decoration-none text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
          <li><a href="contact.php" class="nav-link py-1 px-2 text-decoration-none text-dark <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
        </ul>
        <div></div>
      </div>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container">
        <h1>Efficient Lead Management</h1>
        <p>Track, manage, and convert your leads with our powerful and intuitive tools.</p>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <h2 class="section-title">Our Lead Management Services</h2>
        <div class="d-flex flex-wrap justify-content-center gap-4">
          <div class="card">
            <img src="./assets/imgs/hero.jpg" class="card-img-top" alt="Lead Tracking">
            <div class="card-body">
              <h5 class="card-title">Lead Tracking</h5>
              <p class="card-text">Monitor lead activity in real-time with smart analytics and filters.</p>
              <a href="#" class="btn btn-primary">Learn More</a>
            </div>
          </div>

          <div class="card">
            <img src="./assets/imgs/hero.jpg" class="card-img-top" alt="Lead Scoring">
            <div class="card-body">
              <h5 class="card-title">Lead Scoring</h5>
              <p class="card-text">Automatically prioritize leads based on behavior and potential conversion.</p>
              <a href="#" class="btn btn-primary">Learn More</a>
            </div>
          </div>

          <div class="card">
            <img src="./assets/imgs/hero.jpg" class="card-img-top" alt="CRM Integration">
            <div class="card-body">
              <h5 class="card-title">CRM Integration</h5>
              <p class="card-text">Easily connect your leads with major CRM platforms like Salesforce and HubSpot.</p>
              <a href="#" class="btn btn-primary">Learn More</a>
            </div>
          </div>

        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <p class="mb-0">© 2025 LeadFlow. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
