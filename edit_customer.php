<?php
//hämta databasanslutning och starta session
require_once 'db_connection.php';
session_start();

// Kolla om admin är inloggad, annars omdirigera till inloggningssidan
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

//kolla om kund-id skickades via GET
if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];
} else {
    die("Ingen kund vald.");
}

try {
    //hämta kundens data
    $query = "SELECT name, email, adress FROM users WHERE id = ?";
    $stmt = getPreparedStatement($query); // använd helper funktion
    $stmt->bind_param("i", $customer_id); //bind parametrar till kund-ID    
    $stmt->execute(); //kör frågan
    $stmt->bind_result($name, $email, $adress); //bind resultatet till parametrar 
    $stmt->fetch(); //hämta resultat  
    $stmt->close(); // stäng frågan 

    //uppdatera uppgifter kontrollera om data skickades med POST
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        //sanera användarens input
        $new_name = sanitizeInput($_POST['name']);
        $new_email = sanitizeInput($_POST['email']);
        $new_adress = sanitizeInput($_POST['adress']);

        //Förbered SQL fråga för uppdatering
        $updateQuery = "UPDATE users SET name = ?, email = ?, adress = ? WHERE id = ?";
        $updateStmt = getPreparedStatement($updateQuery); // använd helper funktion
        $updateStmt->bind_param("sssi", $new_name, $new_email, $new_adress, $customer_id); //bind parametrar

        if ($updateStmt->execute()) {
            echo "<p class='success'>Kundinformation uppdaterad!</p>";
            //omdirigera efter uppdatering
            header("Location: admin_customers.php");
            exit;
        } else {
            echo "<p class='error'>Det gick inte att uppdatera kundens information.</p>";
        }
        $updateStmt->close();
    }
} catch (Exception $e) {
    // fånga eventuella undantag och visa felmeddelande
    echo "Ett fel inträffade: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redigera Kund</title>
</head>
<style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 50%; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        h2, h3 { text-align: center; }
        button:hover { opacity: 0.9; }
        .error { color: red; }
        .success { color: green; }
        a { display: block; text-align: center; margin: 20px 0; color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        button { width: 20%; padding: 10px; margin: 10px 0px; background: #007bff; color: white; border: none; border-radius: 5px; }
        button.logout { background: #dc3545; }
        button.edit { width: 45%; padding: 10px; margin: 10px 0; background: #007bff; color: white; border: none; border-radius: 5px; }
        button.delete { width: 45%; padding: 10px; margin: 10px 0; background: #dc3545; color: white; border: none; border-radius: 5px; }
        button:hover { opacity: 0.9; }
        input { width: 25%; padding: 10px 0; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; max-height: 10px; }
</style>
<body>
<div class="container">
    <h1>Redigera Kund</h1>
    <form method="post">
        <label for="name">Namn:</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($name) ?>" required><br>
        <label for="email">E-post:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required><br>
        <label for="adress">Adress:</label>
        <textarea name="adress" id="adress" required><?= htmlspecialchars($adress) ?></textarea><br>
        <button type="submit">Uppdatera</button>
    </form>
</div>
</body>
</html>