<?php
session_start();
if (!isset($_SESSION["gebruiker_id"])) {
    header("Location: index.php");
    exit();
}
require_once 'includes/db.php';

$sql = "SELECT * FROM items";
$result = $conn -> query($sql);

// Associative array
$rows = $result -> fetch_all(MYSQLI_ASSOC);
$conn -> close();



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="kaarten">
        <?php foreach ($rows as $row): ?>
            <div class="kaart">
            <div><?php echo htmlspecialchars($row["naam"]); ?></div>
            <div><?php echo htmlspecialchars($row["categorie"]); ?></div>
            <div><?php if(empty($row["uitgeleend_aan"])){echo "Is momenteel niet uitgeleend";}
            else{echo htmlspecialchars($row["uitgeleend_aan"]);}?></div>
            </div>
        <?php endforeach ?>
    </section>
    
</body>
</html>