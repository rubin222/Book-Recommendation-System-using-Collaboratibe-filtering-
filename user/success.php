<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$ref = $_GET['khalti_ref'] ?? '';

// Optional: Fetch and show order using ref
?>
<!DOCTYPE html>
<html>
<head><title>Payment Success</title></head>
<body>
  <h2>🎉 Payment Successful!</h2>
  <p>Thank you for your order.</p>
  <p>Your Khalti Reference: <strong><?php echo htmlspecialchars($ref); ?></strong></p>
  <a href="index.php">Go to Home</a>
</body>
</html>
