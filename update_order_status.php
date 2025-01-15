<?php
require_once 'db_connection.php';
session_start();

// Kontrollera om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Åtkomst nekad!"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $orderId = intval($_POST['order_id']);
        $status = sanitizeInput($_POST['status']);

        // Kontrollera giltiga statusvärden
        $validStatuses = ['pending', 'shipped', 'delivered'];
        if (!in_array($status, $validStatuses)) {
            http_response_code(400);
            echo json_encode(["error" => "Ogiltig status."]);
            exit;
        }

        // Uppdatera orderstatus i databasen
        $stmt = getPreparedStatement("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $orderId);

        if ($stmt->execute()) {
            echo json_encode(["success" => "Orderstatus uppdaterades."]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Kunde inte uppdatera orderstatus."]);
        }

        $stmt->close();
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Ett systemfel inträffade."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "Ogiltig begäran."]);
}
?>