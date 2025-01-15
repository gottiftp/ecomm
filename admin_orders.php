<?php
require_once 'db_connection.php';
session_start();

// Kontrollera om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

try {
    // Hämta orderdata från databasen
    $query = "SELECT o.id, u.name AS customer_name, o.status, (o.quantity * p.price) AS total_price 
              FROM orders o 
              JOIN users u ON o.customer_id = u.id 
              JOIN products p ON o.product_id = p.id";
    $stmt = getPreparedStatement($query);
    $stmt->execute();
    $orders = $stmt->get_result();
} catch (Exception $e) {
    die("Ett fel inträffade: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orderhantering</title>
<style>
    body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
    .container { max-width: 1200px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    h1 { text-align: center; }
    button:hover { opacity: 0.9; }
    table { width: 100%; border-collapse: collapse; margin: 10px 0; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 10px; text-align: left; }
    th { background: #007bff; color: white; }
    select { padding: 5px; }
    button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; }
    button.logout { background: #dc3545; }
    form { display: flex; flex-direction: column; gap: 10px; margin-top: 20px; }
    form label { font-weight: bold; }
    form input { padding: 5px; border: 1px solid #ddd; border-radius: 3px; }
    form button { align-self: flex-start; }
</style>
</head>
<body>
<div class="container">
    <h1>Orderhantering</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kund</th>
                <th>Status</th>
                <th>Totalt Pris</th>
                <th>Åtgärder</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $orders->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td>
                    <select data-order-id="<?= $row['id'] ?>" onchange="updateOrderStatus(<?= $row['id'] ?>)">
                        <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pågående</option>
                        <option value="shipped" <?= $row['status'] === 'shipped' ? 'selected' : '' ?>>Skickad</option>
                        <option value="delivered" <?= $row['status'] === 'delivered' ? 'selected' : '' ?>>Levererad</option>
                    </select>
                </td>
                <td><?= number_format($row['total_price'], 2, ',', '') ?> SEK</td>
                <td>
                    <button class="delete" onclick="deleteOrder(<?= $row['id'] ?>)">Radera</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <button onclick="window.location.href='admin_dashboard.php'">Kontrollpanelen</button>
    <button class="logout" onclick="window.location.href='logout.php'">Logga ut</button>
</div>
<div class="container">
    <form id="addOrderForm">
        <label for="customer_id">Välj Kund:</label>
        <select id="customer_id" name="customer_id" required>
            <option value="">-- Välj Kund --</option>
            <?php 
            //hämta kunder från databasen
            $stmt = getPreparedStatement("SELECT id, name FROM users");
            $stmt->execute();
            $customers = $stmt->get_result();
            while ($customer = $customers->fetch_assoc()) {
                echo "<option value='". htmlspecialchars($customer['id']). "'>". htmlspecialchars($customer['name']). "</option>";
            }
            $stmt->close();
            ?>
        </select>
        <label for="product_id">Välj produkt:</label>
        <select id="product_id" name="product_id" required>
            <option value="">-- Välj Produkt --</option>
            <?php
            //Hämta produkter ffrån databasen
            $stmt = getPreparedStatement("SELECT id, product_name FROM products");
            $stmt->execute();
            $products = $stmt->get_result();
            while ($product = $products->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($product['id']) . "'>" . htmlspecialchars($product['product_name']) . "</option>";
            }
            $stmt->close();
            ?>
        </select>
        <label for="quantity">Antal:</label>
        <input type="number" id="quantity" name="quantity" min="1" required>

        <label for="status">Status:</label>
        <select id="status" name="status">
            <option value="pending">Pågående</option>
            <option value="shipped">Skickad</option>
            <option value="delivered">Levererad</option>
        </select>
        <button type="submit">Lägg till order</button>
    </form>
</div>
<script>
function updateOrderStatus(orderId) {
    const selector = document.querySelector(`select[data-order-id="${orderId}"]`);
    const status = selector.value;

    fetch("update_order_status.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `order_id=${orderId}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.success);
        } else {
            alert("Fel: " + (data.error || "Kunde inte uppdatera orderstatus."));
        }
    })
    .catch(error => {
        alert("Ett fel inträffade: " + error.message);
    });
}

function deleteOrder(orderId) {
    if (!confirm("Är du säker att du vill radera denna order?")) {
        return;
    }

    fetch(`delete_order.php?id=${orderId}`, { method: "GET" })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.success);
            window.location.reload(); // Ladda om sidan
        } else {
            alert("Fel: " + (data.error || "Kunde inte radera order."));
        }
    })
    .catch(error => {
        alert("Ett fel inträffade: " + error.message);
    });
}

document.getElementById("addOrderForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('add_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.success);
            window.location.reload(); // Ladda om sidan för att visa den nya ordern
        } else {
            aler('Fel: ' + (data.error || 'Kunde inte lägga till ordern.'));
        }
    })
    .catch(error => {
        alert('Ett fel inträffade:'+ error.message);
    });
});
</script>
</body>
</html>
