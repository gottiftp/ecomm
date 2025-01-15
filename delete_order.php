<?php
require_once 'db_connection.php';
session_start();

//kontrollera om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Åtkomst nekad."]);
    exit;
}

//kontrollera att ett order-ID har skickats
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Ogiltigt order-ID."]);
    exit;
}

$order_id = intval($_GET['id']);

try {
    //förbered SQL-frågan för att radera ordern
    $stmt = getPreparedStatement("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            //order raderad
            echo json_encode(["success" => "Order med ID {$order_id} har raderats."]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Order med ID {$order_id} hittades inte."]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Kunde inte radera ordern."]);
    }

    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Ett fel inträffad: " . $e->getMessage()]);
}
?>