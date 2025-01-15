<?php
//inkludera databas anslutning
require_once 'db_connection.php';
$error = $success = '';

//Kontrollera om formläret skickats med POST metoden
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        //Hämta en databasanslutning via singleton mönstret
        $db = DataBaseConnection::getInstance();
        $conn = $db->getConnection();
        
        //hämta och sanera användarens input
        $name = sanitizeInput($_POST["name"]); //Användarnamn 
        $email = sanitizeInput($_POST["email"]); //E-post
        $password = $_POST["password"]; //Lösenord (hashas senare)

        // Validera input
        if (empty($name) || empty($email) || empty($password)) {
            throw new Exception("Alla fält måste fyllas i.");
        }

        // Validera email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Ogiltig e-postadress.");
        }

        // Kontrollera om e-post redan används
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email); //bind användarens e-post som parameter
        $checkEmail->execute();
        $checkEmail->store_result(); //lagra resultat och kontrollera antal radere
        
        if ($checkEmail->num_rows > 0) {
            //om en rad hittas är e-postadressen redan registrerad
            throw new Exception("E-postadressen är redan registrerad.");
        }
        $checkEmail->close(); //ständ det förberedda uttalandet

        // Hasha lösenord
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Lägg till användaren i databasen
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password_hash); // bind parametrar
        
        if ($stmt->execute()) {
            //om frågan lyckas visa ett framgångs meddelande
            $success = "Registrering lyckades! Du kan nu logga in.";
        } else {
            //om frågan misslyckas, kasta ett undantag med detaljer
            throw new Exception("Registrering misslyckades: " . $stmt->error);
        }
        $stmt->close(); //stäng frågan
        
    } catch (Exception $e) {
        //fånga eventuella undantag och spara felmeddelandet.
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrera konto</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 400px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        h2 { text-align: center; }
        input { width: 100%; padding: 10px 0; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 10px; background: #5cb85c; color: white; border: none; border-radius: 5px; }
        button:hover { background: #4cae4c; }
        .error { color: red; }
        .success { color: green; } 
    </style>
</head>
<body>
    <div class="container">
        <h2>Registrera konto</h2>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <form method="POST" action="register.php">
            <input type="text" name="name" placeholder="Namn" required>
            <input type="email" name="email" placeholder="E-post" required>
            <input type="password" name="password" placeholder="Lösenord" required>
            <button type="submit">Registrera</button>
        </form>
        <p style="text-align: center;">Har du redan ett konto? <a href="login.php">Logga in</a></p>
    </div>
</body>
</html>