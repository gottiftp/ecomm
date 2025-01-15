<?php
require_once 'db_connection.php';
session_start();

// Kolla om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $adress = sanitizeInput($_POST['adress']);

        // Kontrollera att alla fält är ifyllda
        if (empty($name) || empty($email) || empty($adress)) {
            throw new Exception("Alla fält måste fyllas i.");
        }

        // Förbered SQL-frågan
        $query = "INSERT INTO users (name, email, adress) VALUES (?, ?, ?)";
        $stmt = getPreparedStatement($query);
        $stmt->bind_param("sss", $name, $email, $adress);

        // Kör SQL-frågan
        if ($stmt->execute()) {
            header("Location: admin_customers.php");
            exit;
        } else {
            // Debugga SQL-fel
            error_log("SQL Error: " . $stmt->error);
            throw new Exception("Kunde inte lägga till kund. Kontrollera att e-posten är unik.");
        }
        
    } catch (Exception $e) {
        // Visa felmeddelanden för felsökning
        echo "<p style='color:red;'>Ett fel inträffade: " . $e->getMessage() . "</p>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lägg till kund</title>
</head>
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .container { max-width: 1200px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    h1 { text-align: center; }
    input, textarea { width: 100%; padding: 10px 0; margin: 10px 0; border-radius: 5px; border: 1px solid #ddd; }
    button { width: 100%; padding: 10px; margin: 10px 0; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { opacity: 0.9; }
    .error { color: red; text-align: center; }
    .success { color: green; text-align: center; }
</style>
<body>
<div class="container">
    <h1>Lägg till ny kund</h1>
    <form method="post">
        <input type="text" name="name" placeholder="Namn" required><br>
        <input type="email" name="email" placeholder="E-post" required><br>
        <textarea name="adress" placeholder="Adress" required></textarea><br>
        <button type="submit">Lägg till</button>
    </form>
</div>
</body>
</html>
