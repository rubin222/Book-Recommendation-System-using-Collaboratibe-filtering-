<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$token = $data['token'] ?? '';
$amount = $data['amount'] ?? 0;
$user_id = $data['user_id'] ?? 0;

// Verify payment with Khalti API
$url = "https://khalti.com/api/v2/payment/verify/";
$payload = [
    'token' => $token,
    'amount' => $amount
];

$headers = [
    'Authorization: Key test_secret_key_...' // Replace with your test/live secret key
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if ($result && isset($result['idx'])) {
    // Payment successful! Save to database, clear cart, etc.
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $result['detail'] ?? 'Verification failed']);
}