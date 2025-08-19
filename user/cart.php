
<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

// Add to cart
if (isset($_GET['add'])) {
    $book_id = intval($_GET['add']);
    if ($book_id > 0) {
        addToCart($user_id, $book_id);
    }
    header('Location: cart.php');
    exit;
}

// Update quantities
// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $cart_id => $quantity) {
            $cart_id = (int)$cart_id;
            $quantity = (int)$quantity;
            
            if ($quantity > 0) {
                // Debug output (remove after testing)
                error_log("Updating cart item $cart_id to quantity $quantity");
                
                if (!updateCartItem($cart_id, $quantity, $user_id)) {
                    error_log("Failed to update cart item $cart_id");
                }
            } else {
                removeFromCart($cart_id, $user_id);
            }
        }
    }
    header('Location: cart.php');
    exit;
}

// Remove from cart
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    removeFromCart($cart_id, $user_id);
    header('Location: cart.php');
    exit;
}

$cart_items = getCartWithDetails($user_id);
$total_amount = calculateCartTotal($cart_items);

// Function to safely format numbers
function formatPrice($price) {
    // Remove any existing formatting
    $cleanPrice = is_string($price) ? str_replace(',', '', $price) : $price;
    // Convert to float and format
    return number_format((float)$cleanPrice, 2);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Head content remains the same -->
    <!-- ... -->
     <meta charset="UTF-8">
    <title>Your Cart | BookRec</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 2rem;
            background: #f5f6fa;
            color: #333;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cart-user {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 2rem;
        }

        table.cart-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .cart-table th, .cart-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eaeaea;
        }

        .cart-table th {
            background-color: #f0f0f0;
        }

        .book-info-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .cart-book-image {
            width: 70px;
            height: 90px;
            object-fit: cover;
            border-radius: 6px;
        }

        .cart-book-title {
            font-weight: 600;
        }

        .cart-book-author {
            font-size: 0.9rem;
            color: #777;
        }

        .quantity-input {
            width: 60px;
            padding: 0.4rem;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .remove-item {
            background: none;
            border: none;
            color: #e74c3c;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .cart-summary {
            margin-top: 2rem;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            align-items: center;
            background: #fff;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.07);
        }

        .total-amount {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .total-amount span {
            color: #2f80ed;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            background: #2f80ed;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            margin: 0.3rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn:hover {
            background: #2563eb;
        }

        .checkout-btn {
            background: #27ae60;
        }

        .checkout-btn:hover {
            background: #219653;
        }

        .home-btn {
            background: #6c757d;
        }

        .home-btn:hover {
            background: #5a6268;
        }

        .empty-cart {
            text-align: center;
            background: #fff;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        .empty-cart i {
            font-size: 3rem;
            color: #2f80ed;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .cart-summary {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<h1><i class="fas fa-shopping-cart"></i> Your Cart</h1>
<div class="cart-user">Hello, <?php echo htmlspecialchars($username); ?>!</div>

<?php if (empty($cart_items)): ?>
    <div class="empty-cart">
        <i class="fas fa-cart-plus"></i>
        <p>Your cart is currently empty.</p>
        <a href="../index.php" class="btn home-btn"><i class="fas fa-home"></i> Back to Home</a>
    </div>
<?php else: ?>
    <form method="POST" action="cart.php">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): 
                    $price = is_string($item['price']) ? str_replace(',', '', $item['price']) : $item['price'];
                    $subtotal = (float)$price * (int)$item['quantity'];
                ?>
                <tr>
                    <td>
                        <div class="book-info-cell">
                            <img src="../uploads/books/<?php echo htmlspecialchars($item['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                 class="cart-book-image">
                            <div>
                                <div class="cart-book-title"><?php echo htmlspecialchars($item['title']); ?></div>
                                <div class="cart-book-author">by <?php echo htmlspecialchars($item['author']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td>Rs <?php echo formatPrice($price); ?></td>
                    <td>
                        <input type="number" class="quantity-input" name="quantities[<?php echo $item['cart_id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1">
                    </td>
                    <td>Rs <?php echo formatPrice($subtotal); ?></td>
                    <td>
                        <button type="button" class="remove-item" onclick="if(confirm('Remove this item?')) location.href='cart.php?remove=<?php echo $item['cart_id']; ?>'">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <div class="total-amount">Total: <span>Rs <?php echo formatPrice($total_amount); ?></span></div>
            <div>
                <a href="../index.php" class="btn home-btn"><i class="fas fa-home"></i> Home</a>
                <button type="submit" name="update_cart" class="btn"><i class="fas fa-sync-alt"></i> Update</button>
                <a href="checkout.php" class="btn checkout-btn"><i class="fas fa-credit-card"></i> Checkout</a>
            </div>
        </div>
    </form>
<?php endif; ?>

</body>
</html>