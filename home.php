<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>BookRec | Welcome</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fa;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header, footer {
      width: 100%;
      background-color: #2c3e50;
      color: white;
    }

     .footer-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
.header-inner{
        max-width: 2000px;
        margin: 0 auto;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
}
    .logo {
      font-size: 1.8rem;
      font-weight: bold;
      text-decoration: none;
      color: white;
    }

    .nav-links {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 5px;
      transition: background-color 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
      background-color: #3a56d4;
    }

    main {
      flex: 1;
      width: 100%;
      padding: 40px 30px;
    }

    .content-wrapper {
      max-width: 1200px;
      margin: 0 auto;
    }

    .welcome-section {
      background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
      color: white;
      padding: 40px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
      margin-bottom: 40px;
    }

    .features-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 50px;
      margin-bottom: 40px;
    }

    .feature-card {
      background: white;
      padding: 60px;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      border: 1px solid #e9ecef;
      transition: transform 0.3s;
    }

    .feature-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .feature-icon {
      font-size: 2.5rem;
      color: #4361ee;
      margin-bottom: 20px;
    }

    .admin-section {
      padding: 30px;
      background: #f8f9fa;
      border-radius: 10px;
      border: 1px solid #e9ecef;
      margin-bottom: 60px;
    }

    .admin-section h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    .admin-actions {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .btn {
  display: inline-block;
  padding: 10px 10px;
  background-color: #4361ee;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  font-weight: 500;
  transition: background-color 0.3s;
  
  margin-top: 15px; /* Add space above the button */
}

    .btn:hover {
      background-color: #3a56d4;
    }

    footer {
      padding: 20px 0;
    }

    .footer-content {
      text-align: center;
      width: 100%;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-top: 10px;
      flex-wrap: wrap;
      font-size: 0.95rem;
    }

    .footer-links a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: white;
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      max-width: 400px;
      animation: fadeIn 0.3s ease-in-out;
    }

    .modal-content h2 {
      color: #3a0ca3;
      margin-bottom: 10px;
    }

    .modal-content p {
      color: #333;
      margin-bottom: 20px;
    }

    .modal-content .btn-login {
      background-color: #4361ee;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }

    .modal-content .btn-login:hover {
      background-color: #3a56d4;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }

    @media (max-width: 768px) {
      .header-inner, .footer-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .nav-links {
        justify-content: center;
      }

      .features-container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="header-inner">
      <a href="#" class="logo"><i class="fas fa-book"></i> BookRec</a>
      <nav class="nav-links">
        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
      </nav>
    </div>
  </header>

  <!-- Main -->
  <main>
    <div class="container">
      <section class="welcome-section">
        <h1>Welcome to BookRec!</h1>
        <p>Your personalized book recommendation system.</p>
      </section>

      <div class="features-container">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-book-open"></i></div>
          <h3>Explore Books</h3>
          <p>Discover new books tailored to your taste.</p>
          <a href="#" class="btn" onclick="showLoginModal()">Explore Books</a>
        </div>

        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-star"></i></div>
          <h3>Rate & Review</h3>
          <p>Rate books and improve your recommendations.</p>
          <a href="#" class="btn" onclick="showLoginModal()">Rate Books</a>
        </div>

        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-shopping-bag"></i></div>
          <h3>View Cart</h3>
          <p>Securely purchase books from your wishlist.</p>
          <a href="#" class="btn" onclick="showLoginModal()">View Cart</a>
        </div>
      </div>
    </div>
  </main>

  <!-- Modal -->
  <div class="modal" id="loginModal">
    <div class="modal-content">
      <h2>Login Required</h2>
      <p>Please login first to access this feature.</p>
      <a href="login.php" class="btn-login">Login Now</a><br><br>
      <a href="#" onclick="hideLoginModal()">Cancel</a>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-inner">
      <div>
        <p>&copy; <?php echo date('Y'); ?> BookRec</p>
        <div class="footer-links">
          <a href="#">About</a>
          <a href="#">Privacy</a>
          <a href="#">Terms</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    function showLoginModal() {
      document.getElementById("loginModal").style.display = "flex";
    }

    function hideLoginModal() {
      document.getElementById("loginModal").style.display = "none";
    }
  </script>

</body>
</html>
