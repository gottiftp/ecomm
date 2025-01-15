<?php
require_once 'db_connection.php';
session_start();

// Kolla om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

//kolla om kund-id skickades via GET
if (isset($_GET['id'])) {
    $customer_id = $_GET['id'];

    try {
        //förbered sql-fråga för att radera kund
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = getPreparedStatement($query);
        $stmt->bind_param("i", $customer_id);

        if ($stmt->execute()) {
            echo "<p class='success'>Kund borttagen!</p>";
            header("Location: admin_customers.php");
            exit;
        } else {
            echo "<p class='error'>Det gick inte att ta bort kunden.</p>";
        }
        $stmt->close();
    } catch (Exception $e) {
        echo "Ett fel inträffade: " . $e->getMessage();
    }
} else {
    echo "<p class='error'>Ingen kund vald att ta bort.</p>";
}
?>