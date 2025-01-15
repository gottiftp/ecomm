<?php
//inkludera databasanslutning och starta session
require_once 'db_connection.php';
session_start();

$error = ''; //variabel för att lagra felmeddelanden

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $db = DataBaseConnection::getInstance(); //Hämta databasanslutningen
        $conn = $db->getConnection();

        $email = sanitizeInput($_POST['email']); //sanera inmatade e-post
        $password = $_POST['password']; //Hämta lösenord

        // förberett statement för att förhindra SQL-i. hämta baserat på e-post
        $stmt = getPreparedStatement("SELECT id, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email); //bind e-post som parametrar
        $stmt->execute();
        $result = $stmt->get_result(); //hämta resultat

        if ($user = $result->fetch_assoc()) {
            // verfiera lösenord med password_verify
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id']; //spara användarens id i session
                header("Location: catalog.php"); //omdirigera till profilsidan
                exit;
            } else {
                $error = "Felaktigt användarnamn eller lösenord"; //felmeddelande för fel lösenord
            }
        } else {
            $error = "Felaktigt användarnamn eller lösenord"; // Felmeddelande för okänd användare
        }
        $stmt->close(); //stäng elementet
    } catch (Exception $e) {
        //logga fel och visa generellt meddelande
        error_log("Inloggningsfel: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logga in</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 400px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        h2 { text-align: center; }
        input { width: 100%; padding: 10px 0; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; }
        button:hover { background: #0056b3; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Logga in</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="login.php">
            <input type="email" name="email" placeholder="E-post" required>
            <input type="password" name="password" placeholder="Lösenord" required>
            <button type="submit">Logga in</button>
        </form>
        <p style="text-align: center;">Har du inget konto? <a href="register.php">Registrera dig här</a></p>
    </div>
</body>
</html>