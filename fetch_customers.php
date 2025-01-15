<?php
require_once 'db_connection.php';
session_start();

// Kontrollera att admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("HTTP/1.1 401 Unauthorized");
    exit("Åtkomst nekad.");
}

try {
    $query = "SELECT id, email, name, adress FROM users";
    $stmt = getPreparedStatement($query); //använd hjälpfunktion för statements
    $stmt->execute();
    $result = $stmt->get_result(); //stäng statement

    echo "<table>";
    echo "<tr><th>ID</th><th>Namn</th><th>E-post</th><th>Adress</th><th>Åtgärder</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['adress']}</td>";
        echo "<td>
                <div class='action-buttons'>
                    <a href='edit_customer.php?id={$row['id']}' class='edit-link'>
                        <button class='edit'>Redigera</button>
                    </a>
                    <a href='delete_customer.php?id={$row['id']}' onclick='return confirm(\"Är du säker?\")' class='delete-link'>
                        <button class='delete'>Radera</button>
                    </a>
                </div>
              </td>";
        echo "</tr>";
    }
    echo "</table>";

    $stmt->close();
} catch (Exception $e) {
    echo "Ett fel inträffade: " . $e->getMessage();
}
?>
