<?php
require_once 'db.php'; // Ensure this is correctly set

// Add to cart function
function addToCart($user_id, $book_id) {
    global $conn;

    try {
        $book_check = $conn->prepare("SELECT id FROM books WHERE id = ?");
        $book_check->bind_param("i", $book_id);
        $book_check->execute();

        if ($book_check->get_result()->num_rows === 0) {
            error_log("Book not found: $book_id");
            return false;
        }

        $cart_check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND book_id = ?");
        $cart_check->bind_param("ii", $user_id, $book_id);
        $cart_check->execute();
        $result = $cart_check->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $new_quantity = $row['quantity'] + 1;
            $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $update->bind_param("ii", $new_quantity, $row['id']);
            return $update->execute();
        } else {
            $insert = $conn->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, 1)");
            $insert->bind_param("ii", $user_id, $book_id);
            return $insert->execute();
        }
    } catch (Exception $e) {
        error_log("Error in addToCart: " . $e->getMessage());
        return false;
    }
}

// Get cart items with book details
function getCartWithDetails($user_id) {
    global $conn;

    try {
        $stmt = $conn->prepare("
            SELECT 
                c.id as cart_id,
                c.quantity,
                b.id as book_id,
                b.title,
                b.author,
                b.price,
                b.image_path,
                b.stock,
                b.available
            FROM cart c
            JOIN books b ON c.book_id = b.id
            WHERE c.user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    } catch (Exception $e) {
        error_log("Error in getCartWithDetails: " . $e->getMessage());
        return [];
    }
}

// Update item quantity
function updateCartItem($cart_id, $quantity, $user_id) {
    global $conn;
    
    try {
        // Verify the cart item belongs to the user
        $check = $conn->prepare("SELECT id FROM cart WHERE id = ? AND user_id = ?");
        $check->bind_param("ii", $cart_id, $user_id);
        $check->execute();
        
        if ($check->get_result()->num_rows === 0) {
            error_log("Cart item $cart_id doesn't belong to user $user_id");
            return false;
        }
        
        // Verify the book is still available
        $book_check = $conn->prepare("
            SELECT b.stock 
            FROM cart c
            JOIN books b ON c.book_id = b.id
            WHERE c.id = ?
        ");
        $book_check->bind_param("i", $cart_id);
        $book_check->execute();
        $book_result = $book_check->get_result();
        
        if ($book_result->num_rows === 0) {
            error_log("Book not found for cart item $cart_id");
            return false;
        }
        
        $book = $book_result->fetch_assoc();
        if ($quantity > $book['stock']) {
            error_log("Quantity ($quantity) exceeds stock ({$book['stock']}) for cart item $cart_id");
            return false;
        }
        
        // Update the quantity
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $quantity, $cart_id);
        return $update->execute();
    } catch (Exception $e) {
        error_log("Error in updateCartItem: " . $e->getMessage());
        return false;
    }
}

// Remove item
function removeFromCart($cart_id, $user_id) {
    global $conn;

    try {
        $check = $conn->prepare("SELECT id FROM cart WHERE id = ? AND user_id = ?");
        $check->bind_param("ii", $cart_id, $user_id);
        $check->execute();

        if ($check->get_result()->num_rows === 0) {
            error_log("Cart item $cart_id doesn't belong to user $user_id");
            return false;
        }

        $delete = $conn->prepare("DELETE FROM cart WHERE id = ?");
        $delete->bind_param("i", $cart_id);
        return $delete->execute();
    } catch (Exception $e) {
        error_log("Error in removeFromCart: " . $e->getMessage());
        return false;
    }
}

// Total cart price
function calculateCartTotal($cart_items) {
    $total = 0;

    foreach ($cart_items as $item) {
        $price = is_string($item['price']) ? (float)str_replace(',', '', $item['price']) : (float)$item['price'];
        $quantity = (int)$item['quantity'];
        $total += $price * $quantity;
    }

    return $total;
}

// Check if quantity exceeds stock
function checkCartStock($cart_items) {
    $errors = [];

    foreach ($cart_items as $item) {
        if ($item['quantity'] > $item['stock']) {
            $errors[] = "Only {$item['stock']} copies available for '{$item['title']}'";
        }
    }

    return $errors;
}
?>