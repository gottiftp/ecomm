<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";

try {
    $db = DataBaseConnection::getInstance();
    $conn = $db->getConnection();

    // Hämta produkter i kundvagnen
    $stmt = $conn->prepare("SELECT c.product_id, c.quantity, p.price 
                            FROM cart c 
                            JOIN products p ON c.product_id = p.id 
                            WHERE c.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cartItems = $stmt->get_result();

    if ($cartItems->num_rows === 0) {
        $message = "Din kundvagn är tom!";
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $cartItems->num_rows > 0) {
        // Hämta adress från POST
        $adress = $_POST['adress'] ?? '';

        if (empty($adress)) {
            $message = "Adress krävs för att slutföra beställningen.";
        } else {
            while ($item = $cartItems->fetch_assoc()) {
                $product_id = $item['product_id'];
                $quantity = $item['quantity'];
                $stmtInsert = $conn->prepare("INSERT INTO orders (customer_id, product_id, quantity, status) 
                                              VALUES (?, ?, ?, 'pending')");
                $stmtInsert->bind_param("iii", $user_id, $product_id, $quantity);
                $stmtInsert->execute();
            }

            // Töm kundvagnen
            $stmtClear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmtClear->bind_param("i", $user_id);
            $stmtClear->execute();

            $message = "Din beställning har lagts till!";
        }
    }
} catch (Exception $e) {
    $message = "Ett fel inträffade: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        form input, form button, form textarea { width: 100%; margin: 10px 0; padding: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        form button { background: #007bff; color: white; cursor: pointer; }
        form button:hover { background: #0056b3; }
        .message { margin: 10px 0; padding: 10px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border-color: #c3e6cb; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Checkout</h1>
        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'har lagts till') !== false ? 'success' : '' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($cartItems->num_rows > 0): ?>
            <h2>Leveransadress</h2>
            <form method="POST" action="checkout.php">
                <textarea name="adress" rows="4" placeholder="Ange din adress här"></textarea>
                <button type="submit">Slutför beställning</button>
            </form>
        <?php else: ?>
            <p>Din kundvagn är tom. <a href="catalog.php">Gå tillbaka till katalogen</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
