<?php
header('Content-Type: application/json');
require_once 'includes/config.php';

$conn = getConnection();

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$email      = isset($_POST['email'])      ? $_POST['email']             : '';
$comment    = isset($_POST['comment'])    ? $_POST['comment']           : '';

if (!$product_id || !$email || !$comment) {
    echo json_encode(['success' => false, 'error' => 'Campos incompletos']);
    exit;
}

// ⚠️ VULNERABLE: concatenacion directa (intencional para practica)
$query = "INSERT INTO reviews (product_id, user_email, comment, rating) 
          VALUES ($product_id, '$email', '$comment', 5)";

$result = mysqli_query($conn, $query);

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
}

mysqli_close($conn);
?>
