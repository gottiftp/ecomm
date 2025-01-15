<?php

require_once __DIR__ . '/vendor/autoload.php';
use Dotenv\Dotenv;
class DataBaseConnection {
    private static $instance = null;
    private $connection;
    private function __construct() {
        //Dotenv för säkrare variabel hantering 
        $dotenv = Dotenv::createImmutable(__DIR__);
        $dotenv->load();
        $host = $_ENV['DB_HOST'];
        $username = $_ENV['DB_USERNAME'];
        $password = $_ENV['DB_PASSWORD'];
        $database = $_ENV['DB_DATABASE'];
        //skapa anslutning
        $this->connection = new mysqli($host, $username, $password, $database);
        //kontrollera anslutning
        if ($this->connection->connect_error) {
            //logga error
            error_log("Databas anslutningen misslyckades: " . $this->connection->connect_error);
            throw new Exception("Databas anslutningen misslyckades: " . $this->connection->connect_error);
        }

        //sätter tecken till UTF-8
        $this->connection->set_charset("utf8mb4");
    }
    
    //singleton mönster för att säkerställa enbart en anslutning
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    //hämta databasanslutning
    public function getConnection() {
        return $this->connection;
    }
    
    //stäng anslutningen
    public function closeConnection() {
        if ($this->connection) {
            $this->connection->close();
            self::$instance = null;
        }
    }
    //motverka kloning av session
    private function __clone() {}
    //motverka avserialisering
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

//hjälp funktion för att förbereda ett statement
function getPreparedStatement($query) {
    $db = DataBaseConnection::getInstance();
    return $db->getConnection()->prepare($query);
}

//funktion för att sanitera och validera input
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

//global error hanterare
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    error_log("Error: [$errno]: $errstr in $errfile on line $errline");

    //beroende på error-typ så kan vi visa en användarvänlig error-sida
    if (in_array($errno, [E_USER_ERROR, E_ERROR])) {
        header("Location: error.php");
        exit;
    }

    //exekvera inte php's interna error hanterare
    return true;
}

set_error_handler("customErrorHandler");