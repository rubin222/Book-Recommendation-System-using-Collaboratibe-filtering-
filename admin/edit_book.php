<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// if (!isAdmin()) {
//     header('Location: ../index.php');
//     exit;
// }

$error = '';
$success = '';

// Get book ID from query parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: manage_books.php');
    exit;
}

$id = (int)$_GET['id'];

// Fetch existing book data
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    header('Location: manage_books.php');
    exit;
}

// Initialize form variables with existing data
$title = $book['title'];
$author = $book['author'];
$description = $book['description'];
$price = $book['price'];
$current_image = $book['image_path'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $image = $_FILES['image'];

    if (empty($title) || empty($author) || empty($description) || empty($price)) {
        $error = 'All fields are required!';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Price must be a valid positive number!';
    } else {
        $filename = $current_image; // keep old image by default

        // Check if new image uploaded
        if ($image['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 25 * 1024 * 1024; // 25MB

            if (!in_array($image['type'], $allowed_types)) {
                $error = 'Only JPG, PNG, and GIF images are allowed!';
            } elseif ($image['size'] > $max_size) {
                $error = 'Image size must be less than 25MB!';
            } else {
                $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
                $filename = 'book_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $upload_path = '../uploads/books/' . $filename;

                if (!file_exists('../uploads/books')) {
                    mkdir('../uploads/books', 0777, true);
                }

                if (move_uploaded_file($image['tmp_name'], $upload_path)) {
                    // Delete old image if exists and different
                    if (!empty($current_image) && file_exists('../uploads/books/' . $current_image) && $current_image !== $filename) {
                        unlink('../uploads/books/' . $current_image);
                    }
                } else {
                    $error = 'Failed to upload new image!';
                }
            }
        } elseif ($image['error'] !== UPLOAD_ERR_NO_FILE) {
            // Some error other than no file uploaded
            $error = 'Error uploading image!';
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, description = ?, price = ?, image_path = ? WHERE id = ?");
            $stmt->bind_param("sssdsi", $title, $author, $description, $price, $filename, $id);

            if ($stmt->execute()) {
                $success = 'Book updated successfully!';
                $current_image = $filename;
            } else {
                $error = 'Failed to update book in database!';
                // If new image was uploaded but DB update failed, delete new uploaded image
                if ($filename !== $current_image && file_exists('../uploads/books/' . $filename)) {
                    unlink('../uploads/books/' . $filename);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Book | BookRec Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }
    header {
        background-color: #4361ee;
        padding: 1rem 0;
        color: white;
    }
    .header-inner {
        max-width: 1200px;
        margin: auto;
        padding: 0 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .logo {
        font-size: 1.5rem;
        font-weight: bold;
        color: white;
        text-decoration: none;
    }
    .nav-links a {
        margin-left: 1rem;
        color: white;
        text-decoration: none;
        font-weight: 500;
    }
    .nav-links .active {
        text-decoration: underline;
    }
    main {
        padding: 2rem 1rem;
    }
    .admin-container {
        max-width: 600px;
        margin: auto;
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        position: relative;
    }
    .admin-title {
        font-size: 1.5rem;
        color: #2c3e50;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        margin: 0;
        font-weight: 600;
    }
    .back-link {
        text-decoration: none;
        color: #4361ee;
        font-weight: bold;
        position: relative;
        z-index: 10;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    .form-control {
        width: 100%;
        padding: 0.75rem;
        font-size: 1rem;
        border: 1px solid #ccc;
        border-radius: 8px;
    }
    textarea.form-control {
        height: 100px;
        resize: vertical;
    }
    .image-preview {
        max-width: 200px;
        max-height: 200px;
        margin-top: 1rem;
        border-radius: 6px;
        display: block;
    }
    .btn {
        padding: 0.75rem 1.5rem;
        background-color: #4361ee;
        color: white;
        font-size: 1rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: block;
        margin: 2rem auto 0 auto;
    }
    .btn:hover {
        background-color: #3a56d4;
    }
    .alert {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 8px;
        font-size: 1rem;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    footer {
        background-color: #f1f1f1;
        padding: 1rem;
        text-align: center;
        margin-top: 3rem;
    }
    .footer-links a {
        margin: 0 10px;
        text-decoration: none;
        color: #555;
    }
</style>
</head>
<body>

<header>
    <div class="header-inner">
        <a href="../index.php" class="logo"><i class="fas fa-book"></i> BookRec</a>
        <nav class="nav-links">
            <a href="../index.php"><i class="fas fa-home"></i> Home</a>
            <a href="manage_books.php"><i class="fas fa-book"></i> Manage Books</a>
            <a href="edit_book.php?id=<?php echo $id; ?>" class="active"><i class="fas fa-edit"></i> Edit Book</a>
            <!-- <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a> -->
        </nav>
    </div>
</header>

<main>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title"><i class="fas fa-edit"></i> Edit Book</h1>
            <a href="manage_books.php" class="back-link"><i class="fas fa-arrow-left"></i> Back</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Book Title</label>
                <input type="text" id="title" name="title" class="form-control"
                       value="<?php echo htmlspecialchars($title); ?>" required />
            </div>

            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" id="author" name="author" class="form-control"
                       value="<?php echo htmlspecialchars($author); ?>" required />
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="form-group">
                <label for="price">Price (RS)</label>
                <input type="number" id="price" name="price" class="form-control"
                       value="<?php echo htmlspecialchars($price); ?>" step="0.01" min="0" required />
            </div>

            <div class="form-group">
                <label for="image">Book Cover Image</label><br />
                <?php if (!empty($current_image) && file_exists('../uploads/books/' . $current_image)): ?>
                    <img src="../uploads/books/<?php echo htmlspecialchars($current_image); ?>" alt="Current Image" class="image-preview" />
                <?php else: ?>
                    <span>No image uploaded</span>
                <?php endif; ?>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" />
                <small>Leave empty to keep current image</small>
            </div>

            <button type="submit" class="btn"><i class="fas fa-save"></i> Update Book</button>
        </form>
    </div>
</main>

<footer>
    <p>&copy; <?php echo date('Y'); ?> BookRec - Your Personal Book Recommendation System</p>
    <div class="footer-links">
        <a href="#">About</a>
        <a href="#">Privacy Policy</a>
        <a href="#">Terms</a>
        <a href="#">Contact</a>
    </div>
</footer>

<script>
    // Optional image preview for new upload
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                let preview = document.querySelector('.image-preview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.classList.add('image-preview');
                    e.target.parentNode.insertBefore(preview, e.target.nextSibling);
                }
                preview.src = event.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>

</body>
</html>
