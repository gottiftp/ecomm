<?php
require_once 'db_connection.php';
session_start();

// Kontrollera om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Åtkomst nekad!"]);
    exit;
}

try {
    // Totalintäkter
    $totalRevenueQuery = "SELECT SUM(o.quantity * p.price) AS total_revenue 
                          FROM orders o 
                          JOIN products p ON o.product_id = p.id";
    $stmt = getPreparedStatement($totalRevenueQuery);
    $stmt->execute();
    $result = $stmt->get_result();
    $totalRevenue = $result->fetch_assoc()['total_revenue'] ?? 0;

    // Mest populära produkter
    $popularProductsQuery = "SELECT p.product_name, COUNT(o.product_id) AS quantity 
                             FROM orders o 
                             JOIN products p ON o.product_id = p.id 
                             GROUP BY p.product_name 
                             ORDER BY quantity DESC 
                             LIMIT 5";
    $stmt = getPreparedStatement($popularProductsQuery);
    $stmt->execute();
    $popularProducts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    //förbered data för graferna
    $productLabels = [];
    $productQuatitities = [];
    foreach ($popularProducts as $product) {
        $productLabels[] = $product['product_name'];
        $productQuatitities[] = $product['quantity'];
    }

    //Returnera json data
    echo json_encode([
        'totalRevenue' => $totalRevenue,
        'popularProducts' => $popularProducts,
        'productLabels' => $productLabels,
        'productQuantities' => $productQuatitities
    ]);

   
} catch (Exception $e) {
    http_response_code(500);
    echo "Ett fel inträffade: " . $e->getMessage();
}
?>
