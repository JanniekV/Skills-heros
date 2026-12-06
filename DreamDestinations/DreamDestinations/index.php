<?php
require 'includes/db.php';

try {
    $stmt = $conn->prepare("SELECT * FROM destinations ORDER BY number_of_bookings DESC");
    if (!$stmt) {
        throw new Exception("bestemmingen query kon niet worden voorbereid.");
    }
    $stmt->execute();

    // get_result() haalt het resultaat van de uitgevoerde query op.
    // fetch_all(MYSQLI_ASSOC) geeft alle rijen terug als associatieve arrays, net zoals PDO::FETCH_ASSOC deed.
    // Daardoor kun je in de HTML hieronder gewoon $bestemming['city'] blijven gebruiken.
    $result = $stmt->get_result();
    $bestemmingen = $result->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {

    echo "<p>Er is een fout opgetreden bij het ophalen van de bestemmingen.</p>";

    error_log("Bestemmingen fout: " . $e->getMessage());
} finally {
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamDestinations</title>

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Karla:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="site-header">
        <nav>
            <ul class="nav-lijst">
                <img src="./images/logo-dream-destinations-removebg-preview.png" alt="afbeelding van het logo van het reisbureau" class="logo">
                <li>
                    <a href="index.php">Home</a>
                </li>
                <li>
                    <a href="#">Bestemmingen</a>
                </li>
                <li>
                    <a href="#">Aanbiedingen</a>
                </li>
                <li>
                    <a href="#">Over ons</a>
                </li>
                <li>
                    <a href="#">Contact</a>
                </li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="hero">
            <div class="hero-inner">
                <h1>Ontdek de wereld met DreamDestinations</h1>
                <h2>De mooiste bestemmingen wereldwijd. Voor iedere reiziger de perfecte reis.</h2>
                <a href="#">Bekijk de bestemmingen</a>
            </div>
        </section>
        <section class="bestemmingen">
            <!-- Als er nog geen bestemmingen zijn toegevoegd of als er een fout is met het ophalen van de bestemmingen wordt dit bericht weergegeven. -->
            <?php if (empty($bestemmingen)): ?>
                <p>Nog geen bestemming toegevoegd. Kom later terug.
                <?php else: ?>

                    <!-- Voor elke bestemming wordt er een kaart aangemaakt met daarin de juiste gegevens.  -->
                <div class="kaarten-grid">
                    <?php foreach ($bestemmingen as $bestemming): ?>
                        <div class="kaart" style="background-image: url(./images/destinations/<?= htmlspecialchars($bestemming['image']) ?>); background-size: 100%; background-repeat: no-repeat; ">
                            <div class="black-layer">
                                <h3><?= htmlspecialchars($bestemming['city']) ?></h3>
                                <h4><?= htmlspecialchars($bestemming['country']) ?></h4>
                                <p><?= htmlspecialchars($bestemming['number_of_bookings']) ?> boekingen</p>
                            </div>
                        </div>
                        <img src="<?= htmlspecialchars($bestemming['city']) ?>.jpg" alt="">
                    <?php endforeach; ?>
                </div>


            <?php endif; ?>
        </section>
    </main>
    <footer class="site-footer">
    <h1>Dream Destinations</h1>
    <h2>Zien we je snel?</h2>
</footer>
</body>

</html>