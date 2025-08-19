<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

$books = getBooks();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Books - BookRec</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f7f7f7;
        }
        header {
            background-color: #4361ee;
            color: white;
            padding: 15px 0;
        }
        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }
        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: white;
            font-weight: 500;
        }
        .nav-links a:hover, .nav-links a.active {
            text-decoration: underline;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .admin-header h1 {
            font-size: 28px;
            margin: 0;
        }
        .btn {
            background-color: #4361ee;
            color: white;
            padding: 8px 14px;
            border: none;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .cart-table th, .cart-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .cart-table th {
            background-color: #f1f1f1;
        }
        .cart-table img {
            max-width: 80px;
            height: auto;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<header>
    <div class="header-inner">
        <a href="../index.php" class="logo"><i class="fas fa-book"></i> BookRec</a>
        <nav class="nav-links">
            <!-- <a href="../index.php"><i class="fas fa-home"></i> Home</a> -->
            <a href="manage_books.php" class="active"><i class="fas fa-book"></i> Manage Books</a>
            <a href="add_book.php"><i class="fas fa-plus"></i> Add Book</a>
            <!-- <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a> -->
        </nav>
    </div>
</header>

<div class="container">
    <div class="admin-header">
        <h1>Manage Books</h1>
        <a href="add_book.php" class="btn">Add New Book</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert-success">
            <?php 
            switch ($_GET['success']) {
                case 'add': echo 'Book added successfully!'; break;
                case 'update': echo 'Book updated successfully!'; break;
                case 'delete': echo 'Book deleted successfully!'; break;
            }
            ?>
        </div>
    <?php endif; ?>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td>
                        <?php if (!empty($book['image_path'])): ?>
                            <img src="../uploads/books/<?php echo htmlspecialchars($book['image_path']); ?>" alt="Cover">
                        <?php else: ?>
                            <span>No image</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                    <td>RS  <?php echo number_format($book['price'], 2); ?></td>
                    <td>
                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn">Edit</a>
                        <a href="delete_book.php?id=<?php echo $book['id']; ?>" 
                           class="btn btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
