<?php
session_start();
require_once 'db_connection.php';

// Initialisera variabler
$message = $error = $success = '';
$name = $email = $adress = $profile_picture = '';
$orders = [];

// Kontrollera om användaren är inloggad
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

try {
    // Hämta anslutningen
    $db = DataBaseConnection::getInstance();
    $conn = $db->getConnection();

    // Hämta användardata
    $stmt = $conn->prepare("SELECT name, email, adress, profile_picture FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($name, $email, $adress, $profile_picture);
    $stmt->fetch();
    $stmt->close();

    // Uppdatera adress
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adress'])) {
        $new_adress = htmlspecialchars(trim($_POST['adress'])); // Input validering
        $updateStmt = $conn->prepare("UPDATE users SET adress = ? WHERE id = ?");
        $updateStmt->bind_param("si", $new_adress, $user_id);
        if ($updateStmt->execute()) {
            $success = "Adress uppdaterad!";
            $adress = $new_adress;
        } else {
            $error = "Kunde inte uppdatera adress.";
        }
        $updateStmt->close();
    }

    // Uppdatera lösenord
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'], $_POST['new_password'])) {
        $current_password = $_POST['password'];
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($current_password, $user['password'])) {
            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $updateStmt->bind_param("si", $new_password, $user_id);
            $updateStmt->execute();
            $updateStmt->close();
            $message = 'Lösenord uppdaterades!';
        } else {
            $error = 'Felaktigt nuvarande lösenord.';
        }
        $stmt->close();
    }

    // Uppdatera profilbild
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $imagePath = 'uploads/' . $user_id . '.jpg';
        if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $imagePath)) {
            $updateStmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
            $updateStmt->bind_param("si", $imagePath, $user_id);
            if ($updateStmt->execute()) {
                $success = 'Profilbild uppdaterades!';
                $profile_picture = $imagePath;
            } else {
                $error = 'Kunde inte uppdatera profilbild i databasen.';
            }
            $updateStmt->close();
        } else {
            $error = 'Kunde inte ladda upp bilden.';
        }
    }

    // Hämta tidigare beställningar
    $ordersStmt = $conn->prepare("
        SELECT p.product_name, o.quantity, o.order_date
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.customer_id = ?
    ");
    $ordersStmt->bind_param("i", $user_id);
    $ordersStmt->execute();
    $result = $ordersStmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    $ordersStmt->close();

} catch (Exception $e) {
    error_log("Fel vid profiluppdatering: " . $e->getMessage());
    $error = "Ett fel inträffade.";
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        h2, h3 { text-align: center; }
        input, textarea { width: 100%; padding: 10px 0; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 10px; margin: 10px 0; background: #007bff; color: white; border: none; border-radius: 5px; }
        button.logout { background: #dc3545; }
        button:hover { opacity: 0.9; }
        .error { color: red; }
        .success { color: green; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 8px; text-align: left; }
        th { background: #007bff; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Min profil</h2> <img src="<?= htmlspecialchars($profile_picture ?? 'placeholder.jpg') ?>" alt="Profilbild" width="100">
        <p><?= htmlspecialchars($message) ?></p>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <form method="POST" action="profile.php">
            <label for="name">Namn</label>
            <input type="text" id="name" value="<?= htmlspecialchars($name) ?>" readonly>
            <label for="email">E-post</label>
            <input type="email" id="email" value="<?= htmlspecialchars($email) ?>"readonly>
            <label for="adress">Adress</label>
            <textarea id="adress" name="adress" rows="4"><?= htmlspecialchars($adress) ?></textarea>
            <button type="submit">Uppdatera adress</button>
        </form>
        <form method="POST">
            <label>Nuvarande lösenord:</label>
            <input type="password" name="password" required>
            <label>Nytt lösenord:</label>
            <input type="password" name="new_password" required>
            <button type="submit">Ändra lösenord</button>
        </form>
        <form method="POST" enctype="multipart/form-data">
            <label>Profilbild:</label>
            <input type="file" name="profile_picture">
            <button type="submit">Uppdatera bild</button>
        </form>
        
        <h3>Tidigare beställningar</h3>
        <?php if (count($orders) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Produkt</th>
                        <th>Antal</th>
                        <th>Datum</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['product_name']) ?></td>
                            <td><?= htmlspecialchars($order['quantity']) ?></td>
                            <td><?= htmlspecialchars($order['order_date']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>Inga beställningar hittades.</p>
            <?php endif; ?>
            <h3>Rekommenderade produkter</h3>
            <?php $result = $conn->query("SELECT product_name, price FROM products ORDER BY RAND() LIMIT 3");
            while ($row = $result->fetch_assoc()) {
                echo "<p>{$row['product_name']} - {$row['price']} SEK</p>";
            }
            ?>
    </div>
    <div class="container">
        <button onclick="window.location.href='catalog.php'";>Startsidan</button>
        <button class="logout" onclick="window.location.href='logout.php';">Logga ut</button>
    </div>
</body>
</html>