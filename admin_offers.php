<?php
require_once 'db_connection.php';
session_start();

// Kontrollera om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_offer_id'])) {
    try {
        $offer_id = intval($_POST['delete_offer_id']);
        $stmt = getPreparedStatement("DELETE FROM offers WHERE id =?");
        $stmt->bind_param("i", $offer_id);
        if ($stmt->execute()) {
            $success = "Erbjudandet har raderats.";
        } else {
            $error = "Kunde inte ta bort erbjudandet.";
        }
        $stmt->close();
    } catch (Exception $e) {
        $error = "Ett fel inträffade: ". $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $db = DataBaseConnection::getInstance();
        $conn = $db->getConnection();

        // Hämta data från formuläret
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        $discount = floatval($_POST['discount']);
        $user_id = !empty($_POST['user_id']) ? intval($_POST['user_id']) : null;

        // Lägg till erbjudande i databasen
        $stmt = getPreparedStatement("INSERT INTO offers (title, description, discount, user_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $title, $description, $discount, $user_id);

        if ($stmt->execute()) {
            $success = "Erbjudandet lades till.";
        } else {
            $error = "Kunde inte lägga till erbjudandet: " . $stmt->error;
        }
        $stmt->close();
    } catch (Exception $e) {
        $error = "Ett fel inträffade: " . $e->getMessage();
    }
}

try {
    $db = DataBaseConnection::getInstance();
    $conn = $db->getConnection();

    // Hämta alla användare
    $usersStmt = getPreparedStatement("SELECT id, name FROM users");
    $usersStmt->execute();
    $users = $usersStmt->get_result();

    // Hämta alla erbjudanden
    $offersStmt = getPreparedStatement("SELECT o.id, o.title, o.description, o.discount, 
                                   COALESCE(u.name, 'Alla') AS user_name 
                                   FROM offers o 
                                   LEFT JOIN users u ON o.user_id = u.id");
    $offersStmt->execute();
    $offers = $offersStmt->get_result();

    $usersStmt->close();
    $offersStmt->close();
} catch (Exception $e) {
    die("Ett fel inträffade: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Hantera erbjudanden</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 1000px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        h1 { text-align: center; }
        form { margin-bottom: 20px; }
        input, textarea, select { width: 100%; padding: 10px 0; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #007bff; color: white; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hantera erbjudanden</h1>
        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>

        <form method="POST" action="admin_offers.php">
            <h2>Lägg till ett nytt erbjudande</h2>
            <input type="text" name="title" placeholder="Titel" required>
            <textarea name="description" placeholder="Beskrivning" required></textarea>
            <input type="number" step="0.01" name="discount" placeholder="Rabatt (%)" required>
            <select name="user_id">
                <option value="">Välj en användare (valfritt)</option>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($user['id']); ?>"><?= htmlspecialchars($user['name']); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Lägg till</button>
        </form>

        <h2>Befintliga Erbjudanden</h2>
        <table>
            <thead>
                <tr>
                    <th>Titel</th>
                    <th>Beskrivning</th>
                    <th>Rabatt (%)</th>
                    <th>Användare</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($offer = $offers->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($offer['title']); ?></td>
                        <td><?= htmlspecialchars($offer['description']); ?></td>
                        <td><?= htmlspecialchars($offer['discount']); ?>%</td>
                        <td><?= htmlspecialchars($offer['user_name'] ?: 'Ingen användare'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <button onclick="window.location.href='admin_dashboard.php';">Kontrollpanelen</button>
    </div>
</body>
</html>
