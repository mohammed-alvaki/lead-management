<?php
session_start();
if (!isset($_SESSION['submitted'])) {
    header('Location: index.php');
    exit;
}
unset($_SESSION['submitted']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Thank You</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f9fafb;
      color: #333;
    }

    .thank-you-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 40px 20px;
    }

    .thank-you-card {
      background: #ffffff;
      padding: 60px 40px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      max-width: 500px;
      width: 100%;
    }

    .thank-you-card h1 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .thank-you-card p {
      font-size: 1.25rem;
      color: #6c757d;
      margin-bottom: 30px;
    }

    .check-icon {
      font-size: 4rem;
      color: #28a745;
      margin-bottom: 20px;
    }

    .btn-primary {
      padding: 12px 30px;
      font-weight: 600;
      border-radius: 30px;
    }
  </style>
</head>

<body>
  <main class="thank-you-container">
    <div class="thank-you-card">
      <div class="check-icon">✔</div>
      <h1>Thank You</h1>
      <p>We will get back to you soon</p>
      <a href="contact.php" class="btn btn-primary">Go Back</a>
    </div>
  </main>
</body>

</html>
