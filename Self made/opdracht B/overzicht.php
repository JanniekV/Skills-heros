<?php
session_start();
if (!isset($_SESSION["gebruiker_id"])) {
    header("Location: index.php");
    exit();
}
require_once 'includes/db.php';

$sql = "SELECT * FROM items ORDER BY naam DESC";
$result = $conn->query($sql);

// Associative array
$rows = $result->fetch_all(MYSQLI_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["lenen"])) {
    $sql = "UPDATE items SET uitgeleend_aan = ?, uitgeleend_op = CURDATE() WHERE id = ? AND uitgeleend_aan IS NULL";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $_SESSION["gebruiker_id"], $_POST["item_id"]);
    $stmt->execute();
    $stmt->close();
    header("Location: overzicht.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["retour"])) {
    $sql = "UPDATE items SET uitgeleend_aan = NULL, uitgeleend_op = NULL WHERE id = ? AND uitgeleend_aan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $_POST["item_id"], $_SESSION["gebruiker_id"]);
    $stmt->execute();
    $stmt->close();
    header("Location: overzicht.php");
}

$sql = "SELECT items.*, gebruikers.gebruikersnaam
        FROM items
        LEFT JOIN gebruikers ON items.uitgeleend_aan = gebruikers.id";
$result = $conn->query($sql);
$rows = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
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
    <section class="overzicht">
        <h1>Overzicht</h1>
        <section class="kaarten">
            <?php foreach ($rows as $row): ?>
                <div class="kaart">
                    <div><?php echo htmlspecialchars($row["naam"]); ?></div>
                    <div><?php echo htmlspecialchars($row["categorie"]); ?></div>
                    <div><?php if (empty($row["uitgeleend_aan"])) {
                                echo "Is momenteel niet uitgeleend";
                            } else {
                                echo "Uitgeleend aan: " . htmlspecialchars($row["gebruikersnaam"]);
                            } ?></div>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <input type="hidden" name="item_id" value="<?php echo $row["id"]; ?>">
                        <button type="submit" name="lenen">Lenen</button>
                        <button type="submit" name="retour">Retouneren</button>
                    </form>
                </div>
            <?php endforeach ?>
        </section>
    </section>

</body>

</html>