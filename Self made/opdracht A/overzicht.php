<?php
require_once "includes/db.php";

$sql = "SELECT * FROM inschrijvingen ORDER BY aangemaakt DESC";
$result = $conn->query($sql);

// Fetch all
$rows = $result->fetch_all(MYSQLI_ASSOC);

$conn->close(); ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    require_once 'includes/header.php';
    ?>
    <section class="overzicht">

            <?php foreach ($rows as $row) : ?>
                <div class="kaart">
                    <div>Naam: <?php echo htmlspecialchars($row["voornaam"]);?> <?php echo htmlspecialchars($row["achternaam"]);?></div>
                    <div>E-mail: <?php echo htmlspecialchars($row["email"]);?></div>
                    <div>Leeftijd: <?php echo htmlspecialchars($row["leeftijd"]);?></div>
                    <div>Workshop: <?php echo htmlspecialchars($row["workshop"]);?></div>
                    <div>Opmerking: <?php echo htmlspecialchars($row["opmerking"]);?></div>
                </div>
            <?php endforeach ?>
    </section>

</body>

</html>