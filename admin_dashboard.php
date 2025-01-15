<?php
require_once 'db_connection.php';
session_start();

// Kolla om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
try {
    // Hämta databasanslutning via singletonmönstret
    $db = DataBaseConnection::getInstance();
    $conn = $db->getConnection();

    // Hämta antal kunder från databasen med ett förberett statement
    $stmt = getPreparedStatement("SELECT COUNT(*) AS total_customers FROM users");
    $stmt->execute(); //kör frågan
    $result = $stmt->get_result(); // hämta resultat
    $total_customers = $result->fetch_assoc()['total_customers'];
    $stmt->close(); // Stäng statement efter användning

    // Hämta antal ordrar
    $stmt = getPreparedStatement("SELECT COUNT(*) AS total_orders FROM orders");
    $stmt->execute();
    $result = $stmt->get_result();
    $total_orders = $result->fetch_assoc()['total_orders'];
    $stmt->close();

    // Hämta totala intäkter genom att multiplicera mängden (quantity) med priset (price)
    $stmt = getPreparedStatement(
        "SELECT SUM(orders.quantity * COALESCE(products.price, 0)) AS total_revenue 
         FROM orders 
         JOIN products ON orders.product_id = products.id"
    );
    $stmt->execute();
    $result = $stmt->get_result();
    $total_revenue = $result->fetch_assoc()['total_revenue'] ?? 0; // Om inget resultat, sätt till 0
    $stmt->close();
    

} catch (Exception $e) {
    // Logga felet och visa ett användarvänligt meddelande
    error_log("Databasfel: " . $e->getMessage());
    die("Ett fel inträffade vid hämtning av statistik: " . $e->getMessage());
}

if ($conn->connect_error) {
    die("Anslutningsfel: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 1000px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        h1 { text-align: center; }
        .stats { display: flex; justify-content: center;  margin: 20px 0; flex-wrap: wrap; }
        .stat { text-align: center; gap: 35px; background: #007bff; color: white; padding: 20px; border-radius: 8px; flex: 1 1 30%; min-width: 200px; box-sizing: border-box; }
        a { display: block; text-align: center; margin: 20px 0; color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        button { width: 100%; padding: 15px; margin: 8px 0; background: #33acff; color: white; border: none; border-radius: 5px; }
        button.logout { background: #dc3545; }
        button:hover { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Välkommen, Admin</h1>
         <!-- Visa statistik om kunder -->
        <div class="stat">
            <h2><?= $total_customers?></h2>
            <p>Kunder</p>
        </div>
        <br>
         <!-- Visa statistik om beställningar -->
        <div class="stat">
            <h2><?= $total_orders ?></h2>
            <p>Beställningar</p>
        </div>
        <br>
         <!-- Visa statistik om intäkter -->
        <div class="stat">
            <h2><?= number_format($total_revenue, 2, ',', '') ?> SEK</h2>
            <p>Totala intäkter</p>
        </div>
    </div>
    <div class="container">
        <button onclick="window.location.href='admin_customers.php'">Hantera Kunder</button>
        <button onclick="window.location.href='admin_orders.php'">Hantera Ordrar</button>
        <button onclick="window.location.href='admin_offers.php'">Hantera erbjudanden</button>
        <button onclick="window.location.href='admin_statistics.php'">Visa statistik</button>
        <button class="logout" onclick="window.location.href='logout.php';">Logga ut</button>
    </div>
</body>
</html>