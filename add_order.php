<?php
require_once 'db_connection.php';
session_start();

//Kontrollera om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Åtkomst nekad.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $customer_id = intval($_POST['customer_id']);
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        $status = sanitizeInput($_POST['status']);

        //validera data
        if ($customer_id <= 0 || $product_id <= 0 || $quantity <= 0) {
            throw new Exception('Ogiltiga värden.');
        }

        //Lägg till order i databasen
        $stmt = getPreparedStatement("INSERT INTO orders (customer_id, product_id, quantity, status) VALUES (?,?,?,?)");
        $stmt->bind_param("iiis", $customer_id, $product_id, $quantity, $status);

        if ($stmt->execute()) {
            echo json_encode(['success' => 'Order tillagd.']);
        } else {
            throw new Exception('Kunde inte lägga till order: '. $stmt->error);
        }
        $stmt->close();
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}