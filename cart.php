<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $db = DataBaseConnection::getInstance();
    $conn = $db->getConnection();

    // Hämta produkter i kundvagnen
    $stmt = $conn->prepare("SELECT c.product_id, p.product_name, p.price, c.quantity
                            FROM cart c
                            JOIN products p ON c.product_id = p.id
                            WHERE c.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cartItems = $stmt->get_result();

    $total = 0;
} catch (Exception $e) {
    die("Ett fel inträffade: " . $e->getMessage());
}

// Uppdatera antal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
    try {
        foreach ($_POST['quantities'] as $product_id => $quantity) {
            $quantity = max(1, (int)$quantity);
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("iii", $quantity, $user_id, $product_id);
            $stmt->execute();
        }
        header("Location: cart.php");
        exit;
    } catch (Exception $e) {
        die("Ett fel inträffade: " . $e->getMessage());
    }
}

// Ta bort produkt
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    try {
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        header("Location: cart.php");
        exit;
    } catch (Exception $e) {
        die("Ett fel inträffade: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Kundvagn</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        button { width: 200px; padding: 10px; margin: 10px 0; background: #007bff; color: white; border: none; border-radius: 5px; }
        button.logout { background: #dc3545; }
        button:hover { opacity: 0.9; }
        .cart-container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .total { text-align: right; font-weight: bold; margin-top: 20px; }
        .checkout-btn { display: block; width: 200px; margin: 20px auto; padding: 10px; background: #28a745; color: white; text-align: center; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="cart-container">
        <h1>Din Kundvagn</h1>
        <form method="POST" action="cart.php">
            <?php if ($cartItems->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produkt</th>
                            <th>Pris</th>
                            <th>Antal</th>
                            <th>Totalt</th>
                            <th>Åtgärder</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $cartItems->fetch_assoc()): ?>
                            <?php $total += $item['price'] * $item['quantity']; ?>
                            <tr>
                                <td><?= htmlspecialchars($item['product_name']) ?></td>
                                <td><?= number_format($item['price'], 2, ',', '') ?> SEK</td>
                                <td>
                                    <input type="number" name="quantities[<?= $item['product_id'] ?>]" value="<?= $item['quantity'] ?>" min="1">
                                </td>
                                <td><?= number_format($item['price'] * $item['quantity'], 2, ',', '') ?> SEK</td>
                                <td>
                                    <a href="?remove=<?= $item['product_id'] ?>" style="color: red;">Ta bort</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div class="total">
                    Totalt: <?= number_format($total, 2, ',', '') ?> SEK
                </div>
                <button type="submit">Uppdatera kundvagn</button>
                <button type="button" onclick="window.location.href='catalog.php';">Startsidan</button>
                <button type="button" onclick="window.location.href='profile.php';">Din profil</button>
                <a href="checkout.php" class="checkout-btn">Gå till kassan</a>
            <?php else: ?>
                <p>Din kundvagn är tom.</p>
                <a href="catalog.php">Fortsätt handla</a>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
