<?php
// Databaseverbinding via MySQLi (voorkomt SQL-injectie samen met prepared statements)
// MySQLi staat voor MySQL Improved.
// In tegenstelling tot PDO werkt MySQLi alleen met MySQL/MariaDB-databases, maar het heeft dezelfde soort methodes (->prepare(), ->execute(), ->fetch_all(), etc.)
$db_host = 'localhost';
$db_naam = 'destinations';
$db_user = 'root';
$db_wachtwoord = 'root';

// Zorg ervoor dat fouten worden weergegeven als uitzonderingen.
// Standaard zegt MySQLi niets: een foute query levert gewoon false op, en als jij daar niet expliciet op controleert, gaat je script stil door alsof er niets aan de hand is met verwarrende bugs tot gevolg.
// Met MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT gooit MySQLi een uitzondering (mysqli_sql_exception) als er iets misgaat.
// Dit is het MySQLi-equivalent van PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Maak een MySQLi-object aan voor de databaseverbinding
try {
    $conn = new mysqli($db_host, $db_user, $db_wachtwoord, $db_naam);

    // Stel de tekenset in op utf8mb4, zodat tekens als ë en é goed worden weergegeven (bijv. Australië).
    // Bij PDO stond dit in de connectiestring (charset=utf8mb4), bij MySQLi doe je het na het verbinden.
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    // Als de verbinding mislukt, geef een foutmelding en stop het script
    die('Databaseverbinding mislukt. Controleer of MySQL draait en of de database bestaat. Foutmelding: ' . htmlspecialchars($e->getMessage()));
}