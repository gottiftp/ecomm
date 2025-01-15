<?php
session_start();
require_once 'db_connection.php';

$error = $success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $db = DataBaseConnection::getInstance();
        $conn = $db->getConnection();

        $username = sanitizeInput($_POST['username']);
        $password = $_POST['password'];

        //fråga till admin_users
        $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($admin = $result->fetch_assoc()) {
            //verifiera lösenord
            if (password_verify($password, $admin['password_hash'])) {
                $_SESSION['admin_id'] = $admin['id'];
                header("Location: admin_dashboard.php");
                exit;
            } else {
                $error = "Felaktigt användarnamn eller lösenord";
            }
        } else {
            $error = "Felaktigt användarnamn eller lösenord";
        }
        $stmt->close();
    } catch (Exception $e) {
        error_log("Inloggningsfel: " . $e->getMessage());
        $error = "Ett systemfel inträffade";
        error_log("Databasfel: " . $e->getMessage());
        die("Ett fel inträffade vid hämtning av statistik.");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .login-container { width: 300px; margin: 100px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        input { width: 100%; padding: 10px 0; margin: 10px 0; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; }
        button:hover { background: #0056b3; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="admin_login.php">
            <input type="text" name="username" placeholder="Användarnamn" required>
            <input type="password" name="password" placeholder="Lösenord" required>
            <button type="submit">Logga in</button>
        </form>
    </div>
</body>
</html>