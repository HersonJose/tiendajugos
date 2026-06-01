<?php
header('Content-Type: application/json');
require_once 'includes/config.php';

$conn = getConnection();
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

// ⚠️ ESTA VERSION ES SEGURA (para reviews normales)
$stmt = mysqli_prepare($conn, "SELECT user_email, comment, rating FROM reviews WHERE product_id = ? ORDER BY id DESC LIMIT 10");
mysqli_stmt_bind_param($stmt, 'i', $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$reviews = [];
while ($row = mysqli_fetch_assoc($result)) {
    $reviews[] = $row;
}

echo json_encode($reviews);
mysqli_close($conn);
?>
