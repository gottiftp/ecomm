<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = max(1, (int)$_POST['quantity']); // Minst 1

    try {
        $db = DataBaseConnection::getInstance();
        $conn = $db->getConnection();
        $user_id = $_SESSION['user_id'];

        // Kolla om produkten redan finns i kundvagnen
        $stmt = $conn->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Uppdatera antal
            $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("iii", $quantity, $user_id, $product_id);
        } else {
            // Lägg till ny produkt i kundvagnen
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $user_id, $product_id, $quantity);
        }

        if ($stmt->execute()) {
            header("Location: cart.php");
            exit;
        } else {
            throw new Exception("Kunde inte lägga till i kundvagnen");
        }
    } catch (Exception $e) {
        error_log("Fel med kundvagnen: " . $e->getMessage());
        header("Location: catalog.php");
        exit;
    }
}
?>
