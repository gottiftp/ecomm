<?php
require_once 'db_connection.php';

$product_id = $_GET['id'] ?? null;
if (!$product_id) {
    die("Produkt saknas.");
}


try {
    $db = DataBaseConnection::getInstance();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("SELECT id, product_name, description, price, image_url FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        die("Produkten hittades inte.");
    }
} catch (Exception $e) {
    die("Ett fel inträffade" . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="sv">
    <head>
        <meta charset="UTF-8">
        <title><?= htmlspecialchars($product['product_name']) ?></title>
    </head>
</html>
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    h2, h3 { text-align: center; }
    input, textarea { width: 50%; padding: 10px 0; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { width: 50%; padding: 10px; margin: 10px 0; background: #007bff; color: white; border: none; border-radius: 5px; }
    button.logout { background: #dc3545; }
    button:hover { opacity: 0.9; }
    .error { color: red; }
    .success { color: green; }
    table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 8px; text-align: left; }
    th { background: #007bff; color: white; }
</style>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($product['product_name']) ?></h1>
        <img src="<?= htmlspecialchars($product['image_url'] ?? 'placeholder.jpg') ?>" alt="<? htmlspecialchars($product['product_name']) ?>" width="300">
        <p><?= htmlspecialchars($product['description']) ?></p>
        <p>Pris: <?= number_format($product['price'], 2, ',', '') ?> SEK</p>
        <form method="POST" action="add_to_cart.php">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="number" name="quantity" value="1" min="1">
            <button type="submit">Lägg i kundvagn</button>
        </form>
        <a href="catalog.php">Tillbaka till katalogen</a>
    </div>
</body>
</html>
