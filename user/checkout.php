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

$cart_items = getCartWithDetails($user_id);
$total_amount = calculateCartTotal($cart_items);

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout | BookRec</title>
  <script src="https://khalti.com/static/khalti-checkout.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f5f5f5;
      padding: 2rem;
      color: #333;
    }
    .checkout-container {
      background: white;
      padding: 2rem;
      border-radius: 10px;
      max-width: 600px;
      margin: 2rem auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      margin-bottom: 1rem;
    }
    .summary {
      font-size: 1.1rem;
      margin-bottom: 2rem;
    }
    .btn {
      padding: 0.75rem 1.5rem;
      background: #5c2d91;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
    }
    .btn:hover {
      background: #482076;
    }
  </style>
</head>
<body>

<div class="checkout-container">
  <h2>Checkout</h2>
  <p>Hello, <strong><?php echo htmlspecialchars($username); ?></strong></p>
  <p class="summary">Total amount to pay: <strong>Rs <?php echo number_format($total_amount, 2); ?></strong></p>

  <button id="khalti-payment-button" class="btn">Pay with Khalti</button>
</div>

<script>
  var config = {
  publicKey: "test_public_key_YOUR_KEY_HERE", // Replace with valid test key
  productIdentity: "bookrec_<?php echo $user_id; ?>",
  productName: "Book Purchase",
  productUrl: "http://localhost/book%20recommendation/user/checkout.php",
  // Add payment preferences explicitly
  paymentPreference: ["KHALTI", "MOBILE_BANKING", "EBANKING"],
  eventHandler: {
    onSuccess(payload) {
      fetch("khalti-verify.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
          token: payload.token,
          amount: payload.amount, // Use payload.amount (already in paisa)
          user_id: "<?php echo $user_id; ?>"
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) window.location.href = "success.php";
        else alert("Error: " + data.message);
      });
    },
    onError(error) {
      console.error("Khalti error:", error); // Debug detailed error
      alert("Payment failed: " + (error.message || "Check console"));
    }
  }
};

  var checkout = new KhaltiCheckout(config);
  document.getElementById("khalti-payment-button").onclick = function () {
    checkout.show({amount: <?php echo $total_amount * 100; ?>}); // Amount in paisa
  };
</script>

</body>
</html>