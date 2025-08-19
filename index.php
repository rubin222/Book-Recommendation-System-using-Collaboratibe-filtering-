<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
if (!isLoggedIn() && $current_page !== 'login.php') {
    header('Location: index.php');
    exit;
}

if (isLoggedIn() && $current_page === 'login.php') {
    header('Location: index.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username'] ?? 'User');

// Fetch all books from database for display
$books = [];
$stmt = $conn->prepare("SELECT id, title, author, price, image_path, description FROM books ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $books[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard | BookRec</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <style>
    /* Reset & Base Styles */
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
      color: #333;
      line-height: 1.6;
    }

    /* Header Styles */
    header {
      width: 100%;
      background-color: #2c3e50;
      color: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .header-inner {
      max-width: 1200px;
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
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .nav-links {
      display: flex;
      gap: 20px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 5px;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .nav-links a:hover,
    .nav-links a.active {
      background-color: #3a56d4;
    }

    /* Main Content */
    main {
      flex: 1;
      width: 100%;
      padding: 40px 20px;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
    }

    /* Welcome Section */
    .welcome-section {
      background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
      color: white;
      padding: 40px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
      margin-bottom: 40px;
    }

    .welcome-section h1 {
      font-size: 2.2rem;
      margin-bottom: 10px;
    }

    .welcome-section p {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    /* Features Section */
    .features-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      margin-bottom: 40px;
    }

    .feature-card {
      background: white;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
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

    /* Admin Section */
    .admin-section {
      padding: 30px;
      background: #f8f9fa;
      border-radius: 10px;
      border: 1px solid #e9ecef;
      margin-bottom: 40px;
      text-align: center;
    }

    .admin-section h2 {
      color: #2c3e50;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .admin-actions {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
    }

    /* Books Section */
    .books-section {
      margin: 60px 0;
    }

    .section-title {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 40px;
      font-size: 2rem;
      position: relative;
    }

    .section-title::after {
      content: '';
      display: block;
      width: 80px;
      height: 4px;
      background: #4361ee;
      margin: 15px auto 0;
      border-radius: 2px;
    }

    .no-books {
      text-align: center;
      padding: 40px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .no-books i {
      font-size: 3rem;
      color: #4361ee;
      margin-bottom: 20px;
    }

    .no-books p {
      color: #666;
      font-size: 1.1rem;
    }

    .books-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 30px;
    }

    .book-card {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .book-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .book-cover-container {
      position: relative;
      height: 300px;
      overflow: hidden;
    }

    .book-cover {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .book-card:hover .book-cover {
      transform: scale(1.05);
    }

    .book-cover-placeholder {
      width: 100%;
      height: 100%;
      background: #f0f4ff;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #4361ee;
    }

    .book-cover-placeholder i {
      font-size: 3rem;
    }

    .book-actions {
      position: absolute;
      bottom: 15px;
      right: 15px;
      display: flex;
      gap: 10px;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .book-card:hover .book-actions {
      opacity: 1;
    }

    .btn-cart, .btn-view {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-decoration: none;
      transition: transform 0.3s ease;
    }

    .btn-cart {
      background: #4361ee;
    }

    .btn-view {
      background: #2c3e50;
    }

    .btn-cart:hover, .btn-view:hover {
      transform: scale(1.1);
    }

    .book-info {
      padding: 20px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }

    .book-title {
      font-size: 1.1rem;
      color: #2c3e50;
      margin-bottom: 8px;
      font-weight: 600;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .book-author {
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 15px;
      font-style: italic;
    }

    .book-meta {
      margin-top: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .book-price {
      font-weight: 700;
      color: #4361ee;
      font-size: 1.1rem;
    }

    .book-rating {
      color: #ffc107;
      font-size: 0.9rem;
    }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px 20px;
      background-color: #4361ee;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s;
      gap: 8px;
      text-decoration: none;
    }

    .btn:hover {
      background-color: #3a56d4;
    }

    /* Footer */
    footer {
      width: 100%;
      background-color: #2c3e50;
      color: white;
      padding: 20px 0;
      margin-top: auto;
    }

    .footer-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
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
    }

    .footer-links a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: color 0.3s;
      font-size: 0.9rem;
    }

    .footer-links a:hover {
      color: white;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
      .header-inner {
        flex-direction: column;
        gap: 15px;
      }

      .nav-links {
        width: 100%;
        justify-content: center;
      }

      .welcome-section {
        padding: 30px 20px;
      }

      .books-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
      }

      .book-cover-container {
        height: 250px;
      }

      .admin-actions {
        flex-direction: column;
        align-items: center;
      }
    }

    @media (max-width: 480px) {
      .books-grid {
        grid-template-columns: 1fr;
      }

      .book-cover-container {
        height: 220px;
      }

      .nav-links {
        flex-direction: column;
        align-items: center;
        gap: 10px;
      }

      .feature-card {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="header-inner">
      <a href="index.php" class="logo"><i class="fas fa-book"></i> BookRec</a>
      <nav class="nav-links">
        <a href="index.php" class="active"><i class="fas fa-home"></i> Home</a>
        <a href="http://127.0.0.1:5000"><i class="fas fa-book"></i> Recommendations</a>
        <?php if (isAdmin()): ?>
          <a href="admin/manage_books.php"><i class="fas fa-cog"></i> Admin</a>
        <?php endif; ?>
        <a href="user/cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <div class="container">
      <section class="welcome-section">
        <h1>Welcome back, <?php echo $username; ?>!</h1>
        <p>Discover your next favorite book with our personalized recommendations</p>
      </section>

      <div class="features-container">
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-book-open"></i></div>
          <h3>Personalized Recommendations</h3>
          <p>Suggestions tailored to your reading preferences.</p>
          <a href="templates/rubin.html" class="btn"><i class="fas fa-search"></i> Explore Books</a>
        </div>
        <div class="feature-card">
          <div class="feature-icon"><i class="fas fa-shopping-bag"></i></div>
          <h3>Easy Purchasing</h3>
          <p>Add books to your cart and checkout securely.</p>
          <a href="user/cart.php" class="btn"><i class="fas fa-shopping-cart"></i> View Cart</a>
        </div>
      </div>

      <?php if (isAdmin()): ?>
        <section class="admin-section">
          <h2><i class="fas fa-shield-alt"></i> Admin Dashboard</h2>
          <div class="admin-actions">
            <a href="admin/add_book.php" class="btn"><i class="fas fa-plus"></i> Add New Book</a>
            <a href="admin/manage_books.php" class="btn"><i class="fas fa-edit"></i> Manage Books</a>
            <a href="admin/dashboard.php" class="btn"><i class="fas fa-chart-bar"></i> View Analytics</a>
          </div>
        </section>
      <?php endif; ?>

      <section class="books-section">
        <h2 class="section-title">Recently Released</h2>
        <?php if (count($books) === 0): ?>
          <div class="no-books">
            <i class="fas fa-book-open"></i>
            <p>No books available at the moment. Check back soon!</p>
          </div>
        <?php else: ?>
          <div class="books-grid">
            <?php foreach ($books as $book): ?>
              <div class="book-card">
                <div class="book-cover-container">
                  <?php if (!empty($book['image_path']) && file_exists('uploads/books/' . $book['image_path'])): ?>
                    <img src="uploads/books/<?php echo htmlspecialchars($book['image_path']); ?>" 
                         alt="<?php echo htmlspecialchars($book['title']); ?> Cover" 
                         class="book-cover" 
                         loading="lazy">
                  <?php else: ?>
                    <div class="book-cover-placeholder">
                      <i class="fas fa-book"></i>
                    </div>
                  <?php endif; ?>
                  <div class="book-actions">
                    <a href="user/cart.php?add=<?php echo $book['id']; ?>" class="btn-cart" title="Add to cart">
                      <i class="fas fa-cart-plus"></i>
                    </a>
                    <!-- <a href="book_details.php?id=<?php echo $book['id']; ?>" class="btn-view" title="View details">
                      <i class="fas fa-eye"></i> -->
                    </a>
                  </div>
                </div>
                <div class="book-info">
                  <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                  <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                  <div class="book-meta">
                    <span class="book-price">RS <?php echo number_format($book['price'], 2); ?></span>
                    <!-- <span class="book-rating">
                      <i class="fas fa-star"></i>
                      <i class="fas fa-star"></i>
                      <i class="fas fa-star"></i>
                      <i class="fas fa-star-half-alt"></i>
                      <i class="far fa-star"></i> -->
                    </span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <div class="footer-inner">
      <div class="footer-content">
        <p>&copy; <?php echo date('Y'); ?> BookRec - Your Personal Book Recommendation System</p>
        <div class="footer-links">
          <a href="#"><i class="fas fa-info-circle"></i> About</a>
          <a href="#"><i class="fas fa-lock"></i> Privacy Policy</a>
          <a href="#"><i class="fas fa-file-alt"></i> Terms</a>
          <a href="#"><i class="fas fa-envelope"></i> Contact</a>
        </div>
      </div>
    </div>
  </footer>

</body>
</html>