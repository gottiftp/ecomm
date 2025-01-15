<?php
require_once 'db_connection.php';
session_start();

// Kolla om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunder</title>
</head>
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .container { max-width: 1850px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    h2, h3 { text-align: center; }
    h1 { text-align: center;}
    button:hover { opacity: 0.9; }
    .error { color: red; }
    .success { color: green; }
    table { width: 100%; border-collapse: collapse; margin: 10px 0; border-radius: 5px; }
    table, th, td { border: 1px solid #ddd; border-radius: 5px; }
    th, td { padding: 10px; text-align: left; }
    th { background: #007bff; color: white; }
    a {  width: 100%; display: block; text-align: center; margin: 20px 0; color: #007bff; text-decoration: none; }
    a:hover { text-decoration: underline; }
    button { width: 20%; padding: 10px; margin: 10px 0px; background: #007bff; color: white; border: none; border-radius: 5px; }
    button.logout { background: #dc3545; }
    button.edit { width: 100%; padding: 10px; margin: 10px 0; background: #007bff; color: white; border: none; border-radius: 5px; }
    button.delete { width: 100%; padding: 10px; margin: 10px 0; background: #dc3545; color: white; border: none; border-radius: 5px; }
    button:hover { opacity: 0.9; }
    .action-buttons { display: flex; gap: 10px; justify-content: space-between; align-items: center; }
    .action-buttons a { text-decoration: none; }
    button.add { width: 20%; padding: 10px; margin: 10px 0; background: #5cb85c; color: white; border: none; border-radius: 5px; }
</style>
<body>
    <div id="customerList" class="container">
        <h1>Befintliga kunder</h1>
         <!-- Ursprunglig kundlista laddas här -->
         <?php
            try {
                $query = "SELECT id, email, name, adress FROM users";
                $stmt = getPreparedStatement($query);
                $stmt->execute();
                $result = $stmt->get_result();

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
    </div>
    <div class="container">
        <button id="reloadCustomers">Ladda om kunder</button>
        <button onclick="window.location.href='admin_dashboard.php'">Kontrollpanelen</button>
        <button class="add" onclick="window.location.href='add_customer.php';">Lägg till kund</button>
        <button class="logout" onclick="window.location.href='logout.php';">Logga ut</button>
    </div>
    <script>
        document.getElementById("reloadCustomers").addEventListener("click", function () {
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch_customers.php", true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        document.getElementById("customerList").innerHTML = xhr.responseText;
                        console.log("Kunder laddades framgångsrikt.");
                    } else {
                        console.error("Fel vid laddning av kunder: ", xhr.status, xhr.statusText);
                    }
                }
            };
            xhr.send();
        });
    </script>
</body>
</html>