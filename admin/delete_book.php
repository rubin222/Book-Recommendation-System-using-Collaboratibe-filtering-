<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

// if (!isAdmin()) {
//     header('Location: ../index.php');
//     exit;
// }

// Check if id is passed and valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: manage_books.php');
    exit;
}

$id = (int)$_GET['id'];

// First, fetch the image filename to delete the image file later
$stmt = $conn->prepare("SELECT image_path FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Book not found
    header('Location: manage_books.php?error=notfound');
    exit;
}

$row = $result->fetch_assoc();
$image_path = $row['image_path'];

// Delete the book record
$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Delete the image file if it exists
    if (!empty($image_path)) {
        $file_path = '../uploads/books/' . $image_path;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    header('Location: manage_books.php?success=delete');
    exit;
} else {
    // Failed to delete
    header('Location: manage_books.php?error=deletefail');
    exit;
}
?>
