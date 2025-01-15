<?php
session_start();
require_once 'db_connection.php';

// Kontrollera om användaren är inloggad
$isLoggedIn = isset($_SESSION['user_id']);
$username = '';

if ($isLoggedIn) {
    try {
        $db = DataBaseConnection::getInstance();
        $conn = $db->getConnection();

        $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            $username = $user['name'];
        } else {
            // Logga ut användaren om deras session inte matchar en användare
            session_destroy();
            header("Location: login.php");
            exit;
        }
        $stmt->close();
    } catch (Exception $e) {
        error_log("Fel vid hämtning av användare: " . $e->getMessage());
    }
}

function logDetailedError($message) {
    error_log(date('[Y-m-d H:i:s] ') . $message);
}

try {
    $db = DataBaseConnection::getInstance();
    $conn = $db->getConnection();

    if (!$conn) {
        throw new Exception("Databasanslutningen misslyckades");
    }

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $productsPerPage = 9;
    $offset = ($page - 1) * $productsPerPage;

    $totalProductsQuery = "SELECT COUNT(*) as count FROM products";
    $totalProductsResult = $conn->query($totalProductsQuery);
    if ($totalProductsResult === false) {
        throw new Exception("Fel vid räkning av produkter: " . $conn->error);
    }

    $totalProducts = $totalProductsResult->fetch_assoc()['count'];
    $totalPages = ceil($totalProducts / $productsPerPage);

    $stmt = $conn->prepare("SELECT id, product_name, description, price, image_url FROM products LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $productsPerPage, $offset);
    if (!$stmt->execute()) {
        throw new Exception("Fel vid hämtning av produkter: " . $stmt->error);
    }

    $result = $stmt->get_result();
} catch (Exception $e) {
    logDetailedError("Katalogfel: " . $e->getMessage());
    die("Ett fel inträffade: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Produktkatalog</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .product-card { background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); padding: 15px; text-align: center; }
        .product-card img { max-width: 200px; height: 200px; object-fit: cover; }
        .pagination { display: flex; justify-content: center; margin-top: 20px; }
        .pagination a { margin: 0 10px; padding: 5px 10px; text-decoration: none; color: #007bff; border: 1px solid #007bff; border-radius: 4px; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background: #007bff; padding: 10px 20px; color: white; }
        .navbar a { color: white; text-decoration: none; margin: 0 10px; }
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content { display: none; position: absolute; background: white; color: black; box-shadow: 0px 8px 16px rgba(0,0,0,0.2); min-width: 160px; }
        .dropdown-content a { color: black; padding: 10px; text-decoration: none; display: block; }
        .dropdown:hover .dropdown-content { display: block; }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Produktkatalog</h1>
        <?php if ($isLoggedIn): ?>
            <div class="dropdown">
                <span>Välkommen, <?= htmlspecialchars($username) ?></span>
                <div class="dropdown-content">
                    <a href="profile.php">Min Profil</a>
                    <a href="cart.php">Kundvagn</a>
                    <a href="logout.php">Logga ut</a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php">Logga in</a>
        <?php endif; ?>
    </div>
    <?php if ($result->num_rows > 0): ?>
        <div class="product-grid">
            <?php while ($product = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <a href="product_page.php?id=<?= $product['id'] ?>">
                        <img src="<?= htmlspecialchars($product['image_url'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['product_name']) ?>">
                    </a>
                    <h3>
                        <a href="product_page.php?id=<?= $product['id'] ?>">
                            <?= htmlspecialchars($product['product_name']) ?>
                        </a>
                    </h3>
                    <p><?= htmlspecialchars($product['description']) ?></p>
                    <p><?= number_format($product['price'], 2, ',', '') ?> SEK</p>
                    <form method="POST" action="add_to_cart.php">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="number" name="quantity" value="1" min="1">
                        <button type="submit">Lägg i kundvagn</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php else: ?>
        <p>Inga produkter hittades.</p>
    <?php endif; ?>
</body>
</html>
